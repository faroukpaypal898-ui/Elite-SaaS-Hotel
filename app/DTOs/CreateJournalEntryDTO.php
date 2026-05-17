<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * DTO for creating a Journal Entry with its ledger lines.
 *
 * All amounts are in BIGINT (minor currency units, e.g., cents).
 * A value of $150.00 is represented as 15000.
 */
final readonly class CreateJournalEntryDTO
{
    /**
     * @param int                      $hotelId
     * @param int                      $branchId
     * @param string                   $date           Y-m-d
     * @param string                   $description
     * @param string                   $type           standard|adjusting|closing|reversing|payroll|booking|night_audit
     * @param string|null              $referenceType  e.g., 'booking', 'payroll_record', 'purchase_order'
     * @param int|null                 $referenceId
     * @param int|null                 $createdBy      user_id
     * @param array<LedgerLineDTO>     $lines          Must have at least 2 lines; sum(debits) must equal sum(credits)
     */
    public function __construct(
        public int     $hotelId,
        public int     $branchId,
        public string  $date,
        public string  $description,
        public string  $type = 'standard',
        public ?string $referenceType = null,
        public ?int    $referenceId = null,
        public ?int    $createdBy = null,
        public array   $lines = [],
    ) {}

    /**
     * Validate that debits equal credits (Financial Integrity Rule 1).
     */
    public function isBalanced(): bool
    {
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($this->lines as $line) {
            $totalDebit += $line->debitAmount;
            $totalCredit += $line->creditAmount;
        }

        return $totalDebit === $totalCredit && $totalDebit > 0;
    }

    public function totalDebit(): int
    {
        return array_sum(array_map(fn(LedgerLineDTO $l) => $l->debitAmount, $this->lines));
    }

    public function totalCredit(): int
    {
        return array_sum(array_map(fn(LedgerLineDTO $l) => $l->creditAmount, $this->lines));
    }
}
