<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\Leasing;
use App\Models\Motor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $leasing = Leasing::where('is_active', true)->first() ?? Leasing::first();

        if (! $leasing) {
            return;
        }

        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'nik' => '3201010101010001',
                'whatsapp' => '081234567891',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@example.com',
                'nik' => '3201010101010002',
                'whatsapp' => '081234567892',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@example.com',
                'nik' => '3201010101010003',
                'whatsapp' => '081234567893',
            ],
        ];

        $users = collect($customers)->mapWithKeys(function (array $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'nik' => $data['nik'],
                    'whatsapp' => $data['whatsapp'],
                    'role' => 'customer',
                    'password' => Hash::make('password123'),
                ]
            );

            $user->forceFill(['email_verified_at' => now()])->save();

            return [$data['email'] => $user];
        });

        $applications = [
            [
                'number' => 'APP-DEMO-001',
                'email' => 'budi.santoso@example.com',
                'motor' => 'Honda Beat Street CBS',
                'status' => 'pending',
                'dp' => 3100000,
                'tenor' => 36,
                'days_ago' => 2,
            ],
            [
                'number' => 'APP-DEMO-002',
                'email' => 'siti.aminah@example.com',
                'motor' => 'Yamaha Mio M3 125',
                'status' => 'survey',
                'dp' => 2960000,
                'tenor' => 24,
                'days_ago' => 8,
            ],
            [
                'number' => 'APP-DEMO-003',
                'email' => 'andi.pratama@example.com',
                'motor' => 'Honda Supra X 125 FI',
                'status' => 'approved',
                'dp' => 3360000,
                'tenor' => 36,
                'days_ago' => 17,
            ],
            [
                'number' => 'APP-DEMO-004',
                'email' => 'budi.santoso@example.com',
                'motor' => 'Honda Vario 125 CBS',
                'status' => 'completed',
                'dp' => 4200000,
                'tenor' => 24,
                'days_ago' => 40,
            ],
        ];

        foreach ($applications as $data) {
            $user = $users->get($data['email']);
            $motor = Motor::where('name', $data['motor'])->first();

            if (! $user || ! $motor) {
                continue;
            }

            $principal = $motor->price - $data['dp'];
            $interest = $principal * ($leasing->interest_rate / 100) * ($data['tenor'] / 12);

            Application::updateOrCreate(
                ['application_number' => $data['number']],
                [
                    'user_id' => $user->id,
                    'motor_id' => $motor->id,
                    'leasing_id' => $leasing->id,
                    'customer_name' => $user->name,
                    'customer_phone' => $user->whatsapp,
                    'customer_email' => $user->email,
                    'customer_address' => 'Jl. Contoh No. 10, Jakarta',
                    'down_payment' => $data['dp'],
                    'tenor' => $data['tenor'],
                    'monthly_installment' => round(($principal + $interest) / $data['tenor']),
                    'status' => $data['status'],
                    'created_at' => now()->subDays($data['days_ago']),
                    'updated_at' => now()->subDays($data['days_ago']),
                ]
            );
        }

        ContactMessage::updateOrCreate(
            [
                'email' => 'calon.pembeli@example.com',
                'subject' => 'Tanya syarat kredit motor bekas',
            ],
            [
                'name' => 'Calon Pembeli',
                'message' => 'Apakah bisa mengajukan kredit untuk motor bekas tahun 2020? Dokumen apa saja yang perlu disiapkan?',
                'is_read' => false,
            ]
        );

        ContactMessage::updateOrCreate(
            [
                'email' => 'pelanggan.setia@example.com',
                'subject' => 'Terima kasih pelayanan MotoLease',
            ],
            [
                'name' => 'Pelanggan Setia',
                'message' => 'Proses pengajuan saya berjalan cepat. Terima kasih untuk tim MotoLease.',
                'is_read' => true,
            ]
        );
    }
}
