<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;

class CatalogController extends Controller
{
    // Halaman katalog: daftar jenis motor untuk customer
    public function index()
    {
        $motorcycles = Motorcycle::withCount([
            'units as available_units_count' => fn ($query) => $query->where('status', 'available'),
        ])->orderBy('daily_price')->get();

        return view('catalog.index', compact('motorcycles'));
    }
}
