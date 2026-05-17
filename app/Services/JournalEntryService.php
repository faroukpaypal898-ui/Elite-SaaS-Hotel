<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateJournalEntryDTO;
use App\DTOs\LedgerLineDTO;
use App\Models\JournalEntry;
use App\Models\LedgerEntry;
use App\Models\NightAuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * JournalEntryService — The single gateway for all financial postings.
 *
 * Enforces the 5 Financial Integrity Rules from the databaseBlueprint.md:
 *   Rule 1: SUM(debits) = SUM(credits) before posting.
 *   Rule 2: No entries for dates closed by Night Audit.
 *   Rule 3: Folio balance must be 0 before checkout (enforced in FolioService).
 *   Rule 4: Posted entries cannot be modified — only reversed.
 *   Rule 5: Payroll must have journal_entry_id before marking as paid.
 *
 * @see \App\DTOs\CreateJournalEntryDTO
 * @see \App\DTOs\LedgerLineDTO
 */
class JournalEntryService
{
    /**
     * Create and optionally post a journal entry with its ledger lines.
     *
     * @param  CreateJournalEntryDTO  $dto
     * @param  bool                   $autoPost  If true, immediately posts the entry
     * @return JournalEntry
     *
     * @throws \DomainException  If the entry is unbalanced (Rule 1)
     * @throws \DomainException  If the date is in a locked period (Rule 2)
     */
    public function create(CreateJournalEntryDTO $dto, bool $autoPost = true): JournalEntry
    {
        // ── Rule 1: Balance Validation ──────────────────────────
        if (!$dto->isBalanced()) {
            throw new \DomainException(sprintf(
                'Journal entry is not balanced. Debits: %d, Credits: %d. Entry: "%s"',
                $dto->totalDebit(),
                $dto->totalCredit(),
                $dto->description,
            ));
        }

        // ── Rule 2: Locked Period Protection ────────────────────
        $this->assertDateNotLocked($dto->hotelId, $dto->branchId, $dto->date);

        return DB::transaction(function () use ($dto, $autoPost): JournalEntry {
            // Generate sequential entry number: JE-2026-00001
            $entryNumber = $this->generateEntryNumber($dto->hotelId);

            $journal = JournalEntry::create([
                'hotel_id'        => $dto->hotelId,
                'branch_id'       => $dto->branchId,
                'entry_number'    => $entryNumber,
                'date'            => $dto->date,
                'description'     => $dto->description,
                'type'            => $dto->type,
                'status'          => 'draft',
                'reference_type'  => $dto->referenceType,
                'reference_id'    => $dto->referenceId,
                'created_by'      => $dto->createdBy ?? auth()->id(),
            ]);

            // Create ledger lines
            foreach ($dto->lines as $line) {
                $baseDebit = (int) round($line->debitAmount * $line->exchangeRate);
                $baseCredit = (int) round($line->creditAmount * $line->exchangeRate);

                LedgerEntry::create([
                    'hotel_id'           => $dto->hotelId,
                    'branch_id'          => $dto->branchId,
                    'journal_entry_id'   => $journal->id,
                    'account_id'         => $line->accountId,
                    'debit_amount'       => $line->debitAmount,
                    'credit_amount'      => $line->creditAmount,
                    'currency'           => $line->currency,
                    'exchange_rate'      => $line->exchangeRate,
                    'base_debit_amount'  => $baseDebit,
                    'base_credit_amount' => $baseCredit,
                    'description'        => $line->description,
                ]);
            }

            // Auto-post if requested
            if ($autoPost) {
                $this->post($journal);
            }

            Log::info("Journal Entry {$entryNumber} created", [
                'hotel_id'  => $dto->hotelId,
                'type'      => $dto->type,
                'total'     => $dto->totalDebit(),
                'reference' => "{$dto->referenceType}#{$dto->referenceId}",
            ]);

            return $journal->fresh(['ledgerEntries']);
        });
    }

