<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MidtransController extends Controller
{
    private const PESAN = [
        'lunas' => ['success', 'Pembayaran berhasil. Pesanan kamu sudah dikonfirmasi.'],
        'menunggu' => ['error', 'Pembayaran belum kami terima. Selesaikan pembayaran, lalu klik "Saya sudah bayar, cek status".'],
        'batal' => ['error', 'Pembayaran sudah kami terima, tapi pesanan ini sudah dibatalkan. Hubungi admin lewat WhatsApp untuk pengembalian dana.'],
        'gagal' => ['error', 'Pembayaran online tidak selesai. Silakan coba lagi.'],
    ];

    // Customer klik "Bayar sekarang": buat transaksi di Midtrans lalu pindah ke halaman bayarnya
    public function pay(Request $request, Booking $booking, MidtransService $midtrans)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! $midtrans->isConfigured()) {
            return back()->with('error', 'Pembayaran online belum diaktifkan. Kunci Midtrans belum diisi di file .env.');
        }

        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        if ($booking->hold_expires_at && $booking->hold_expires_at->isPast()) {
            return back()->with('error', 'Batas waktu pembayaran sudah lewat. Silakan buat pesanan baru.');
        }

        $validated = $request->validate(
            ['payment_type' => ['required', Rule::in(['dp', 'full_payment'])]],
            [],
            ['payment_type' => 'Jenis pembayaran']
        );

        // Jumlah dihitung di server, bukan dikirim dari browser
        $amount = $validated['payment_type'] === 'dp'
            ? (int) ceil($booking->total_price * Setting::dpPercent() / 100)
            : (int) $booking->total_price;

        $orderId = $booking->booking_code . '-' . now()->format('ymdHis');

        try {
            $hasil = $midtrans->createTransaction(
                $orderId,
                $amount,
                [
                    'first_name' => $request->user()->name,
                    'email' => $request->user()->email,
                ],
                route('payments.midtrans.finish')
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Tidak bisa terhubung ke Midtrans. Cek kunci di file .env dan koneksi internet, lalu coba lagi.');
        }

        // Pembayaran online lama yang belum selesai tidak dipakai lagi
        $booking->payments()
            ->where('payment_method', 'midtrans')
            ->where('status', 'pending')
            ->update(['status' => 'rejected', 'rejection_reason' => 'Diganti dengan pembayaran online yang baru.']);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_type' => $validated['payment_type'],
            'amount' => $amount,
            'payment_method' => 'midtrans',
            'gateway_order_id' => $orderId,
            'gateway_redirect_url' => $hasil['redirect_url'],
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->away($hasil['redirect_url']);
    }

    // Midtrans mengembalikan customer ke sini setelah halaman bayar ditutup
    public function finish(Request $request, MidtransService $midtrans)
    {
        $payment = Payment::with('booking')
            ->where('gateway_order_id', (string) $request->query('order_id'))
            ->firstOrFail();

        abort_unless($payment->booking->user_id === $request->user()->id, 403);

        [$jenis, $pesan] = self::PESAN[$midtrans->sync($payment)];

        return redirect()->route('bookings.show', $payment->booking)->with($jenis, $pesan);
    }

    // Tombol "Saya sudah bayar, cek status"
    public function check(Request $request, Booking $booking, MidtransService $midtrans)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        // Semua pembayaran online dicek, karena customer bisa saja membayar lewat halaman yang lama
        $payments = $booking->payments()
            ->where('payment_method', 'midtrans')
            ->whereNotNull('gateway_order_id')
            ->latest('id')
            ->get();

        if ($payments->isEmpty()) {
            return back()->with('error', 'Belum ada pembayaran online untuk pesanan ini.');
        }

        $hasil = $payments->map(fn ($payment) => $midtrans->sync($payment->setRelation('booking', $booking)));

        // Kalau salah satu sudah dibayar, itu yang dipakai. Kalau tidak, pakai yang terbaru.
        $hasil = $hasil->first(fn ($status) => in_array($status, ['lunas', 'batal'], true)) ?? $hasil->first();
        [$jenis, $pesan] = self::PESAN[$hasil];

        return redirect()->route('bookings.show', $booking)->with($jenis, $pesan);
    }
}
