<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::with('galleries')->where('is_available', true);

        if ($request->filled('q')) {
            $keyword = $request->string('q')->toString();
            $query->where(function ($builder) use ($keyword) {
                $builder->where('name', 'like', "%{$keyword}%")
                    ->orWhere('brand', 'like', "%{$keyword}%")
                    ->orWhere('type', 'like', "%{$keyword}%");
            });
        }

        $brandFilter = array_values(array_filter((array) $request->input('merek', []), fn ($value) => filled($value)));
        if (! empty($brandFilter)) {
            $query->whereIn('brand', $brandFilter);
        }

        $typeFilter = array_values(array_filter((array) $request->input('tipe', []), fn ($value) => filled($value)));
        if (! empty($typeFilter)) {
            $query->whereIn('type', $typeFilter);
        }

        if ($request->filled('tahun_min')) {
            $query->where('year', '>=', $request->input('tahun_min'));
        }

        if ($request->filled('tahun_max')) {
            $query->where('year', '<=', $request->input('tahun_max'));
        }

        if ($request->filled('km_max')) {
            $query->where('odometer', '<=', $request->input('km_max'));
        }

        $motors = $query->latest()->paginate(12)->withQueryString();
        $brands = Motor::where('is_available', true)->distinct()->orderBy('brand')->pluck('brand');
        $types = Motor::where('is_available', true)->distinct()->orderBy('type')->pluck('type');

        return view('katalog', compact('motors', 'brands', 'types'));
    }

    public function show(int $id)
    {
        $motor = Motor::with('galleries')->findOrFail($id);

        return view('katalog.show', compact('motor'));
    }
}
