<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    /**
     * Seed realistic initial stock in/out history matching current product stock.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@inventory.test')->first() ?? User::first();
        $staff = User::where('email', 'staff@inventory.test')->first() ?? $admin;

        if (! $admin) {
            return;
        }

        $sampleOutQuantities = [
            'ELC-001' => 4,
            'ELC-003' => 3,
            'OFC-001' => 15,
            'OFC-003' => 7,
            'NET-003' => 10,
            'NET-004' => 4,
            'STR-002' => 12,
            'FRN-002' => 2,
        ];

        $products = Product::orderBy('id')->get();

        foreach ($products as $index => $product) {
            if ($product->stockMovements()->exists()) {
                continue;
            }

            $outQty = $sampleOutQuantities[$product->sku] ?? 0;
            $initialInQty = $product->stock + $outQty;
            $poNumber = sprintf('PO-2026-%03d', $index + 1);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $admin->id,
                'type' => StockMovement::TYPE_IN,
                'quantity' => $initialInQty,
                'reference' => $poNumber,
                'movement_date' => now()->subDays(14 - ($index % 7))->toDateString(),
                'notes' => 'Initial warehouse stock replenishment.',
            ]);

            if ($outQty > 0) {
                $soNumber = sprintf('REQ-2026-%03d', $index + 1);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $staff->id,
                    'type' => StockMovement::TYPE_OUT,
                    'quantity' => $outQty,
                    'reference' => $soNumber,
                    'movement_date' => now()->subDays(3 - ($index % 3))->toDateString(),
                    'notes' => 'Issued for operational department request.',
                ]);
            }
        }
    }
}
