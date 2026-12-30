<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use App\Models\Payment;
use App\Models\User;

class DashboardController extends Controller
{
    // Status pesanan yang dihitung sebagai "berhasil disewa"
    private const STATUS_TERSEWA = ['approved', 'ongoing', 'completed'];

    // Halaman ringkasan untuk admin: armada, pesanan, pendapatan, dan grafik
    public function index()
    {
        // Supaya angka di dashboard tidak menghitung pesanan yang sudah kedaluwarsa
        Booking::cancelExpired();

        // --- Armada ---
        $totalMotorcycles = Motorcycle::count();
        $totalUnits = MotorcycleUnit::count();

        // Jumlah unit per status, contoh hasilnya: ['available' => 4, 'rented' => 1]
        $unitsPerStatus = MotorcycleUnit::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // --- Pesanan ---
        // Jumlah pesanan per status, contoh: ['pending_payment' => 2, 'approved' => 1]
        $bookingsPerStatus = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalBookings = $bookingsPerStatus->sum();
        $totalRented = $bookingsPerStatus->only(self::STATUS_TERSEWA)->sum();

        // Pendapatan = jumlah pembayaran yang sudah disetujui admin
        $revenue = Payment::where('status', 'verified')->sum('amount');

        // --- Grafik: 5 motor yang paling banyak disewa ---
        $topMotorcycles = Booking::with('motorcycleUnit.motorcycle')
            ->whereIn('status', self::STATUS_TERSEWA)
            ->get()
            ->groupBy(fn ($booking) => $booking->motorcycleUnit->motorcycle->full_name ?? 'Tidak diketahui')
            ->map->count()
            ->sortDesc()
            ->take(5);

        // --- 5 pesanan terbaru ---
        $latestBookings = Booking::with(['user', 'motorcycleUnit.motorcycle'])
            ->latest()
            ->take(5)
            ->get();

        // --- Verifikasi pelanggan ---
        $pendingVerificationCount = User::where('role', 'customer')
            ->where('is_verified', false)
            ->count();

        return view('admin.dashboard', compact(
            'totalMotorcycles',
            'totalUnits',
            'unitsPerStatus',
            'bookingsPerStatus',
            'totalBookings',
            'totalRented',
            'revenue',
            'topMotorcycles',
            'latestBookings',
            'pendingVerificationCount'
        ));
    }
}
