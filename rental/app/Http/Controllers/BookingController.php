<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Services\HariLibur;
use App\Models\MotorcycleUnit;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        // Pesanan yang lewat batas bayar dibatalkan dulu, supaya daftarnya selalu benar
        Booking::cancelExpired();

        $bookings = auth()
            ->user()
            ->bookings()
            ->with('motorcycleUnit.motorcycle')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    // Detail satu pesanan. Hanya pemilik pesanan yang boleh melihat.
    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->cancelIfExpired();
        $booking->load([
            'motorcycleUnit.motorcycle',
            'payments',
            ]);

        return view('bookings.show', compact('booking'));
    }

    // Customer membatalkan pesanannya sendiri, hanya selama belum dibayar
    public function cancel(Booking $booking, MidtransService $midtrans)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini sudah diproses, jadi tidak bisa dibatalkan dari sini. Hubungi admin.');
        }

        // Pastikan dulu tidak ada pembayaran online yang ternyata sudah masuk
        foreach ($booking->payments()->where('payment_method', 'midtrans')->where('status', 'pending')->get() as $payment) {
            $payment->setRelation('booking', $booking);

            if ($midtrans->sync($payment) === 'lunas') {
                return redirect()
                    ->route('bookings.show', $booking)
                    ->with('error', 'Pembayaran kamu sudah masuk, jadi pesanan tidak dibatalkan. Hubungi admin kalau tetap ingin membatalkan.');
            }
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function create(MotorcycleUnit $motorcycleUnit)
    {
        $motorcycleUnit->load('motorcycle');

        if (
            $motorcycleUnit->status !== 'available' ||
            $motorcycleUnit->unit_condition !== 'good'
        ) {
            return redirect()
                ->route('catalog.index')
                ->with('error', 'Unit motor ini sedang tidak tersedia.');
        }

        // Jadwal unit ini yang sudah dipesan orang, supaya customer tahu sebelum memilih tanggal
        $bookedRanges = Booking::where('motorcycle_unit_id', $motorcycleUnit->id)
            ->where('end_date', '>=', now())
            ->mengunciUnit()
            ->orderBy('start_date')
            ->get(['start_date', 'end_date']);

        $holidays = HariLibur::upcoming();

        return view('bookings.create', compact('motorcycleUnit', 'bookedRanges', 'holidays'));
    }

    public function store(Request $request)
    {
        // Sesuai ketentuan sewa: hanya akun yang sudah diverifikasi admin yang boleh memesan
        if (! $request->user()->is_verified) {
            return back()->withInput()->withErrors([
                'error' => 'Akun kamu belum diverifikasi admin, jadi belum bisa memesan.',
            ]);
        }

        // 1. Validasi input
        $request->validate([
            'motorcycle_unit_id' => 'required|exists:motorcycle_units,id',
            'start_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_date' => 'required|date',
            'end_time' => 'required|date_format:H:i',
            'agree_terms' => 'accepted',
        ]);

        // Gabungkan tanggal dan jam, supaya jam sewa ikut tersimpan
        $startAt = \Illuminate\Support\Carbon::parse($request->start_date . ' ' . $request->start_time);
        $endAt = \Illuminate\Support\Carbon::parse($request->end_date . ' ' . $request->end_time);

        if ($startAt->isPast()) {
            return back()->withInput()->withErrors(['start_date' => 'Waktu mulai harus setelah sekarang.']);
        }

        if ($endAt->lessThanOrEqualTo($startAt)) {
            return back()->withInput()->withErrors(['end_date' => 'Waktu selesai harus setelah waktu mulai.']);
        }

        // Rental tutup di hari libur, jadi motor tidak bisa diambil atau dikembalikan
        if ($libur = HariLibur::onDate($startAt)) {
            return back()->withInput()->withErrors([
                'start_date' => 'Rental libur di tanggal ini (' . $libur->name . '). Pilih tanggal ambil lain.',
            ]);
        }

        if ($libur = HariLibur::onDate($endAt)) {
            return back()->withInput()->withErrors([
                'end_date' => 'Rental libur di tanggal ini (' . $libur->name . '). Pilih tanggal kembali lain.',
            ]);
        }

        // 2. Hitung durasi rental
        $start_date = $startAt->getTimestamp();
        $end_date = $endAt->getTimestamp();

        $diff = $end_date - $start_date;

        if ($diff < 86400) { // 24 jam dalam detik
            return back()
                ->withInput()
                ->withErrors([
                    'end_date' => 'Durasi sewa minimal 24 jam.'
                ]);
        }

        $duration_days = ceil($diff / 86400);

        // 3. Mulai transaksi database
        try {
        $booking = DB::transaction(function () use ($request, $duration_days, $startAt, $endAt) {            
        
        // 4. Cari unit motor
        $motorcycle = MotorcycleUnit::where(
            'id',
            $request->motorcycle_unit_id
        )
            ->lockForUpdate() // Lock the row for update to prevent race conditions
            ->firstOrFail();

        // 4. Periksa status unit
        if (
            $motorcycle->status !== 'available' ||
            $motorcycle->unit_condition !== 'good'
        ) {
            throw new \Exception('Unit motor ini sedang tidak tersedia.');
        }

        // 5. Hitung total harga
        $daily_price = $motorcycle->motorcycle->daily_price;

        // Hari penuh x harga harian + biaya jam tambahan (aturan di menu Pengaturan)
        $rincian = Booking::priceBreakdown((int) $daily_price, $startAt, $endAt);
        $duration_days = $rincian['days'];
        $total_price = $rincian['total'];

        // 6. Periksa booking yang bertabrakan
        $existingBookings = Booking::where(
            'motorcycle_unit_id',
            $motorcycle->id
        )
            ->where('start_date', '<', $endAt)
            ->where('end_date', '>', $startAt)
            ->mengunciUnit()
            ->exists();

        if ($existingBookings) {
            throw new \Exception('Unit ini sudah dipesan untuk tanggal tersebut. Pilih tanggal lain atau unit lain.');
        }

        // 7. Menyimpan booking ke database
        $booking = Booking::create([
            'booking_code' => 'BKG-' . strtoupper(Str::random(10)),
            'user_id' => $request->user()->id,
            'motorcycle_unit_id' => $motorcycle->id,
            'start_date' => $startAt,
            'end_date' => $endAt,
            'actual_return_date' => null,
            'hold_expires_at' => now()->addHours(2), // Hold expires in 2 hours
            'duration_days' => $duration_days,
            'daily_price' => $daily_price,
            'total_price' => $total_price,
            'late_fee' => 0,
            'damage_fee' => 0,
            'status' => 'pending_payment',
            'notes' => null,
        ]);
            return $booking;
        });
        }
            catch (\Exception $e) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'error' => $e->getMessage()
                    ]);

        }
        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat. Selesaikan pembayaran dalam 2 jam supaya pesanan tidak dibatalkan.');
    }
}