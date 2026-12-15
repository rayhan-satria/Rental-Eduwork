<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CatalogController extends Controller
{
    // Halaman katalog: daftar jenis motor untuk customer
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'in:matic,manual,sport'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'start_date' => ['nullable', 'required_with:end_date', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'required_with:start_date', 'date', 'after_or_equal:start_date'],        ]);

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : null;

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : null;

        $hasDateFilter = $startDate && $endDate;

        $unitAvailability = function ($units) use ($startDate, $endDate, $hasDateFilter) {
            $units->where('status', 'available')
                ->where('unit_condition', 'good');

            if ($hasDateFilter) {
                $units->whereDoesntHave('bookings', function ($booking) use ($startDate, $endDate) {
                    $booking
                        ->where('start_date', '<', $endDate)
                        ->where('end_date', '>', $startDate)
                        ->where(function ($status) {
                            $status->whereIn('status', [
                                'waiting_verification',
                                'approved',
                                'ongoing',
                            ])
                            ->orWhere(function ($pending) {
                                $pending
                                    ->where('status', 'pending_payment')
                                    ->where('hold_expires_at', '>', now());
                            });
                        });
                });
            }
        };

        $motorcycles = Motorcycle::withCount([
            'units as available_units_count' => $unitAvailability,
        ])
            ->when($request->filled('q'), fn ($query) => $query->whereRaw(
                "CONCAT(brand, ' ', model) LIKE ?",
                ['%' . $request->q . '%']
            ))
            ->when($request->filled('category'), fn ($query) =>
                $query->where('category', $request->category)
            )
            ->when($request->filled('min_price'), fn ($query) =>
                $query->where('daily_price', '>=', $request->min_price)
            )
            ->when($request->filled('max_price'), fn ($query) =>
                $query->where('daily_price', '<=', $request->max_price)
            )
            ->when(
                $request->boolean('available') || $hasDateFilter,
                fn ($query) => $query->whereHas('units', $unitAvailability)
            )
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
