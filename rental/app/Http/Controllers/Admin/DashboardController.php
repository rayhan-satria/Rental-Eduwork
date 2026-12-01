<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;

class DashboardController extends Controller
{
    // Halaman ringkasan armada untuk admin
    public function index()
    {
        $totalMotorcycles = Motorcycle::count();
        $totalUnits = MotorcycleUnit::count();

        // Jumlah unit per status, contoh hasilnya: ['available' => 4, 'rented' => 1]
        $unitsPerStatus = MotorcycleUnit::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact('totalMotorcycles', 'totalUnits', 'unitsPerStatus'));
    }
}
