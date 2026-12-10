<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // Daftar semua pesanan, bisa disaring per status
    public function index(Request $request)
    {
        $status = $request->query('status');

        $bookings = Booking::with(['user', 'motorcycleUnit.motorcycle'])
            ->when(
                array_key_exists($status, Booking::STATUSES),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah pesanan yang menunggu diperiksa, untuk ditampilkan di atas tabel
        $waitingCount = Booking::where('status', 'waiting_verification')->count();

        return view('admin.bookings.index', compact('bookings', 'status', 'waitingCount'));
    }

    // Detail satu pesanan beserta bukti transfernya
    public function show(Booking $booking)
    {
        $booking->load(['user', 'motorcycleUnit.motorcycle', 'payments']);

        return view('admin.bookings.show', compact('booking'));
    }

    // Admin menyetujui pembayaran: pembayaran jadi "verified", pesanan jadi "approved"
    public function approve(Request $request, Booking $booking)
    {
        if ($booking->status !== 'waiting_verification') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu verifikasi.');
        }

        DB::transaction(function () use ($request, $booking) {
            $booking->payments()
                ->where('status', 'pending')
                ->update([
                    'status' => 'verified',
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

            $booking->update(['status' => 'approved']);
        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran disetujui. Pesanan sekarang berstatus Disetujui.');
    }

    // Admin menolak pembayaran: pesanan kembali menunggu pembayaran, customer bisa unggah ulang
    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'waiting_verification') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu verifikasi.');
        }

        // Alasan wajib diisi supaya customer tahu apa yang harus diperbaiki
        $request->validate(
            [
                'reason_choice' => ['required', Rule::in(Payment::REJECTION_REASONS)],
                'reason_other' => ['nullable', 'required_if:reason_choice,Lainnya', 'string', 'max:255'],
            ],
            ['reason_other.required_if' => 'Tulis alasannya kalau memilih Lainnya.'],
            ['reason_choice' => 'Alasan penolakan', 'reason_other' => 'Alasan lainnya']
        );

        // Kalau pilih "Lainnya", yang disimpan adalah tulisan admin sendiri
        $validated = [
            'rejection_reason' => $request->input('reason_choice') === 'Lainnya'
                ? $request->input('reason_other')
                : $request->input('reason_choice'),
        ];

        DB::transaction(function () use ($request, $booking, $validated) {
            $booking->payments()
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

            // Beri waktu 2 jam lagi supaya customer bisa mengunggah bukti baru
            $booking->update([
                'status' => 'pending_payment',
                'hold_expires_at' => now()->addHours(2),
            ]);
        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran ditolak. Customer bisa mengunggah bukti baru.');
    }
}
