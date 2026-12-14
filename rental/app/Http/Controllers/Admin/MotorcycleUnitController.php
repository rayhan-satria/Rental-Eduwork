<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotorcycleUnitController extends Controller
{
    // Tabel unit motor
    public function index(Request $request)
    {
        $status = $request->query('status');
        $motorcycleId = $request->query('motorcycle_id');
        $q = trim((string) $request->query('q'));

        $units = MotorcycleUnit::with('motorcycle')
            ->when(array_key_exists($status, MotorcycleUnit::STATUSES), fn ($query) => $query->where('status', $status))
            ->when($motorcycleId, fn ($query) => $query->where('motorcycle_id', $motorcycleId))
            // Cari plat nomor, spasi diabaikan: "dk1234" cocok dengan "DK 1234 AB"
            ->when($q !== '', fn ($query) => $query->whereRaw(
                "REPLACE(LOWER(license_plate), ' ', '') LIKE ?",
                ['%' . str_replace(' ', '', strtolower($q)) . '%']
            ))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Pilihan untuk filter jenis motor
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();

        return view('admin.units.index', compact('units', 'status', 'motorcycleId', 'q', 'motorcycles'));
    }

    public function create()
    {
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();
        return view('admin.units.create', compact('motorcycles'));
    }

    public function store(Request $request)
    {
        $data = $this->validateUnit($request);

        MotorcycleUnit::create($data);

        return redirect()->route('admin.motorcycle-units.index')
            ->with('success', 'Unit motor berhasil ditambahkan.');
    }

    public function edit(MotorcycleUnit $motorcycleUnit)
    {
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();
        return view('admin.units.edit', [
            'unit' => $motorcycleUnit,
            'motorcycles' => $motorcycles,
        ]);
    }

    public function update(Request $request, MotorcycleUnit $motorcycleUnit)
    {
        $data = $this->validateUnit($request, $motorcycleUnit);

        $motorcycleUnit->update($data);

        return redirect()->route('admin.motorcycle-units.index')
            ->with('success', 'Unit motor berhasil diperbarui.');
    }

    public function destroy(MotorcycleUnit $motorcycleUnit)
    {
        // Cek apakah unit memiliki riwayat booking
        if ($motorcycleUnit->bookings()->exists()) {
            return redirect()
                ->route('admin.motorcycle-units.index')
                ->with('error', 'Unit tidak dapat dihapus karena sudah memiliki riwayat booking.');
        }

        $motorcycleUnit->delete();

        return redirect()
            ->route('admin.motorcycle-units.index')
            ->with('success', 'Unit motor berhasil dihapus.');
    }

    private function validateUnit(Request $request, ?MotorcycleUnit $unit = null)
    {
        $data = $request->validate([
            'motorcycle_id' => 'required|exists:motorcycles,id',
            'license_plate' => [
                'required', 'string', 'max:20',
                Rule::unique('motorcycle_units', 'license_plate')->ignore($unit?->id),
            ],
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'color' => 'required|string|max:50',
            'unit_condition' => ['required', Rule::in(array_keys(MotorcycleUnit::CONDITIONS))],
            'status' => ['required', Rule::in(array_keys(MotorcycleUnit::STATUSES))],
        ]);

        // Plat nomor selalu disimpan dengan huruf besar: "dk 1234 ab" → "DK 1234 AB"
        $data['license_plate'] = strtoupper($data['license_plate']);

        return $data;
    }
}