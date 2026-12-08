<?php

namespace Database\Seeders;

use App\Models\Leasing;
use Illuminate\Database\Seeder;

class LeasingSeeder extends Seeder
{
    public function run(): void
    {
        $leasings = [
            [
                'name' => 'Adira Finance',
                'slug' => 'adira-finance',
                'interest_rate' => 8.00,
                'description' => 'Pembiayaan motor baru dan bekas dengan proses cepat.',
            ],
            [
                'name' => 'BFI Finance',
                'slug' => 'bfi-finance',
                'interest_rate' => 8.50,
                'description' => 'Solusi pembiayaan multiguna untuk kendaraan impian Anda.',
            ],
            [
                'name' => 'FIF Group',
                'slug' => 'fif-group',
                'interest_rate' => 9.00,
                'description' => 'Pembiayaan kendaraan dengan jaringan cabang luas.',
            ],
            [
                'name' => 'OTO Finance',
                'slug' => 'oto-finance',
                'interest_rate' => 9.25,
                'description' => 'Pembiayaan kendaraan bermotor dengan layanan digital.',
            ],
            [
                'name' => 'BCA Finance',
                'slug' => 'bca-finance',
                'interest_rate' => 8.75,
                'description' => 'Pembiayaan kendaraan dengan kemudahan pembayaran.',
            ],
        ];

        foreach ($leasings as $leasing) {
            Leasing::updateOrCreate(
                ['slug' => $leasing['slug']],
                array_merge($leasing, ['is_active' => true])
            );
        }
    }
}
