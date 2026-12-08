<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Leasing;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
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
        $this->customer = User::where('role', 'customer')->firstOrFail();

        $this->motor = Motor::where('is_available', true)->firstOrFail();
        $this->leasing = Leasing::where('is_active', true)->firstOrFail();

        $this->application = Application::create([
            'application_number' => 'APP-PAY-001',
            'user_id' => $this->customer->id,
            'motor_id' => $this->motor->id,
            'leasing_id' => $this->leasing->id,
            'customer_name' => $this->customer->name,
            'customer_phone' => $this->customer->whatsapp,
            'customer_email' => $this->customer->email,
            'customer_address' => 'Jl. Uji No. 9',
            'down_payment' => 3000000,
            'tenor' => 36,
            'monthly_installment' => 500000,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_record_payment_and_customer_sees_history(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.applications.payments.store', $this->application), [
                'payment_type' => 'dp',
                'amount' => 3000000,
                'method' => 'transfer',
                'paid_at' => '2026-12-08',
                'reference_number' => 'TRF-001',
                'notes' => 'DP lunas',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'application_id' => $this->application->id,
            'user_id' => $this->customer->id,
            'payment_type' => 'dp',
            'amount' => 3000000,
            'method' => 'transfer',
            'reference_number' => 'TRF-001',
            'recorded_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('TRF-001')
            ->assertSee('Total Diterima');

        $this->actingAs($this->customer)
            ->get(route('customer.pembayaran'))
            ->assertOk()
            ->assertSee('Riwayat Pembayaran')
            ->assertSee('TRF-001')
            ->assertSee('Total Tagihan')
            ->assertSee('Rp 3.000.000');
    }

    public function test_admin_payment_page_shows_summary_and_payment_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.applications.show', $this->application))
            ->assertOk()
            ->assertSee('Catat Pembayaran Baru')
            ->assertSee('Total Tagihan')
            ->assertSee('Sisa Tagihan')
            ->assertSee('Belum ada pembayaran tercatat');
    }

    public function test_payment_validation_rejects_invalid_input(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.applications.payments.store', $this->application), [
                'payment_type' => 'salah',
                'amount' => -5,
                'method' => 'salah',
                'paid_at' => 'bukan-tanggal',
            ])
            ->assertSessionHasErrors(['payment_type', 'amount', 'method', 'paid_at']);

        $this->assertSame(0, Payment::count());
    }

    public function test_admin_can_delete_payment(): void
    {
        $payment = $this->application->payments()->create([
            'user_id' => $this->customer->id,
            'payment_type' => 'angsuran',
            'amount' => 500000,
            'method' => 'tunai',
            'paid_at' => '2026-12-01',
            'recorded_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.payments.destroy', $payment))
            ->assertRedirect();

        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_customer_cannot_access_admin_payment_routes(): void
    {
        $this->actingAs($this->customer)
            ->get(route('admin.payments.index'))
            ->assertForbidden();

        $this->actingAs($this->customer)
            ->post(route('admin.applications.payments.store', $this->application), [
                'payment_type' => 'dp',
                'amount' => 1000,
                'method' => 'tunai',
                'paid_at' => '2026-12-08',
            ])
            ->assertForbidden();

        $this->assertSame(0, Payment::count());
    }

    public function test_guest_is_redirected_from_payment_history(): void
    {
        $this->get(route('customer.pembayaran'))->assertRedirect(route('login'));
    }

    public function test_customer_only_sees_own_payments(): void
    {
        $otherCustomer = User::create([
            'name' => 'Pelanggan Lain',
            'email' => 'pelanggan.lain@example.com',
            'password' => bcrypt('password123'),
            'nik' => '3201010101010088',
            'whatsapp' => '081234567899',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $otherApplication = Application::create([
            'application_number' => 'APP-PAY-002',
            'user_id' => $otherCustomer->id,
            'motor_id' => $this->motor->id,
            'leasing_id' => $this->leasing->id,
            'customer_name' => $otherCustomer->name,
            'customer_phone' => $otherCustomer->whatsapp,
            'customer_address' => 'Jl. Lain No. 1',
            'down_payment' => 1000000,
            'tenor' => 12,
            'monthly_installment' => 200000,
            'status' => 'approved',
        ]);

        $this->application->payments()->create([
            'user_id' => $this->customer->id,
            'payment_type' => 'dp',
            'amount' => 3000000,
            'method' => 'transfer',
            'paid_at' => '2026-12-08',
            'recorded_by' => $this->admin->id,
        ]);

        $otherApplication->payments()->create([
            'user_id' => $otherCustomer->id,
            'payment_type' => 'dp',
            'amount' => 1000000,
            'method' => 'tunai',
            'paid_at' => '2026-12-07',
            'recorded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->customer)
            ->get(route('customer.pembayaran'))
            ->assertOk()
            ->assertSee('Rp 3.000.000')
            ->assertDontSee('Rp 1.000.000');

        $this->assertSame(1, $response->viewData('payments')->count());
    }

    public function test_payment_history_pagination_and_filter(): void
    {
        foreach (range(1, 12) as $i) {
            $this->application->payments()->create([
                'user_id' => $this->customer->id,
                'payment_type' => $i % 2 === 0 ? 'angsuran' : 'dp',
                'amount' => 500000,
                'method' => 'transfer',
                'paid_at' => now()->subDays($i)->toDateString(),
                'reference_number' => "TRF-{$i}",
                'recorded_by' => $this->admin->id,
            ]);
        }

        $this->actingAs($this->admin)
            ->get(route('admin.payments.index', ['type' => 'angsuran']))
            ->assertOk()
            ->assertSee('TRF-2')
            ->assertDontSee('TRF-3');

        $this->actingAs($this->admin)
            ->get(route('admin.payments.index', ['q' => 'TRF-5']))
            ->assertOk()
            ->assertSee('TRF-5')
            ->assertDontSee('TRF-6');

        $this->actingAs($this->customer)
            ->get(route('customer.pembayaran'))
            ->assertOk()
            ->assertSee('TRF-1');
    }

    public function test_non_numeric_payment_ids_return_not_found(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/payments/abc')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->delete('/admin/payments/abc')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->post('/admin/applications/abc/payments', [
                'payment_type' => 'dp',
                'amount' => 1000,
                'method' => 'tunai',
                'paid_at' => '2026-12-08',
            ])
            ->assertNotFound();
    }
}
