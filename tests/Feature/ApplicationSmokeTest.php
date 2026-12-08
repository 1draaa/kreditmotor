<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\Leasing;
use App\Models\Motor;
use App\Models\SavedSimulation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApplicationSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $customer;

    protected Motor $motor;

    protected Leasing $leasing;

    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'nik' => '3201010101010091',
            'whatsapp' => '081234567811',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $this->motor = Motor::where('is_available', true)->firstOrFail();
        $this->leasing = Leasing::where('is_active', true)->firstOrFail();

        $this->application = Application::create([
            'application_number' => 'APP-SMOKE-001',
            'user_id' => $this->customer->id,
            'motor_id' => $this->motor->id,
            'leasing_id' => $this->leasing->id,
            'customer_name' => $this->customer->name,
            'customer_phone' => $this->customer->whatsapp,
            'customer_email' => $this->customer->email,
            'customer_address' => 'Jl. Uji No. 1',
            'down_payment' => 3000000,
            'tenor' => 36,
            'monthly_installment' => 500000,
            'status' => 'pending',
        ]);
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/katalog', '/galeri', '/simulasi', '/pembiayaan', '/asuransi', '/artikel', '/kebijakan-privasi', '/bantuan', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('katalog.show', $this->motor))->assertOk();
        $this->get('/galeri?q=Honda')->assertOk();
        $this->get('/galeri?q=Honda&merek%5B%5D=&tipe%5B%5D=')->assertOk()
            ->assertViewHas('motors', fn ($motors) => $motors->count() > 0);
        $this->get('/katalog?merek%5B%5D=&tipe%5B%5D=')->assertOk()
            ->assertViewHas('motors', fn ($motors) => $motors->count() > 0);
    }

    public function test_creator_profile_appears_on_dashboards(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ardiansyah Maulana')
            ->assertSee('Muhamad Sahril');

        $this->actingAs($this->customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Ardiansyah Maulana')
            ->assertSee('Muhamad Sahril');

        SavedSimulation::create([
            'user_id' => $this->customer->id,
            'motor_id' => $this->motor->id,
            'motor_name' => $this->motor->name,
            'price' => $this->motor->price,
            'dp' => 3000000,
            'tenor' => 36,
            'monthly_installment' => 500000,
        ]);

        $this->actingAs($this->customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ardiansyah Maulana');
    }

    public function test_admin_pages_render_and_are_protected(): void
    {
        $this->actingAs($this->customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($this->admin);

        foreach ([
            route('admin.dashboard'),
            route('admin.motors.index'),
            route('admin.motors.create'),
            route('admin.motors.edit', $this->motor),
            route('admin.applications.index'),
            route('admin.applications.show', $this->application),
            route('admin.messages.index'),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.edit', $this->customer),
            route('admin.settings'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_customer_pages_render(): void
    {
        $this->actingAs($this->customer);

        foreach ([
            route('customer.dashboard'),
            route('customer.pengajuan'),
            route('customer.pengajuan.show', $this->application),
            route('customer.dokumen'),
            route('customer.profile'),
            route('customer.riwayat-simulasi'),
            route('pengajuan.create', ['motor_id' => $this->motor->id, 'dp' => 3000000, 'tenor' => 36]),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('pengajuan.create'))->assertRedirect(route('katalog'));
    }

    public function test_registration_login_and_logout_flow(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'pelanggan.baru@example.com',
            'nik' => '3201010101010077',
            'whatsapp' => '081234567877',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan.baru@example.com',
            'role' => 'customer',
        ]);

        $this->post(route('login.store'), [
            'email' => 'pelanggan.baru@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => $this->admin->email,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_contact_message_can_be_stored_and_managed(): void
    {
        $payload = [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'subject' => 'Tanya Pembiayaan',
            'message' => 'Apakah bisa mengajukan kredit motor bekas?',
        ];

        $this->post(route('bantuan.store'), $payload)->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'siti@example.com',
            'subject' => 'Tanya Pembiayaan',
        ]);

        $message = ContactMessage::where('email', 'siti@example.com')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Tanya Pembiayaan');

        $this->actingAs($this->admin)
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect();

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($this->admin)
            ->patch(route('admin.messages.read-all'))
            ->assertRedirect();

        $this->assertSame(0, ContactMessage::where('is_read', false)->count());

        $this->actingAs($this->admin)
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect();

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_customer_can_save_simulation_and_create_application(): void
    {
        $this->actingAs($this->customer)
            ->postJson(route('simulations.store'), [
                'motor_id' => $this->motor->id,
                'motor_name' => $this->motor->name,
                'price' => $this->motor->price,
                'dp' => 3000000,
                'tenor' => 36,
                'monthly_installment' => 500000,
            ])
            ->assertOk();

        $this->assertDatabaseHas('saved_simulations', [
            'user_id' => $this->customer->id,
            'motor_id' => $this->motor->id,
        ]);

        $simulation = SavedSimulation::where('user_id', $this->customer->id)->firstOrFail();

        $this->actingAs($this->customer)
            ->delete(route('simulations.destroy', $simulation))
            ->assertRedirect();

        $this->assertDatabaseMissing('saved_simulations', ['id' => $simulation->id]);

        $this->actingAs($this->customer)
            ->post(route('pengajuan.store'), [
                'motor_id' => $this->motor->id,
                'leasing_id' => $this->leasing->id,
                'dp' => 3000000,
                'tenor' => 36,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'user_id' => $this->customer->id,
            'motor_id' => $this->motor->id,
            'status' => 'pending',
        ]);
    }

    public function test_non_numeric_ids_return_not_found(): void
    {
        $this->get('/katalog/abc')->assertNotFound();

        $this->actingAs($this->customer)
            ->get('/customer/pengajuan/abc')
            ->assertNotFound();

        $this->actingAs($this->customer)
            ->delete('/customer/pengajuan/abc')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get('/admin/applications/abc')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get('/admin/users/abc/edit')
            ->assertNotFound();
    }

    public function test_customer_can_delete_application(): void
    {
        $this->actingAs($this->customer)
            ->delete(route('customer.pengajuan.destroy', $this->application))
            ->assertRedirect();

        $this->assertDatabaseMissing('applications', ['id' => $this->application->id]);
    }

    public function test_admin_can_manage_application_status(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.applications.approve', $this->application))
            ->assertRedirect();

        $this->assertSame('survey', $this->application->fresh()->status);

        $this->actingAs($this->admin)
            ->post(route('admin.applications.reject', $this->application), [
                'catatan_admin' => 'Dokumen KTP kurang jelas, mohon unggah ulang.',
            ])
            ->assertRedirect();

        $this->assertSame('perlu_unggah_ulang', $this->application->fresh()->status);
    }

    public function test_admin_can_manage_messages_users_and_motors(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'pengguna.baru@example.com',
                'nik' => '3201010101010099',
                'whatsapp' => '081234567899',
                'role' => 'customer',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $newUser = User::where('email', 'pengguna.baru@example.com')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $newUser), [
                'name' => 'Pengguna Diperbarui',
                'email' => 'pengguna.baru@example.com',
                'nik' => '3201010101010099',
                'whatsapp' => '081234567899',
                'role' => 'customer',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['name' => 'Pengguna Diperbarui']);

        $this->actingAs($this->admin)
            ->post(route('admin.motors.store'), [
                'brand' => 'Honda',
                'name' => 'Motor Uji Otomatis',
                'type' => 'Matic',
                'year' => 2024,
                'price' => 20000000,
                'odometer' => 1000,
                'tax_status' => 'Hidup',
                'bahan_bakar' => 'Bensin',
                'grade_kondisi' => 'Grade A',
                'is_available' => '1',
                'description' => 'Unit untuk pengujian.',
            ])
            ->assertRedirect(route('admin.motors.index'));

        $motor = Motor::where('name', 'Motor Uji Otomatis')->firstOrFail();

        $this->assertDatabaseHas('motors', [
            'id' => $motor->id,
            'is_available' => true,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.motors.update', $motor), [
                'brand' => 'Honda',
                'name' => 'Motor Uji Diperbarui',
                'type' => 'Matic',
                'year' => 2024,
                'price' => 21000000,
                'odometer' => 1500,
                'tax_status' => 'Hidup',
                'bahan_bakar' => 'Bensin',
                'grade_kondisi' => 'Grade A',
                'is_available' => '0',
                'description' => 'Unit untuk pengujian.',
            ])
            ->assertRedirect(route('admin.motors.index'));

        $this->assertDatabaseHas('motors', [
            'id' => $motor->id,
            'name' => 'Motor Uji Diperbarui',
            'is_available' => false,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.motors.destroy', $motor))
            ->assertRedirect(route('admin.motors.index'));

        $this->assertDatabaseMissing('motors', ['id' => $motor->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $newUser))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }

    public function test_customer_can_upload_documents_and_update_profile(): void
    {
        $this->actingAs($this->customer)
            ->post(route('dokumen.store'), [
                'ktp' => UploadedFile::fake()->image('ktp.jpg'),
                'kk' => UploadedFile::fake()->image('kk.jpg'),
                'slip_gaji' => UploadedFile::fake()->image('slip.jpg'),
            ])
            ->assertRedirect();

        $this->assertSame('verifikasi_admin', $this->application->fresh()->status);
        $this->assertNotNull($this->application->fresh()->dokumen_ktp);

        $this->actingAs($this->customer)
            ->put(route('customer.profile.update'), [
                'name' => 'Budi Santoso Updated',
                'email' => 'budi@example.com',
                'nik' => '3201010101010091',
                'whatsapp' => '081234567811',
            ])
            ->assertRedirect();

        $this->assertSame('Budi Santoso Updated', $this->customer->fresh()->name);
    }
}
