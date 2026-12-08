<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Leasing;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function create(Request $request)
    {
        if (! $request->filled('motor_id')) {
            return redirect()->route('katalog')->with('error', 'Silakan pilih motor terlebih dahulu melalui halaman simulasi.');
        }

        $request->validate([
            'motor_id' => 'required|integer|exists:motors,id',
            'dp' => 'required|numeric|min:0',
            'tenor' => 'required|integer|min:12|max:60',
        ]);

        $motor = Motor::with('galleries')->where('is_available', true)->findOrFail($request->motor_id);
        $leasings = Leasing::where('is_active', true)->orderBy('name')->get();

        if ($leasings->isEmpty()) {
            return redirect()->route('simulasi')->with('error', 'Belum ada mitra leasing aktif. Silakan hubungi admin.');
        }

        $dp = $request->dp;
        $tenor = $request->tenor;

        return view('customer.pengajuan.create', compact('motor', 'leasings', 'dp', 'tenor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|integer|exists:motors,id',
            'leasing_id' => 'required|integer|exists:leasings,id',
            'dp' => 'required|numeric|min:0',
            'tenor' => 'required|integer|min:12|max:60',
        ]);

        $motor = Motor::where('is_available', true)->findOrFail($request->motor_id);
        $leasing = Leasing::where('is_active', true)->findOrFail($request->leasing_id);

        $dp = $request->dp;
        $tenor = $request->tenor;

        if ($dp >= $motor->price) {
            return back()->with('error', 'Uang muka tidak boleh lebih besar atau sama dengan harga motor.');
        }

        $pokokHutang = $motor->price - $dp;
        $totalBunga = $pokokHutang * ($leasing->interest_rate / 100) * ($tenor / 12);
        $cicilanBulanan = round(($pokokHutang + $totalBunga) / $tenor);

        $application = Application::create([
            'application_number' => 'APP-'.strtoupper(uniqid()),
            'user_id' => Auth::id(),
            'motor_id' => $request->motor_id,
            'leasing_id' => $request->leasing_id,
            'customer_name' => Auth::user()->name,
            'customer_phone' => Auth::user()->whatsapp ?? '-',
            'customer_email' => Auth::user()->email,
            'customer_address' => '-',
            'down_payment' => $dp,
            'tenor' => $tenor,
            'monthly_installment' => $cicilanBulanan,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.dokumen')->with('success', 'Pengajuan berhasil dibuat, silakan lengkapi dokumen.');
    }
}
