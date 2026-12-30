<?php

namespace Database\Seeders;

use App\Models\ExchangeRate;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExchangeRateSeeder extends Seeder
{
    /**
     * Seed default USD to IDR exchange rate if none exists.
     */
    public function run(): void
    {
        if (ExchangeRate::exists()) {
            return;
        }

        $admin = User::where('email', 'admin@inventory.test')->first() ?? User::first();

        ExchangeRate::create([
            'base_currency' => 'USD',
            'target_currency' => 'IDR',
            'rate' => (float) config('localization.usd_to_idr_rate', 16000),
            'effective_date' => now()->toDateString(),
            'is_active' => true,
            'notes' => 'Initial standard USD to IDR exchange rate.',
            'updated_by' => $admin?->id,
        ]);
    }
}
