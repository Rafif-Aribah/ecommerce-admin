<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $laptopPc = Category::where('slug', 'laptop-pc')->first();
        $powerSupply = Category::where('slug', 'power-supply')->first();
        $komponenPc = Category::where('slug', 'komponen-pc')->first();
        $aksesoris = Category::where('slug', 'aksesoris-komputer')->first();
        $filament = Category::where('slug', 'filament-material')->first();
        $cooling = Category::where('slug', 'cooling-system')->first();

        $products = [
            // Laptop & PC
            [
                'category_id' => $laptopPc?->id,
                'name' => 'ASUS ROG Gaming Laptop',
                'slug' => 'asus-rog-gaming-laptop',
                'description' => 'Laptop gaming performa tinggi dengan spesifikasi:
- Intel Core i9-13900H
- RTX 4090 8GB GDDR6
- RAM 32GB DDR5
- SSD 1TB NVMe
- Layar 16" FHD 240Hz
Cocok untuk gaming dan content creation profesional.',
                'sku' => 'ASUS-ROG-001',
                'price' => 25000000,
                'cost_price' => 20000000,
                'stock' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => $laptopPc?->id,
                'name' => 'Desktop PC Gaming High End',
                'slug' => 'desktop-pc-gaming-high-end',
                'description' => 'Rakitan PC Gaming dengan spesifikasi:
- CPU Intel Core i9-13900K
- GPU RTX 4090 24GB
- RAM 64GB DDR5
- Storage 4TB NVMe SSD
- Power 1200W Gold
Dibangun dengan komponen terbaik untuk gaming ekstrem.',
                'sku' => 'DESK-GAMING-001',
                'price' => 45000000,
                'cost_price' => 35000000,
                'stock' => 3,
                'is_active' => true,
            ],

            // Power Supply
            [
                'category_id' => $powerSupply?->id,
                'name' => 'Corsair RM1200x GOLD PSU',
                'slug' => 'corsair-rm1200x-gold-psu',
                'description' => 'Power Supply 1200W 80+ Gold dengan fitur:
- Modular Design
- 7 Tahun Garansi
- Efisiensi 90%
- Cooling Otomatis
Ideal untuk sistem high-end gaming atau workstation.',
                'sku' => 'CORSAIR-RM1200-001',
                'price' => 2500000,
                'cost_price' => 2000000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $powerSupply?->id,
                'name' => 'Seasonic Focus Plus 850W Gold',
                'slug' => 'seasonic-focus-plus-850w',
                'description' => 'PSU 850W 80+ Gold Semi-Modular:
- Efisiensi Tinggi 90%
- Hemat Energi
- Pemanas Minimal
- Cocok untuk gaming mid-high tier',
                'sku' => 'SEASONIC-850-001',
                'price' => 1800000,
                'cost_price' => 1400000,
                'stock' => 20,
                'is_active' => true,
            ],

            // Komponen PC
            [
                'category_id' => $komponenPc?->id,
                'name' => 'Intel Core i9-13900K',
                'slug' => 'intel-core-i9-13900k',
                'description' => 'Processor Intel Generasi 13:
- 24 Core (8P+16E)
- Clock Speed 5.8GHz Turbo
- Socket LGA1700
- TDP 253W
Prosesor flagship untuk performa maksimal.',
                'sku' => 'INTEL-I9-13900K',
                'price' => 8500000,
                'cost_price' => 7000000,
                'stock' => 8,
                'is_active' => true,
            ],
            [
                'category_id' => $komponenPc?->id,
                'name' => 'NVIDIA RTX 4090 24GB',
                'slug' => 'nvidia-rtx-4090-24gb',
                'description' => 'GPU Gaming High End:
- 16384 CUDA Cores
- 24GB GDDR6X
- PCIe 4.0
- Memory Bandwidth 960 GB/s
GPU terbaik untuk gaming dan AI computing.',
                'sku' => 'RTX-4090-24GB',
                'price' => 18000000,
                'cost_price' => 14000000,
                'stock' => 4,
                'is_active' => true,
            ],
            [
                'category_id' => $komponenPc?->id,
                'name' => 'Corsair DDR5 RAM 32GB (2x16GB)',
                'slug' => 'corsair-ddr5-32gb',
                'description' => 'RAM DDR5 Gaming Performance:
- Kapasitas 32GB (2x16GB)
- Speed 6000MHz
- Cas Latency 30
- RGB Lighting
- Lifetime Warranty',
                'sku' => 'CORSAIR-DDR5-32GB',
                'price' => 2200000,
                'cost_price' => 1600000,
                'stock' => 25,
                'is_active' => true,
            ],

            // Aksesoris
            [
                'category_id' => $aksesoris?->id,
                'name' => 'Monitor Gaming 4K 144Hz',
                'slug' => 'monitor-gaming-4k-144hz',
                'description' => 'Monitor Premium untuk Gaming:
- Resolusi 4K (3840x2160)
- Refresh Rate 144Hz
- Response Time 1ms
- Panel IPS
- HDR Support
Pengalaman visual gaming terbaik.',
                'sku' => 'MONITOR-4K-144HZ',
                'price' => 8500000,
                'cost_price' => 6500000,
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $aksesoris?->id,
                'name' => 'Logitech G PRO X2 Headset',
                'slug' => 'logitech-g-pro-x2',
                'description' => 'Headset Gaming Professional:
- Audio 7.1 Surround
- Mikrofon Noise Cancellation
- Konstruksi Premium
- Wireless 2.4GHz
- Baterai 48 jam
Headset pilihan pro esports player.',
                'sku' => 'LOGITECH-G-PRO-X2',
                'price' => 3500000,
                'cost_price' => 2500000,
                'stock' => 12,
                'is_active' => true,
            ],

            // Filament
            [
                'category_id' => $filament?->id,
                'name' => 'Filament PLA 3D Printer 1kg',
                'slug' => 'filament-pla-1kg',
                'description' => 'Filament PLA untuk 3D Printer:
- Berat 1kg
- Diameter 1.75mm
- Berbagai warna tersedia
- Suhu Cetak 190-220°C
- Material ramah lingkungan
Filament berkualitas untuk printing sempurna.',
                'sku' => 'FILAMENT-PLA-1KG',
                'price' => 250000,
                'cost_price' => 150000,
                'stock' => 100,
                'is_active' => true,
            ],

            // Cooling
            [
                'category_id' => $cooling?->id,
                'name' => 'NZXT Kraken X73 Liquid Cooler',
                'slug' => 'nzxt-kraken-x73',
                'description' => 'Liquid Cooling Radiator 360mm:
- Kapasitas Pendinginan Maksimal
- Pompa 70 CFM
- RGB Lighting
- Kontrol Suhu Otomatis
- Kompatibel Semua Socket
Cooling system terbaik untuk overclock.',
                'sku' => 'NZXT-KRAKEN-X73',
                'price' => 3200000,
                'cost_price' => 2400000,
                'stock' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            if ($product['category_id']) {
                Product::firstOrCreate(
                    ['sku' => $product['sku']],
                    $product
                );
            }
        }
    }
}
