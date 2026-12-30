<?php

namespace App\Support;

use App\Models\ExchangeRate;
use Throwable;

class Currency
{
    private static ?float $resolvedRate = null;

    public static function isIdr(?string $locale = null): bool
    {
        return ($locale ?? app()->getLocale()) === 'id';
    }

    /**
     * Resolve active USD -> IDR rate from master data table with per-request cache and config fallback.
     */
    public static function rate(): float
    {
        if (self::$resolvedRate !== null) {
            return self::$resolvedRate;
        }

        $fallback = (float) config('localization.usd_to_idr_rate', 16000);

        try {
            $activeRate = ExchangeRate::query()
                ->where('base_currency', 'USD')
                ->where('target_currency', 'IDR')
                ->where('is_active', true)
                ->value('rate');

            if ($activeRate !== null && (float) $activeRate > 0) {
                self::$resolvedRate = (float) $activeRate;

                return self::$resolvedRate;
            }
        } catch (Throwable) {
            // Gracefully use fallback rate if migrations have not been executed yet.
        }

        self::$resolvedRate = $fallback > 0 ? $fallback : 16000.0;

        return self::$resolvedRate;
    }

    public static function flushCache(): void
    {
        self::$resolvedRate = null;
    }

    public static function code(?string $locale = null): string
    {
        return self::isIdr($locale) ? 'IDR' : 'USD';
    }

    public static function symbol(?string $locale = null): string
    {
        return self::isIdr($locale) ? 'Rp' : '$';
    }

    public static function inputStep(?string $locale = null): string
    {
        return self::isIdr($locale) ? '1' : '0.01';
    }

    /**
     * Convert base USD price from database to active locale amount.
     */
    public static function toDisplayAmount(float|int|string|null $baseUsd, ?string $locale = null): float
    {
        $usd = (float) ($baseUsd ?? 0);

        if (self::isIdr($locale)) {
            return round($usd * self::rate());
        }

        return round($usd, 2);
    }

    /**
     * Convert user form input amount (IDR or USD) back to base USD for storage.
     */
    public static function toBaseUsd(float|int|string|null $inputAmount, ?string $locale = null): float
    {
        $amount = (float) ($inputAmount ?? 0);

        if (self::isIdr($locale)) {
            return round($amount / self::rate(), 6);
        }

        return round($amount, 6);
    }

    /**
     * Format base USD amount according to active locale currency rules ($ or Rp).
     */
    public static function format(float|int|string|null $baseUsd, ?string $locale = null): string
    {
        $usd = (float) ($baseUsd ?? 0);

        if (self::isIdr($locale)) {
            $idr = round($usd * self::rate());

            return 'Rp '.number_format($idr, 0, ',', '.');
        }

        return '$'.number_format($usd, 2, '.', ',');
    }

    /**
     * Format integer or decimal quantities using locale thousand/decimal separators.
     */
    public static function formatNumber(float|int $value, int $decimals = 0, ?string $locale = null): string
    {
        if (self::isIdr($locale)) {
            return number_format($value, $decimals, ',', '.');
        }

        return number_format($value, $decimals, '.', ',');
    }
}
