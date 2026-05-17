<?php

namespace App\Services;

use App\Models\Currency;

class CurrencyService
{
    /**
     * Convert an amount from one currency to another.
     *
     * @param float $amount
     * @param string $fromCode ISO Code (e.g., USD)
     * @param string $toCode ISO Code (e.g., EUR)
     * @return float
     */
    public function convert($amount, $fromCode, $toCode)
    {
        if ($fromCode === $toCode) {
            return $amount;
        }

        $fromCurrency = Currency::where('code', $fromCode)->first();
        $toCurrency = Currency::where('code', $toCode)->first();

        if (!$fromCurrency || !$toCurrency) {
            return $amount; // Fallback to original amount if currency not found
        }

        // Convert from source to USD (base)
        $amountInUsd = $amount / $fromCurrency->exchange_rate;

        // Convert from USD to target
        return $amountInUsd * $toCurrency->exchange_rate;
    }

    /**
     * Format an amount with its currency symbol.
     */
    public function format($amount, $currencyCode)
    {
        $currency = Currency::where('code', $currencyCode)->first();
        $symbol = $currency ? $currency->symbol : $currencyCode;

        return $symbol . ' ' . number_format($amount, 2);
    }

    /**
     * Get exchange rate for a currency code.
     */
    public function getRate($code)
    {
        $currency = Currency::where('code', $code)->first();
        return $currency ? $currency->exchange_rate : 1.0;
    }
}
