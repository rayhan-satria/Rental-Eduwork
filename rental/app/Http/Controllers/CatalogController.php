<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Halaman katalog: daftar jenis motor untuk customer
    public function index(Request $request)
    {
        $motorcycles = Motorcycle::withCount([
            'units as available_units_count' => fn ($query) => $query
                ->where('status', 'available')
                ->where('unit_condition', 'good'),
        ])
            // Cari berdasarkan nama, misalnya "vario" atau "honda beat"
            ->when($request->filled('q'), fn ($query) => $query->whereRaw(
                "CONCAT(brand, ' ', model) LIKE ?",
                ['%' . $request->q . '%']
            ))
            // Saring berdasarkan jenis: matic, manual, atau sport
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            // Hanya motor yang masih punya unit tersedia
            ->when($request->boolean('available'), fn ($query) => $query->whereHas(
                'units',
                fn ($units) => $units
                    ->where('status', 'available')
                    ->where('unit_condition', 'good')
            ))
            ->orderBy('daily_price')
            ->get();

        // Motor yang punya foto, untuk slide di banner (paling banyak 4)
        $heroMotorcycles = Motorcycle::whereNotNull('image')
            ->orderBy('daily_price')
            ->take(4)
            ->get();

        return view('catalog.index', compact('motorcycles', 'heroMotorcycles'));
    }

    public function show(Motorcycle $motorcycle)
    {
        $motorcycle->loadCount([
            'units as available_units_count' => fn ($query) => $query
                ->where('status', 'available')
                ->where('unit_condition', 'good'),
        ]);

        $motorcycle->load('units');

        return view('motorcycles.show', compact('motorcycle'));
    }
}
