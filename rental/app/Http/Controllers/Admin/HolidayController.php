<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Services\HariLibur;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HolidayController extends Controller
{
    // Daftar hari libur yang akan datang, sekaligus form tambah
    public function index()
    {
        $holidays = HariLibur::upcoming();

        return view('admin.holidays.index', compact('holidays'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'start_date' => ['required', 'date', 'after_or_equal:today'],
                'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            ],
            [],
            ['name' => 'Keterangan']
        );

        // Tanggal selesai kosong berarti libur satu hari
        $holiday = HariLibur::add($data['name'], $data['start_date'], $data['end_date'] ?? null);

        ActivityLog::record('libur.tambah', 'Menambah hari libur ' . $holiday->name . ' (' . $holiday->date_label . ')');

        // Pesanan lama tidak diubah otomatis, tapi admin perlu tahu supaya bisa menghubungi customer
        $terdampak = $this->affectedBookings($holiday);

        return redirect()
            ->route('admin.holidays.index')
            ->with('success', 'Hari libur berhasil ditambahkan.')
            ->with('terdampak', $terdampak);
    }

    public function destroy(string $holiday)
    {
        $holiday = HariLibur::find($holiday);
        abort_unless($holiday, 404);

        ActivityLog::record('libur.hapus', 'Menghapus hari libur ' . $holiday->name . ' (' . $holiday->date_label . ')');

        HariLibur::remove($holiday->id);

        return redirect()
            ->route('admin.holidays.index')
            ->with('success', 'Hari libur berhasil dihapus.');
    }

    // Kode pesanan aktif yang jadwal ambil atau kembalinya jatuh di hari libur ini
    private function affectedBookings(object $holiday): array
    {
        $rentang = [Carbon::parse($holiday->start_date)->startOfDay(), Carbon::parse($holiday->end_date)->endOfDay()];

        return Booking::mengunciUnit()
            ->where(fn ($query) => $query
                ->whereBetween('start_date', $rentang)
                ->orWhereBetween('end_date', $rentang))
            ->pluck('booking_code')
            ->all();
    }
}
