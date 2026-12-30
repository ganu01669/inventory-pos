<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed 20 realistic dummy products across categories.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id', 'slug');

        $products = [
            // Electronics & Peripherals (4)
            [
                'category_slug' => 'electronics-peripherals',
                'sku' => 'ELC-001',
                'name' => 'Logitech MX Master 3S Wireless Mouse',
                'unit' => 'pcs',
                'price' => 99.00,
                'stock' => 18,
                'min_stock' => 5,
                'description' => 'Ergonomic wireless mouse with quiet clicks and 8K DPI optical sensor.',
            ],
            [
                'category_slug' => 'electronics-peripherals',
                'sku' => 'ELC-002',
                'name' => 'Keychron K2 Wireless Mechanical Keyboard',
                'unit' => 'pcs',
                'price' => 89.00,
                'stock' => 12,
                'min_stock' => 5,
                'description' => 'Compact 75% layout tactile mechanical keyboard with Bluetooth and USB-C.',
            ],
            [
                'category_slug' => 'electronics-peripherals',
                'sku' => 'ELC-003',
                'name' => 'Dell UltraSharp 27" QHD IPS Monitor',
                'unit' => 'unit',
                'price' => 349.00,
                'stock' => 4,
                'min_stock' => 5,
                'description' => '27-inch QHD IPS display with USB-C hub and height-adjustable stand.',
            ],
            [
                'category_slug' => 'electronics-peripherals',
                'sku' => 'ELC-004',
                'name' => 'Anker USB-C 7-in-1 Multiport Adapter',
                'unit' => 'pcs',
                'price' => 35.50,
                'stock' => 25,
                'min_stock' => 8,
                'description' => 'Portable USB-C hub with 4K HDMI, 100W Power Delivery, and SD card reader.',
            ],

            // Office Supplies (4)
            [
                'category_slug' => 'office-supplies',
                'sku' => 'OFC-001',
                'name' => 'A4 Multi-Purpose Copy Paper 80gsm',
                'unit' => 'ream',
                'price' => 6.50,
                'stock' => 45,
                'min_stock' => 15,
                'description' => '500 sheets bright white A4 paper suitable for laser and inkjet printers.',
            ],
            [
                'category_slug' => 'office-supplies',
                'sku' => 'OFC-002',
                'name' => 'Pilot G2 Retractable Gel Pens Black (12-Pack)',
                'unit' => 'box',
                'price' => 14.90,
                'stock' => 30,
                'min_stock' => 10,
                'description' => 'Smooth-writing 0.7mm fine point black gel ink pens, box of 12.',
            ],
            [
                'category_slug' => 'office-supplies',
                'sku' => 'OFC-003',
                'name' => 'Post-it Super Sticky Notes 3x3 Inch (5-Pads)',
                'unit' => 'pack',
                'price' => 9.25,
                'stock' => 8,
                'min_stock' => 10,
                'description' => 'Assorted pastel sticky note pads, 90 sheets per pad.',
            ],
            [
                'category_slug' => 'office-supplies',
                'sku' => 'OFC-004',
                'name' => 'Heavy-Duty Metal Desktop Stapler',
                'unit' => 'pcs',
                'price' => 11.00,
                'stock' => 16,
                'min_stock' => 5,
                'description' => 'All-metal desktop stapler with 25-sheet capacity and non-slip base.',
            ],

            // Networking & Cables (4)
            [
                'category_slug' => 'networking-cables',
                'sku' => 'NET-001',
                'name' => 'TP-Link Archer AX55 Dual-Band Wi-Fi 6 Router',
                'unit' => 'unit',
                'price' => 119.00,
                'stock' => 9,
                'min_stock' => 4,
                'description' => 'AX3000 gigabit wireless router with OFDMA and MU-MIMO support.',
            ],
            [
                'category_slug' => 'networking-cables',
                'sku' => 'NET-002',
                'name' => 'Netgear 8-Port Gigabit Ethernet Unmanaged Switch',
                'unit' => 'unit',
                'price' => 29.99,
                'stock' => 14,
                'min_stock' => 5,
                'description' => 'Plug-and-play sturdy metal desktop/wall-mount gigabit network switch.',
            ],
            [
                'category_slug' => 'networking-cables',
                'sku' => 'NET-003',
                'name' => 'Cat6 RJ45 Snagless Ethernet Patch Cable 3m',
                'unit' => 'pcs',
                'price' => 5.50,
                'stock' => 60,
                'min_stock' => 20,
                'description' => 'High-speed gigabit UTP network patch cord with molded boots.',
            ],
            [
                'category_slug' => 'networking-cables',
                'sku' => 'NET-004',
                'name' => 'HDMI 2.1 Ultra High-Speed Braided Cable 2m',
                'unit' => 'pcs',
                'price' => 13.50,
                'stock' => 6,
                'min_stock' => 8,
                'description' => '48Gbps braided HDMI cable supporting 4K@120Hz and 8K@60Hz displays.',
            ],

            // Storage & Media (4)
            [
                'category_slug' => 'storage-media',
                'sku' => 'STR-001',
                'name' => 'Samsung T7 Portable External SSD 1TB',
                'unit' => 'pcs',
                'price' => 109.00,
                'stock' => 11,
                'min_stock' => 5,
                'description' => 'Compact USB 3.2 Gen 2 external SSD with read speeds up to 1,050 MB/s.',
            ],
            [
                'category_slug' => 'storage-media',
                'sku' => 'STR-002',
                'name' => 'SanDisk Ultra Flair USB 3.0 Flash Drive 64GB',
                'unit' => 'pcs',
                'price' => 12.00,
                'stock' => 38,
                'min_stock' => 10,
                'description' => 'Durable metal-cased USB 3.0 flash drive with up to 150 MB/s transfer speed.',
            ],
            [
                'category_slug' => 'storage-media',
                'sku' => 'STR-003',
                'name' => 'Seagate Expansion Portable External HDD 2TB',
                'unit' => 'pcs',
                'price' => 74.50,
                'stock' => 7,
                'min_stock' => 4,
                'description' => 'USB 3.0 plug-and-play external hard drive for backup and file archiving.',
            ],
            [
                'category_slug' => 'storage-media',
                'sku' => 'STR-004',
                'name' => 'SanDisk Extreme microSDXC UHS-I Card 128GB',
                'unit' => 'pcs',
                'price' => 19.99,
                'stock' => 22,
                'min_stock' => 8,
                'description' => 'High-endurance microSD memory card with SD adapter included.',
            ],

            // Furniture & Ergonomics (4)
            [
                'category_slug' => 'furniture-ergonomics',
                'sku' => 'FRN-001',
                'name' => 'Aluminum Foldable Ergonomic Laptop Stand',
                'unit' => 'pcs',
                'price' => 32.00,
                'stock' => 15,
                'min_stock' => 5,
                'description' => 'Ventilated height-adjustable aluminum riser for 11" to 16" laptops.',
            ],
            [
                'category_slug' => 'furniture-ergonomics',
                'sku' => 'FRN-002',
                'name' => 'Ergonomic Breathable Mesh Office Chair',
                'unit' => 'unit',
                'price' => 199.00,
                'stock' => 3,
                'min_stock' => 4,
                'description' => 'High-back mesh task chair with adjustable lumbar support and armrests.',
            ],
            [
                'category_slug' => 'furniture-ergonomics',
                'sku' => 'FRN-003',
                'name' => 'Dual Monitor Gas Spring Desk Mount Arm',
                'unit' => 'unit',
                'price' => 64.00,
                'stock' => 10,
                'min_stock' => 4,
                'description' => 'Full-motion VESA desk clamp arm supporting two 17" to 32" monitors.',
            ],
            [
                'category_slug' => 'furniture-ergonomics',
                'sku' => 'FRN-004',
                'name' => 'Asymmetric LED Monitor Light Bar',
                'unit' => 'pcs',
                'price' => 42.00,
                'stock' => 13,
                'min_stock' => 5,
                'description' => 'Glare-free USB-powered desk lamp with adjustable color temperature.',
            ],
        ];

        foreach ($products as $item) {
            $categoryId = $categoryIds[$item['category_slug']] ?? null;

            if (! $categoryId) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'min_stock' => $item['min_stock'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
