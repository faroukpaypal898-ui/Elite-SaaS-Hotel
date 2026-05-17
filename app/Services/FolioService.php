<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\FolioChargeDTO;
use App\Models\Booking;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\FolioPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * FolioService — Manages guest financial ledgers (running tabs).
 *
 * The folio is opened at check-in and closed at checkout.
 * All charges during the stay (room, F&B, spa, laundry) are posted here.
 *
 * Financial Integrity Rule 3:
 *   A checkout CANNOT be completed if folios.balance > 0.
 *   The system enforces payment collection before folio closure.
 *
 * All amounts are BIGINT (minor currency units / cents).
 */
class FolioService
{
    /**
     * Open a new folio for a booking (triggered at check-in).
     */
    public function openForBooking(Booking $booking): Folio
    {
        return Folio::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'hotel_id'       => $booking->hotel_id,
                'branch_id'      => $booking->branch_id,
                'guest_id'       => $booking->user_id,
                'folio_number'   => $this->generateFolioNumber($booking->hotel_id),
                'status'         => 'open',
                'total_charges'  => 0,
                'total_payments' => 0,
                'balance'        => 0,
                'currency'       => $booking->currency_code ?? 'USD',
                'opened_at'      => now(),
            ]
        );
    }

    /**
     * Post a charge to a folio.
     *
     * @param  FolioChargeDTO  $dto  All amounts in BIGINT cents
     */
    public function postCharge(FolioChargeDTO $dto): FolioCharge
    {
        $folio = Folio::findOrFail($dto->folioId);

        if ($folio->status !== 'open') {
            throw new \DomainException(
                "Cannot post charge to folio {$folio->folio_number}: status is '{$folio->status}'. Only open folios accept charges."
            );
        }

        return DB::transaction(function () use ($folio, $dto): FolioCharge {
            $totalAmount = $dto->totalAmount();

            $charge = FolioCharge::create([
                'folio_id'       => $folio->id,
                'hotel_id'       => $folio->hotel_id,
                'type'           => $dto->chargeType,
                'description'    => $dto->description,
                'quantity'       => $dto->quantity,
                'unit_amount'    => $dto->unitAmount,
                'total_amount'   => $totalAmount,
                'date'           => $dto->date ?: now()->format('Y-m-d'),
                'reference_id'   => $dto->referenceId,
                'reference_type' => $dto->referenceType,
                'posted_at'      => now(),
                'posted_by'      => $dto->postedBy ?? auth()->id(),
                'is_voided'      => false,
            ]);

            $this->recalculateBalance($folio);

            Log::info("Folio charge posted", [
                'folio'  => $folio->folio_number,
                'type'   => $dto->chargeType,
                'amount' => $totalAmount,
            ]);

            return $charge;
        });
    }

    /**
     * Post a payment to a folio.
     */
    public function postPayment(
        Folio  $folio,
        int    $amountInCents,
        string $method,
        ?string $reference = null,
        ?int    $processedBy = null,
        bool    $isRefund = false,
    ): FolioPayment {
        if ($folio->status !== 'open') {
            throw new \DomainException(
                "Cannot post payment to folio {$folio->folio_number}: status is '{$folio->status}'."
            );
        }

        return DB::transaction(function () use ($folio, $amountInCents, $method, $reference, $processedBy, $isRefund): FolioPayment {
            $payment = FolioPayment::create([
                'folio_id'     => $folio->id,
                'method'       => $method,
                'amount'       => $isRefund ? -$amountInCents : $amountInCents,
                'currency'     => $folio->currency ?? 'USD',
                'reference'    => $reference,
                'processed_by' => $processedBy ?? auth()->id(),
                'processed_at' => now(),
                'is_refund'    => $isRefund,
            ]);

            $this->recalculateBalance($folio);

            return $payment;
        });
    }

    /**
     * Void a specific charge.
     */
    public function voidCharge(FolioCharge $charge): void
    {
        if ($charge->is_voided) {
            return;
        }

        DB::transaction(function () use ($charge): void {
            $charge->update([
                'is_voided'  => true,
                'voided_at'  => now(),
            ]);

            $this->recalculateBalance($charge->folio);
        });
    }

    /**
     * Close a folio (at checkout).
     *
     * Rule 3: A checkout CANNOT be completed if balance > 0.
     */
    public function close(Folio $folio): void
    {
        if ($folio->status !== 'open') {
            throw new \DomainException(
                "Folio {$folio->folio_number} is already '{$folio->status}'."
            );
        }

        // Recalculate to ensure we have the latest
        $this->recalculateBalance($folio);
        $folio->refresh();

        // Rule 3 Enforcement
        if ($folio->balance > 0) {
            throw new \DomainException(sprintf(
                'Cannot close folio %s: outstanding balance of %d cents. Collect payment before checkout.',
                $folio->folio_number,
                $folio->balance,
            ));
        }

        $folio->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);

        Log::info("Folio closed", ['folio' => $folio->folio_number]);
    }

    /**
     * Recalculate folio balance from charges and payments.
     */
    private function recalculateBalance(Folio $folio): void
    {
        $totalCharges = (int) $folio->charges()
            ->where('is_voided', false)
            ->sum('total_amount');

        $totalPayments = (int) $folio->payments()->sum('amount');

        $folio->update([
            'total_charges'  => $totalCharges,
            'total_payments' => $totalPayments,
            'balance'        => $totalCharges - $totalPayments,
        ]);
    }

    /**
     * Generate sequential folio number: FL-2026-00001
     */
    private function generateFolioNumber(int $hotelId): string
    {
        $year = now()->format('Y');
        $prefix = "FL-{$year}-";

        $last = Folio::withoutGlobalScopes()
            ->where('hotel_id', $hotelId)
            ->where('folio_number', 'LIKE', "{$prefix}%")
            ->orderByDesc('folio_number')
            ->value('folio_number');

        $seq = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
