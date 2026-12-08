<?php

namespace Database\Seeders;

use App\Models\Motor;
use App\Models\MotorGallery;
use Illuminate\Database\Seeder;

class MotorGallerySeeder extends Seeder
{
    public function run(): void
    {
        $pool = [
            'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=1974&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?q=80&w=1974&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1571068316344-75bc76f77890?q=80&w=2070&auto=format&fit=crop',
        ];

        Motor::query()->each(function (Motor $motor, int $index) use ($pool) {
            $images = array_values(array_unique(array_filter([
                $motor->image,
                $pool[$index % count($pool)],
                $pool[($index + 2) % count($pool)],
            ])));

            foreach ($images as $image) {
                MotorGallery::firstOrCreate([
                    'motor_id' => $motor->id,
                    'foto_path' => $image,
                ]);
            }
        });
    }
}
