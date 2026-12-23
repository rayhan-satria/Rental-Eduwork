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
        // Hanya pemilik pesanan yang boleh membayar.
        abort_unless($booking->user_id === $request->user()->id, 403);

        $validated = $request->validate(
            [
                'payment_type' => [
                    'required',
                    Rule::in(['dp', 'full_payment', 'damage_fee']),
                ],
                'payment_proof' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ],
            [],
            [
                'payment_type' => 'Jenis pembayaran',
                'payment_proof' => 'Bukti transfer',
            ]
        );

        // ALUR 1: Pembayaran biaya kerusakan.
        if ($validated['payment_type'] === 'damage_fee') {

            if ($booking->status !== 'completed') {
                return back()->with('error', 'Tagihan kerusakan hanya bisa dibayar setelah pesanan selesai.');
            }

            $path = $request->file('payment_proof')->store('payments', 'public');

            $hasil = DB::transaction(function () use ($booking, $path) {

                $lockedBooking = Booking::whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBooking->status !== 'completed') {
                    return 'not_completed';
                }

                $damagePayment = $lockedBooking->payments()
                    ->where('payment_type', 'damage_fee')
                    ->whereIn('status', ['pending', 'rejected'])
                    ->latest()
                    ->lockForUpdate()
                    ->first();

                if (!$damagePayment) {
                    return 'not_found';
                }

                if ($damagePayment->amount <= 0) {
                    return 'zero_amount';
                }

                if ((float) $damagePayment->amount !== (float) $lockedBooking->damage_fee) {
                    return 'amount_mismatch';
                }

                if ($damagePayment->status === 'pending' && $damagePayment->payment_proof) {
                    return 'already_submitted';
                }

                $damagePayment->update([
                    'payment_method' => 'bank_transfer',
                    'payment_proof' => $path,
                    'status' => 'pending',
                    'rejection_reason' => null,
                    'paid_at' => now(),
                    'submitted_at' => now(),
                    'verified_by' => null,
                    'verified_at' => null,
                ]);

                return 'success';
            });

            if ($hasil === 'not_completed') {
                return back()->with('error', 'Pesanan belum selesai atau statusnya sudah berubah.');
            }

            if ($hasil === 'not_found') {
                return back()->with('error', 'Tagihan kerusakan tidak ditemukan atau sudah dibayar.');
            }

            if ($hasil === 'zero_amount') {
                return back()->with('error', 'Tagihan kerusakan bernilai Rp0 dan tidak perlu dibayar.');
            }

            if ($hasil === 'amount_mismatch') {
                return back()->with('error', 'Nominal tagihan tidak sesuai. Hubungi admin untuk pemeriksaan.');
            }

            if ($hasil === 'already_submitted') {
                return back()->with('error', 'Bukti pembayaran kerusakan sudah dikirim dan sedang diperiksa admin.');
            }

            return redirect()
                ->route('bookings.show', $booking)
                ->with('success', 'Bukti pembayaran biaya kerusakan berhasil dikirim. Admin akan memeriksanya.');
        }

        // ALUR 2: Pembayaran DP atau lunas seperti sebelumnya.
        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        // Batas waktu pembayaran 2 jam.
        if ($booking->hold_expires_at && $booking->hold_expires_at->isPast()) {
            return back()->with('error', 'Batas waktu pembayaran sudah lewat. Silakan buat pesanan baru.');
        }

        // DP = persentase dari pengaturan admin.
        // Lunas = seluruh total harga sewa.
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

            // Booking menunggu pemeriksaan admin.
            $booking->update([
                'status' => 'waiting_verification',
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Admin akan memeriksanya.');
    }

}
