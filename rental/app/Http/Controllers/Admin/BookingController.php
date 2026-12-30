<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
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

        $booking->load([
            'user',
            'motorcycleUnit.motorcycle',
            'payments',
            'bookingInspections.inspector',
            'bookingInspections.damageReports',
        ]);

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

    // Admin memverifikasi pembayaran biaya kerusakan.
    public function verifyDamagePayment(Request $request, Booking $booking)
    {
        if ($booking->status !== 'completed') {
            return back()->with('error', 'Pembayaran kerusakan hanya bisa diverifikasi setelah pesanan selesai.');
        }

        $payment = DB::transaction(function () use ($request, $booking) {

            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'completed') {
                return null;
            }

            $payment = $lockedBooking->payments()
                ->where('payment_type', 'damage_fee')
                ->where('status', 'pending')
                ->whereNotNull('payment_proof')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (!$payment) {
                return null;
            }

            $payment->update([
                'status' => 'verified',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            return $payment;
        });

        if (!$payment) {
            return back()->with('error', 'Bukti pembayaran kerusakan tidak ditemukan atau sudah diproses.');
        }

        ActivityLog::record(
            'pembayaran.kerusakan.setujui',
            'Menyetujui pembayaran biaya kerusakan pesanan ' . $booking->booking_code,
            $booking,
            ['nominal' => $payment->amount]
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran biaya kerusakan berhasil diverifikasi.');
    }

    // Admin menolak pembayaran biaya kerusakan.
    public function rejectDamagePayment(Request $request, Booking $booking)
    {
        if ($booking->status !== 'completed') {
            return back()->with('error', 'Pembayaran kerusakan hanya bisa ditolak setelah pesanan selesai.');
        }

        $request->validate(
            [
                'reason_choice' => ['required', Rule::in(Payment::REJECTION_REASONS)],
                'reason_other' => [
                    'nullable',
                    'required_if:reason_choice,Lainnya',
                    'string',
                    'max:255',
                ],
            ],
            [
                'reason_other.required_if' => 'Tulis alasannya kalau memilih Lainnya.',
            ],
            [
                'reason_choice' => 'Alasan penolakan',
                'reason_other' => 'Alasan lainnya',
            ]
        );

        $reason = $request->input('reason_choice') === 'Lainnya'
            ? $request->input('reason_other')
            : $request->input('reason_choice');

        $payment = DB::transaction(function () use ($request, $booking, $reason) {

            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->status !== 'completed') {
                return null;
            }

            $payment = $lockedBooking->payments()
                ->where('payment_type', 'damage_fee')
                ->where('status', 'pending')
                ->whereNotNull('payment_proof')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (!$payment) {
                return null;
            }

            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            return $payment;
        });

        if (!$payment) {
            return back()->with('error', 'Bukti pembayaran kerusakan tidak ditemukan atau sudah diproses.');
        }

        ActivityLog::record(
            'pembayaran.kerusakan.tolak',
            'Menolak pembayaran biaya kerusakan pesanan ' . $booking->booking_code,
            $booking,
            [
                'nominal' => $payment->amount,
                'alasan' => $reason,
            ]
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pembayaran biaya kerusakan ditolak. Customer bisa mengunggah bukti baru.');
    }


    // Motor diserahkan ke customer. Sisa pembayaran dilunasi di sini, sebelum motor dibawa.
    public function pickup(Request $request, Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Hanya pesanan berstatus Disetujui yang bisa diserahkan.');
            }
        
        if ($booking->bookingInspections()->where('inspection_type', 'before')->exists()) {
            return back()->with('error', 'Inspeksi awal untuk pesanan ini sudah tercatat.');
        }
            
        $booking->load('payments');
        $sisa = $booking->remainingAmount();

        $request->validate(
            ['payment_method' => [$sisa > 0 ? 'required' : 'nullable', 'in:cash,bank_transfer']],
            [],
            ['payment_method' => 'Cara pelunasan']
        );

        $validated = $request->validate([
            'unit_condition' => [
                'required',
                Rule::in(['good', 'needs_repair', 'damaged']),
            ],
            'condition_notes' => ['required', 'string', 'max:2000'],
            'odometer' => ['required', 'integer', 'min:0'],
            'fuel_level' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],
            'inspection_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:2048',
            ],
        ]);

        if ($validated['unit_condition'] !== 'good') {
            return back()
                ->withErrors([
                    'unit_condition' => 'Motor tidak layak diserahkan dalam kondisi ini.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($request, $booking, $sisa, $validated) {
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

            $photoPath = $request->file('inspection_photo')
                ->store('inspections/before', 'public');

            $booking->bookingInspections()->create([
                'inspection_type' => 'before',
                'inspected_by' => $request->user()->id,
                'unit_condition' => $validated['unit_condition'],
                'condition_notes' => $validated['condition_notes'],
                'odometer' => $validated['odometer'],
                'fuel_level' => $validated['fuel_level'],
                'photo_path' => $photoPath,
                'inspection_date' => now(),
            ]);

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

        // Odometer tidak mungkin berkurang dari saat motor diambil
        $odometerAwal = (int) $booking->bookingInspections()->where('inspection_type', 'before')->value('odometer');

        $validated = $request->validate([
            'unit_condition' => [
                'required',
                Rule::in(['good', 'needs_repair', 'damaged']),
            ],
            'condition_notes' => ['required', 'string', 'max:2000'],
            'odometer' => ['required', 'integer', 'min:' . $odometerAwal],
            'fuel_level' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],
            'inspection_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:2048',
            ],
            'damage_description' => [
                'required_if:unit_condition,needs_repair,damaged',
                'nullable',
                'string',
                'max:2000',
            ],
            'estimated_cost' => [
                'required_if:unit_condition,needs_repair,damaged',
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $kembali = now();
        $denda = $booking->calculateLateFee($kembali);

        DB::transaction(function () use ($request, $booking, $kembali, $denda, $validated) {

            $photoPath = $request->file('inspection_photo')
                ->store('inspections/after', 'public');

            $inspection = $booking->bookingInspections()->create([
                'inspection_type' => 'after',
                'inspected_by' => $request->user()->id,
                'unit_condition' => $validated['unit_condition'],
                'condition_notes' => $validated['condition_notes'],
                'odometer' => $validated['odometer'],
                'fuel_level' => $validated['fuel_level'],
                'photo_path' => $photoPath,
                'inspection_date' => $kembali,
            ]);

            if ($validated['unit_condition'] !== 'good') {
                $inspection->damageReports()->create([
                    'description' => $validated['damage_description'],
                    'estimated_cost' => $validated['estimated_cost'],
                    'final_cost' => null,
                ]);
            }

            if ($denda > 0) {
                $booking->payments()->create([
                    'payment_type' => 'late_fee',
                    'amount' => $denda,
                    'payment_method' => 'cash',
                    'status' => 'verified',
                    'verified_by' => $request->user()->id,
                    'paid_at' => $kembali,
                    'submitted_at' => $kembali,
                    'verified_at' => $kembali,
                ]);
            }

            $booking->update([
                'actual_return_date' => $kembali,
                'late_fee' => $denda,
                'status' => 'completed',
            ]);

            $booking->motorcycleUnit()->update([
                'unit_condition' => $validated['unit_condition'],
                'status' => $validated['unit_condition'] === 'good'
                    ? 'available'
                    : 'maintenance',
            ]);
        });

        ActivityLog::record(
            'pesanan.kembali',
            'Menerima pengembalian motor untuk pesanan ' . $booking->booking_code,
            $booking,
            [
                'batas_kembali' => $booking->end_date->format('d M Y H:i'),
                'waktu_kembali' => $kembali->format('d M Y H:i'),
                'denda' => $denda,
                'kondisi_motor' => $validated['unit_condition'],
            ]
        );

        $pesan = $denda > 0
            ? 'Motor dikembalikan. Denda keterlambatan Rp ' . number_format($denda, 0, ',', '.') . '.'
            : 'Motor berhasil dikembalikan tanpa denda keterlambatan.';

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', $pesan);
    }

    public function finalizeDamageCost(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'final_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $hasil = DB::transaction(function () use ($booking, $validated) {

            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'completed') {
                return 'not_completed';
            }

            $inspection = $booking->bookingInspections()
                ->where('inspection_type', 'after')
                ->first();

            $damageReport = $inspection?->damageReports()->first();

            if (!$damageReport) {
                return 'no_report';
            }

            $damagePayment = $booking->payments()
                ->where('payment_type', 'damage_fee')
                ->whereIn('status', ['pending', 'rejected'])
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($booking->payments()
                ->where('payment_type', 'damage_fee')
                ->where('status', 'verified')
                ->exists()) {
                return 'already_paid';
            }

            if ($damagePayment?->status === 'pending' && $damagePayment->payment_proof) {
                return 'being_checked';
            }

            $finalCost = $validated['final_cost'];

            $damageReport->update(['final_cost' => $finalCost]);
            $booking->update(['damage_fee' => $finalCost]);

            if ($finalCost > 0) {
                if ($damagePayment) {
                    $damagePayment->update([
                        'amount' => $finalCost,
                        'payment_method' => null,
                        'payment_proof' => null,
                        'status' => 'pending',
                        'rejection_reason' => null,
                        'paid_at' => null,
                        'verified_by' => null,
                        'verified_at' => null,
                    ]);
                } else {
                    $booking->payments()->create([
                        'payment_type' => 'damage_fee',
                        'amount' => $finalCost,
                        'payment_method' => null,
                        'status' => 'pending',
                        'submitted_at' => now(),
                    ]);
                }
            } elseif ($damagePayment) {
                $damagePayment->delete();
            }

            return 'success';
        });

        $messages = [
            'not_completed' => 'Biaya kerusakan hanya bisa ditetapkan setelah pesanan selesai.',
            'no_report' => 'Laporan kerusakan tidak ditemukan.',
            'already_paid' => 'Biaya kerusakan sudah dibayar dan diverifikasi.',
            'being_checked' => 'Bukti pembayaran sedang diperiksa. Nominal tidak bisa diubah.',
        ];

        if ($hasil !== 'success') {
            return back()->with('error', $messages[$hasil]);
        }

        ActivityLog::record(
            'pesanan.biaya_kerusakan',
            'Menetapkan biaya kerusakan untuk pesanan ' . $booking->booking_code,
            $booking,
            ['biaya_final' => $validated['final_cost']]
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Biaya final kerusakan berhasil ditetapkan.');
    }

}