    /**
     * Post a draft journal entry (transition: draft → posted).
     *
     * Re-validates balance before posting for safety.
     */
    public function post(JournalEntry $journal): JournalEntry
    {
        if ($journal->status !== 'draft') {
            throw new \DomainException(
                "Cannot post journal entry {$journal->entry_number}: current status is '{$journal->status}'. Only draft entries can be posted."
            );
        }

        // Re-validate balance (Rule 1 — defense in depth)
        $debits = $journal->ledgerEntries()->sum('debit_amount');
        $credits = $journal->ledgerEntries()->sum('credit_amount');

        if ($debits !== $credits) {
            throw new \DomainException(
                "Cannot post unbalanced journal entry {$journal->entry_number}. Debits: {$debits}, Credits: {$credits}."
            );
        }

        $journal->update([
            'status'    => 'posted',
            'posted_by' => auth()->id(),
            'posted_at' => now(),
        ]);

        return $journal;
    }

    /**
     * Rule 4: Reverse a posted entry (creates a new reversing entry).
     *
     * Posted entries can NEVER be modified or deleted.
     * Corrections require a reversing entry that negates the original.
     */
    public function reverse(JournalEntry $original, string $reason = 'Correction'): JournalEntry
    {
        if ($original->status !== 'posted') {
            throw new \DomainException(
                "Cannot reverse journal entry {$original->entry_number}: it must be in 'posted' status."
            );
        }

        $lines = [];
        foreach ($original->ledgerEntries as $ledger) {
            // Swap debits and credits to reverse
            $lines[] = new LedgerLineDTO(
                accountId: $ledger->account_id,
                debitAmount: (int) $ledger->credit_amount,
                creditAmount: (int) $ledger->debit_amount,
                currency: $ledger->currency ?? 'USD',
                exchangeRate: (float) ($ledger->exchange_rate ?? 1.0),
                description: "Reversal: {$ledger->description}",
            );
        }

        $dto = new CreateJournalEntryDTO(
            hotelId: $original->hotel_id,
            branchId: $original->branch_id ?? 0,
            date: now()->format('Y-m-d'),
            description: "REVERSAL of {$original->entry_number}: {$reason}",
            type: 'reversing',
            referenceType: $original->reference_type,
            referenceId: $original->reference_id,
            createdBy: auth()->id(),
            lines: $lines,
        );

        $reversal = $this->create($dto, autoPost: true);

        // Mark original as reversed
        $original->update([
            'status'                => 'reversed',
            'reversed_by_entry_id'  => $reversal->id,
        ]);

        return $reversal;
    }

    /**
     * Lock all posted entries for a specific date (called by Night Audit).
     */
    public function lockDate(int $hotelId, int $branchId, string $date): int
    {
        return JournalEntry::where('hotel_id', $hotelId)
            ->where('branch_id', $branchId)
            ->where('date', $date)
            ->where('status', 'posted')
            ->update([
                'status'    => 'locked',
                'locked_at' => now(),
            ]);
    }

    /**
     * Rule 2: Assert that the target date is not in a closed audit period.
     */
    private function assertDateNotLocked(int $hotelId, int $branchId, string $date): void
    {
        $isLocked = NightAuditLog::where('hotel_id', $hotelId)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('audit_date', $date)
            ->where('status', 'completed')
            ->exists();

        if ($isLocked) {
            throw new \DomainException(
                "Cannot create journal entry for {$date}: the financial day has been closed by Night Audit."
            );
        }
    }

    /**
     * Generate a sequential entry number: JE-2026-00001
     */
    private function generateEntryNumber(int $hotelId): string
    {
        $year = now()->format('Y');
        $prefix = "JE-{$year}-";

        $lastNumber = JournalEntry::where('hotel_id', $hotelId)
            ->where('entry_number', 'LIKE', "{$prefix}%")
            ->orderByDesc('entry_number')
            ->value('entry_number');

        if ($lastNumber) {
            $seq = (int) substr($lastNumber, strlen($prefix)) + 1;
        } else {
            $seq = 1;
        }

        return $prefix . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
