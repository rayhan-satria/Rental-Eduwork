<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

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

        $pendingUsers = User::where('role', 'customer')
            ->where('is_verified', false)
            ->latest()
            ->take(5)
            ->get();

        $verifiedUsers = User::where('role', 'customer')
            ->where('is_verified', true)
            ->latest()
            ->take(5)
            ->get();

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
            'pendingVerificationCount',
            'pendingUsers',
            'verifiedUsers'
        ));
    }

    public function verifyCustomer(User $user)
    {
        abort_unless($user->role === 'customer', 404);

        if ($user->is_verified) {
            return back()->with('error', 'Pelanggan sudah diverifikasi.');
        }

        if (!$user->ktp_image || !$user->sim_image) {
            return back()->with(
                'error',
                'Dokumen KTP dan SIM pelanggan belum lengkap.'
            );
        }

        $user->update([
            'is_verified' => true,
        ]);

        return back()->with(
            'success',
            'Pelanggan berhasil diverifikasi.'
        );
    }

    public function rejectCustomer(Request $request, User $user)
    {
        abort_unless($user->role === 'customer', 404);

        if ($user->is_verified) {
            return back()->with('error', 'Pelanggan sudah terverifikasi.');
        }

        $validated = $request->validate([
            'verification_note' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        if (!$user->phone_number) {
            return back()->with(
                'error',
                'Nomor telepon pelanggan belum tersedia.'
            );
        }

        $user->update([
            'verification_note' => $validated['verification_note'],
        ]);

        $phone = preg_replace('/\D/', '', $user->phone_number);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = 'Halo, ' . $user->name . ".\n\n"
            . "Mohon maaf, verifikasi akun rental motor Anda belum dapat kami setujui.\n\n"
            . "Alasan: " . $validated['verification_note'] . "\n\n"
            . "Silakan periksa dan unggah ulang dokumen Anda melalui halaman profil. Terima kasih.";

        $whatsappUrl = 'https://wa.me/' . $phone
            . '?text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
    }
}
