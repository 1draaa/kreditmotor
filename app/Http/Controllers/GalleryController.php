<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class GalleryController extends Controller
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

        $motors = $query->latest()->paginate(9)->withQueryString();
        $brands = Motor::where('is_available', true)->distinct()->orderBy('brand')->pluck('brand');
        $types = Motor::where('is_available', true)->distinct()->orderBy('type')->pluck('type');

        return view('galeri', compact('motors', 'brands', 'types'));
    }
}
