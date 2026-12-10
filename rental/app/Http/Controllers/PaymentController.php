<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    // Customer mengunggah bukti transfer untuk satu pesanan
    public function store(Request $request, Booking $booking)
    {
        // Hanya pemilik pesanan yang boleh membayar
        abort_unless($booking->user_id === $request->user()->id, 403);

        // Hanya pesanan yang masih menunggu pembayaran
        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        // Batas waktu bayar (2 jam sejak pesanan dibuat)
        if ($booking->hold_expires_at && $booking->hold_expires_at->isPast()) {
            return back()->with('error', 'Batas waktu pembayaran sudah lewat. Silakan buat pesanan baru.');
        }

        $validated = $request->validate(
            [
                'payment_type' => ['required', Rule::in(['dp', 'full_payment'])],
                'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [],
            [
                'payment_type' => 'Jenis pembayaran',
                'payment_proof' => 'Bukti transfer',
            ]
        );

        // DP = persen dari menu Pengaturan admin, dibulatkan ke atas. Lunas = total.
        $amount = $validated['payment_type'] === 'dp'
            ? ceil($booking->total_price * Setting::dpPercent() / 100)
            : $booking->total_price;

        $path = $request->file('payment_proof')->store('payments', 'public');

        DB::transaction(function () use ($booking, $validated, $amount, $path) {
            Payment::create([
                'booking_id' => $booking->id,
                'payment_type' => $validated['payment_type'],
                'amount' => $amount,
                'payment_method' => 'bank_transfer',
                'payment_proof' => $path,
                'status' => 'pending',
                'paid_at' => now(),
                'submitted_at' => now(),
            ]);

            // Pesanan pindah ke tahap berikutnya: menunggu diperiksa admin
            $booking->update(['status' => 'waiting_verification']);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Admin akan memeriksanya.');
    }
}
