<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * Single ledger line within a journal entry.
 *
 * Each line is either a debit OR a credit, never both.
 * Amounts are BIGINT (minor currency units).
 */
final readonly class LedgerLineDTO
{
    public function __construct(
        public int     $accountId,
        public int     $debitAmount = 0,
        public int     $creditAmount = 0,
        public string  $currency = 'USD',
        public float   $exchangeRate = 1.000000,
        public ?string $description = null,
    ) {
        // Enforce: a line is either debit or credit, not both
        if ($this->debitAmount > 0 && $this->creditAmount > 0) {
            throw new \InvalidArgumentException(
                'A ledger line must be either a debit or a credit, not both.'
            );
        }

        if ($this->debitAmount === 0 && $this->creditAmount === 0) {
            throw new \InvalidArgumentException(
                'A ledger line must have a non-zero debit or credit amount.'
            );
        }
    }

    /**
     * Factory: create a debit line.
     */
    public static function debit(int $accountId, int $amount, ?string $description = null, string $currency = 'USD'): self
    {
        return new self(
            accountId: $accountId,
            debitAmount: $amount,
            creditAmount: 0,
            currency: $currency,
            description: $description,
        );
    }

    /**
     * Factory: create a credit line.
     */
    public static function credit(int $accountId, int $amount, ?string $description = null, string $currency = 'USD'): self
    {
        return new self(
            accountId: $accountId,
            debitAmount: 0,
            creditAmount: $amount,
            currency: $currency,
            description: $description,
        );
    }
}
