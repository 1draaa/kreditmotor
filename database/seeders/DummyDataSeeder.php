<?php

namespace Database\Seeders;

use App\Models\Leasing;
use App\Models\Motor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        Leasing::updateOrCreate(
            ['slug' => 'adira-finance'],
            [
                'name' => 'Adira Finance',
                'interest_rate' => 8.50,
                'is_active' => true,
            ]
        );

        Leasing::updateOrCreate(
            ['slug' => 'bfi-finance'],
            [
                'name' => 'BFI Finance',
                'interest_rate' => 9.00,
                'is_active' => true,
            ]
        );

        $motors = [
            [
                'name' => 'Honda Beat Street CBS',
                'brand' => 'Honda',
                'type' => 'Matic',
                'year' => 2023,
                'price' => 15500000,
                'odometer' => 3200,
                'tax_status' => 'Hidup (09/2026)',
                'grade' => 'A',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=2070&auto=format&fit=crop',
                'description' => 'Unit contoh untuk pengujian aplikasi.',
                'is_available' => true,
            ],
            [
                'name' => 'Yamaha Mio M3 125',
                'brand' => 'Yamaha',
                'type' => 'Matic',
                'year' => 2022,
                'price' => 14800000,
                'odometer' => 5100,
                'tax_status' => 'Hidup (06/2026)',
                'grade' => 'A',
                'image' => 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?q=80&w=2070&auto=format&fit=crop',
                'description' => 'Unit contoh untuk pengujian aplikasi.',
                'is_available' => true,
            ],
        ];

        foreach ($motors as $motor) {
            $motor['slug'] = Str::slug($motor['name']);
            Motor::updateOrCreate(['slug' => $motor['slug']], $motor);
        }
    }
}
