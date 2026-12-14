<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // Daftar semua pesanan, bisa disaring per status
    public function index(Request $request)
    {
        Booking::cancelExpired();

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
        $booking->cancelIfExpired();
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
                ->whereNotNull('payment_proof') // hanya bukti transfer manual, bukan pembayaran online
                ->update([
                    'status' => 'verified',
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

            $booking->update(['status' => 'approved']);
        });

        ActivityLog::record('pembayaran.setujui', 'Menyetujui pembayaran pesanan ' . $booking->booking_code, $booking);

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
                ->whereNotNull('payment_proof') // hanya bukti transfer manual, bukan pembayaran online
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

        ActivityLog::record(
            'pembayaran.tolak',
            'Menolak pembayaran pesanan ' . $booking->booking_code,
            $booking,
            ['alasan' => $validated['rejection_reason'] ?? null]
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran ditolak. Customer bisa mengunggah bukti baru.');
    }

    // Motor diserahkan ke customer. Sisa pembayaran dilunasi di sini, sebelum motor dibawa.
    public function pickup(Request $request, Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Hanya pesanan berstatus Disetujui yang bisa diserahkan.');
        }

        $booking->load('payments');
        $sisa = $booking->remainingAmount();

        $request->validate(
            ['payment_method' => [$sisa > 0 ? 'required' : 'nullable', 'in:cash,bank_transfer']],
            [],
            ['payment_method' => 'Cara pelunasan']
        );

        DB::transaction(function () use ($request, $booking, $sisa) {
            if ($sisa > 0) {
                $booking->payments()->create([
                    'payment_type' => 'balance_payment',
                    'amount' => $sisa,
                    'payment_method' => $request->input('payment_method'),
                    'status' => 'verified',
                    'verified_by' => $request->user()->id,
                    'paid_at' => now(),
                    'submitted_at' => now(),
                    'verified_at' => now(),
                ]);
            }

            $booking->update(['status' => 'ongoing']);
            $booking->motorcycleUnit()->update(['status' => 'rented']);
        });

        ActivityLog::record(
            'pesanan.ambil',
            'Menyerahkan motor untuk pesanan ' . $booking->booking_code,
            $booking,
            ['pelunasan' => $sisa, 'cara_bayar' => $sisa > 0 ? $request->input('payment_method') : null]
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Motor sudah diserahkan. Pesanan sekarang berstatus Sedang Disewa.');
    }

    // Motor dikembalikan. Denda telat dihitung otomatis dari waktu kembali.
    public function returnUnit(Request $request, Booking $booking)
    {
        if ($booking->status !== 'ongoing') {
            return back()->with('error', 'Hanya pesanan berstatus Sedang Disewa yang bisa dikembalikan.');
        }

        // Waktu kembali diambil dari jam server saat tombol diklik, bukan diketik admin,
        // supaya tidak bisa dimundurkan untuk menghapus denda.
        $kembali = now();
        $denda = $booking->calculateLateFee($kembali);

        DB::transaction(function () use ($request, $booking, $kembali, $denda) {
            if ($denda > 0) {
                $booking->payments()->create([
                    'payment_type' => 'late_fee',
                    'amount' => $denda,
                    'payment_method' => 'cash',
                    'status' => 'verified',
                    'verified_by' => $request->user()->id,
                    'paid_at' => now(),
                    'submitted_at' => now(),
                    'verified_at' => now(),
                ]);
            }

            $booking->update([
                'actual_return_date' => $kembali,
                'late_fee' => $denda,
                'status' => 'completed',
            ]);
            $booking->motorcycleUnit()->update(['status' => 'available']);
        });

        ActivityLog::record(
            'pesanan.kembali',
            'Menerima pengembalian motor untuk pesanan ' . $booking->booking_code,
            $booking,
            [
                'batas_kembali' => $booking->end_date->format('d M Y H:i'),
                'waktu_kembali' => $kembali->format('d M Y H:i'),
                'denda' => $denda,
            ]
        );

        $pesan = $denda > 0
            ? 'Motor sudah dikembalikan. Denda keterlambatan Rp ' . number_format($denda, 0, ',', '.') . '.'
            : 'Motor sudah dikembalikan tepat waktu. Tidak ada denda.';

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', $pesan);
    }
}
