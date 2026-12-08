<?php

namespace App\Http\Controllers;

use App\Models\SavedSimulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimulationController extends Controller
{
    public function store(Request $request)
    {
        if (! Auth::check()) {
            return response()->json(['message' => 'Silakan login terlebih dahulu untuk menyimpan simulasi.'], 401);
        }

        $validated = $request->validate([
            'motor_id' => 'nullable|exists:motors,id',
            'motor_name' => 'required|string',
            'price' => 'required|numeric',
            'dp' => 'required|numeric',
            'tenor' => 'required|integer',
            'monthly_installment' => 'required|numeric',
        ]);

        $simulation = Auth::user()->savedSimulations()->create($validated);

        return response()->json([
            'message' => 'Simulasi kredit berhasil disimpan!',
            'simulation' => $simulation,
        ]);
    }

    public function index()
    {
        $simulations = Auth::user()->savedSimulations()->latest()->get();

        $applications = Auth::user()->applications()
            ->with(['motor', 'leasing'])
            ->latest()
            ->get();

        $stats = [
            'total' => $applications->count(),
            'pending' => $applications->whereIn('status', ['pending', 'verifikasi_admin', 'perlu_unggah_ulang'])->count(),
            'approved' => $applications->whereIn('status', ['approved', 'completed'])->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];

        return view('dashboard', compact('simulations', 'applications', 'stats'));
    }

    public function history()
    {
        $simulations = Auth::user()->savedSimulations()->latest()->get();

        return view('customer.riwayat-simulasi', compact('simulations'));
    }

    public function destroy(SavedSimulation $savedSimulation)
    {
        if ($savedSimulation->user_id !== Auth::id()) {
            abort(403);
        }

        $savedSimulation->delete();

        return back()->with('status', 'Simulasi berhasil dihapus.');
    }
}
