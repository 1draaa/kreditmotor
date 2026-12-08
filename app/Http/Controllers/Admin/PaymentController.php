<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (! Auth::check() || Auth::user()->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Payment::with(['application', 'user', 'recorder'])->latest('paid_at')->latest();

        if ($request->filled('type')) {
            $query->where('payment_type', $request->string('type'));
        }

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('application', function ($query) use ($search) {
                    $query->where('application_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                })->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        $payments = $query->paginate(10)->withQueryString();

        $totalPaid = Payment::sum('amount');

        return view('admin.payments.index', compact('payments', 'totalPaid'));
    }

    public function store(Request $request, int $id)
    {
        $application = Application::findOrFail($id);

        $request->validate([
            'payment_type' => ['required', 'in:dp,angsuran,denda,lainnya'],
            'amount' => ['required', 'integer', 'min:1'],
            'method' => ['required', 'in:tunai,transfer,va,ewallet,lainnya'],
            'paid_at' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->payments()->create([
            'user_id' => $application->user_id,
            'payment_type' => $request->input('payment_type'),
            'amount' => $request->integer('amount'),
            'method' => $request->input('method'),
            'paid_at' => $request->input('paid_at'),
            'reference_number' => $request->input('reference_number'),
            'notes' => $request->input('notes'),
            'recorded_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(int $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
