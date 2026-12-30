<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed realistic inventory categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics & Peripherals',
                'description' => 'Computer peripherals, monitors, keyboards, mice, and USB hubs.',
            ],
            [
                'name' => 'Office Supplies',
                'description' => 'Daily office stationery, printing paper, pens, and desk tools.',
            ],
            [
                'name' => 'Networking & Cables',
                'description' => 'Routers, network switches, patch cords, and display cables.',
            ],
            [
                'name' => 'Storage & Media',
                'description' => 'Portable SSDs, external hard drives, flash drives, and memory cards.',
            ],
            [
                'name' => 'Furniture & Ergonomics',
                'description' => 'Ergonomic chairs, laptop stands, monitor arms, and workspace lighting.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
