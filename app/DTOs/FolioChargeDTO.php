<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * DTO for posting a charge to a guest folio.
 *
 * All amounts in BIGINT (minor currency units).
 */
final readonly class FolioChargeDTO
{
    public function __construct(
        public int     $folioId,
        public string  $chargeType,      // room, fnb, spa, laundry, minibar, phone, manual, tax
        public string  $description,
        public int     $unitAmount,       // Price per unit in cents
        public float   $quantity = 1.00,
        public string  $date = '',        // Y-m-d, defaults to today
        public ?int    $referenceId = null,
        public ?string $referenceType = null,
        public ?int    $postedBy = null,
    ) {}

    public function totalAmount(): int
    {
        return (int) round($this->unitAmount * $this->quantity);
    }
}
