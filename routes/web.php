<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CreditApplicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\SimulationController;
use App\Models\Motor;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $motors = Motor::with('galleries')->where('is_available', true)->take(6)->get();

    return view('welcome', compact('motors'));
})->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [CatalogController::class, 'show'])->whereNumber('id')->name('katalog.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::get('/simulasi', function () {
    $motors = Motor::with('galleries')->where('is_available', true)->get();

    return view('simulasi', compact('motors'));
})->name('simulasi');
Route::view('/pembiayaan', 'pembiayaan')->name('pembiayaan');
Route::view('/asuransi', 'asuransi')->name('asuransi');
Route::view('/artikel', 'artikel')->name('artikel');
Route::view('/kebijakan-privasi', 'kebijakan-privasi')->name('kebijakan-privasi');
Route::view('/bantuan', 'bantuan')->name('bantuan');
Route::post('/bantuan', [ContactController::class, 'store'])->name('bantuan.store');

// Auth Routes
Route::view('/login', 'pages.auth.login')->name('login');
Route::view('/register', 'pages.auth.register')->name('register');
// POST /login ditangani Fortify (guard, throttle, dan challenge dua faktor).
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Simulation Routes
Route::post('/simulations', [SimulationController::class, 'store'])->name('simulations.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [SimulationController::class, 'index'])->name('dashboard');

    Route::get('customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('customer/pengajuan', [CustomerController::class, 'pengajuan'])->name('customer.pengajuan');
    Route::get('customer/pengajuan/{id}', [CustomerController::class, 'showApplication'])->whereNumber('id')->name('customer.pengajuan.show');
    Route::delete('customer/pengajuan/{id}', [CustomerController::class, 'destroy'])->whereNumber('id')->name('customer.pengajuan.destroy');
    Route::get('customer/pengaturan', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::get('settings/profile', [CustomerController::class, 'profile'])->name('profile.edit'); // alias for old route
    Route::put('customer/pengaturan/profil', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('customer/pengaturan/password', [CustomerController::class, 'updatePassword'])->name('customer.password.update');
    Route::delete('customer/pengaturan/hapus-akun', [CustomerController::class, 'deleteAccount'])->name('customer.delete');
    Route::get('customer/riwayat-simulasi', [SimulationController::class, 'history'])->name('customer.riwayat-simulasi');
    Route::get('customer/pembayaran', [CustomerController::class, 'pembayaran'])->name('customer.pembayaran');
    Route::get('customer/dokumen', [DocumentController::class, 'index'])->name('customer.dokumen');
    Route::post('customer/dokumen', [DocumentController::class, 'store'])->name('dokumen.store');
    Route::delete('/simulations/{savedSimulation}', [SimulationController::class, 'destroy'])->name('simulations.destroy');

    // Pengajuan Routes
    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('applications', [CreditApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{id}', [CreditApplicationController::class, 'show'])->whereNumber('id')->name('applications.show');
    Route::patch('applications/{id}/update-status', [CreditApplicationController::class, 'updateStatus'])->whereNumber('id')->name('applications.update-status');
    Route::post('applications/{id}/approve', [CreditApplicationController::class, 'approve'])->whereNumber('id')->name('applications.approve');
    Route::post('applications/{id}/reject', [CreditApplicationController::class, 'reject'])->whereNumber('id')->name('applications.reject');

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('applications/{id}/payments', [PaymentController::class, 'store'])->whereNumber('id')->name('applications.payments.store');
    Route::delete('payments/{id}', [PaymentController::class, 'destroy'])->whereNumber('id')->name('payments.destroy');

    Route::get('motors', [MotorController::class, 'index'])->name('motors.index');
    Route::get('motors/create', [MotorController::class, 'create'])->name('motors.create');
    Route::post('motors', [MotorController::class, 'store'])->name('motors.store');
    Route::get('motors/{motor}/edit', [MotorController::class, 'edit'])->name('motors.edit');
    Route::put('motors/{motor}', [MotorController::class, 'update'])->name('motors.update');
    Route::delete('motors/{motor}', [MotorController::class, 'destroy'])->name('motors.destroy');
    Route::delete('motors/{motor}/galleries/{gallery}', [MotorController::class, 'destroyGallery'])->name('motors.galleries.destroy');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{id}/edit', [UserController::class, 'edit'])->whereNumber('id')->name('users.edit');
    Route::put('users/{id}', [UserController::class, 'update'])->whereNumber('id')->name('users.update');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->whereNumber('id')->name('users.destroy');

    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    Route::patch('messages/read-all', [ContactMessageController::class, 'markAllAsRead'])->name('messages.read-all');
    Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
});

require __DIR__.'/settings.php';
