<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laptop & PC',
                'slug' => 'laptop-pc',
                'description' => 'Laptop, Desktop PC, All-in-One Computer',
                'is_active' => true,
            ],
            [
                'name' => 'Power Supply',
                'slug' => 'power-supply',
                'description' => 'PSU, Power Adaptor, Charging Device',
                'is_active' => true,
            ],
            [
                'name' => 'Komponen PC',
                'slug' => 'komponen-pc',
                'description' => 'CPU, GPU, RAM, Storage, Motherboard',
                'is_active' => true,
            ],
            [
                'name' => 'Aksesoris Komputer',
                'slug' => 'aksesoris-komputer',
                'description' => 'Mouse, Keyboard, Monitor, Headset',
                'is_active' => true,
            ],
            [
                'name' => 'Filament & Material',
                'slug' => 'filament-material',
                'description' => 'Filament 3D Printer, Thermal Paste, Cable',
                'is_active' => true,
            ],
            [
                'name' => 'Cooling System',
                'slug' => 'cooling-system',
                'description' => 'CPU Cooler, Case Fan, Liquid Cooling',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
