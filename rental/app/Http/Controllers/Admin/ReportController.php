<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date', 'required_with:end_date', 'before_or_equal:end_date'],
            'end_date' => ['nullable', 'date', 'required_with:start_date', 'after_or_equal:start_date'],
        ]);

        $payments = Payment::with([
            'booking.user',
            'booking.motorcycleUnit.motorcycle',
        ])
            ->where('status', 'verified')
            ->when($validated['start_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '>=', $date);
            })
            ->when($validated['end_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '<=', $date);
            })
            ->latest('verified_at')
            ->paginate(15)
            ->withQueryString();

        $totalIncome = Payment::where('status', 'verified')
            ->when($validated['start_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '>=', $date);
            })
            ->when($validated['end_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '<=', $date);
            })
            ->sum('amount');

        $totalTransactions = Payment::where('status', 'verified')
            ->when($validated['start_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '>=', $date);
            })
            ->when($validated['end_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '<=', $date);
            })
            ->count();

        return view('admin.reports.index', compact(
            'payments',
            'totalIncome',
            'totalTransactions',
            'validated'
        ));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date', 'required_with:end_date', 'before_or_equal:end_date'],
            'end_date' => ['nullable', 'date', 'required_with:start_date', 'after_or_equal:start_date'],
        ]);

        $payments = Payment::with([
            'booking.user',
            'booking.motorcycleUnit.motorcycle',
        ])
            ->where('status', 'verified')
            ->when($validated['start_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '>=', $date);
            })
            ->when($validated['end_date'] ?? null, function ($query, $date) {
                $query->whereDate('verified_at', '<=', $date);
            })
            ->latest('verified_at')
            ->get();

        return response()->streamDownload(function () use ($payments) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan benar di Excel.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Tanggal Verifikasi',
                'Kode Booking',
                'Customer',
                'Motor',
                'Plat Nomor',
                'Jenis Pembayaran',
                'Metode Pembayaran',
                'Nominal',
            ], ';');

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->verified_at?->format('d/m/Y H:i') ?? '-',
                    $payment->booking->booking_code ?? '-',
                    $payment->booking->user->name ?? '-',
                    $payment->booking->motorcycleUnit->motorcycle->full_name ?? '-',
                    $payment->booking->motorcycleUnit->license_plate ?? '-',
                    $payment->payment_type,
                    $payment->payment_method ?? '-',
                    $payment->amount,
                ], ';');
            }

            fclose($file);
        }, 'laporan-transaksi-' . now()->format('Y-m-d-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}