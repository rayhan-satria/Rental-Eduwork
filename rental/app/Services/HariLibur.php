<?php

namespace App\Services;

use App\Models\Setting;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

// Hari rental tutup. Di hari ini motor tidak bisa diambil atau dikembalikan,
// tapi sewa yang melewati hari libur tetap boleh.
// Datanya disimpan di tabel settings (kunci "hari_libur") dalam bentuk JSON.
class HariLibur
{
    private const KUNCI = 'hari_libur';

    // Semua libur yang belum lewat, dari yang paling dekat.
    // Tiap item punya: id, name, start_date, end_date (Y-m-d), dan date_label.
    public static function upcoming(): Collection
    {
        return static::all()
            ->where('end_date', '>=', now()->format('Y-m-d'))
            ->sortBy('start_date')
            ->values();
    }

    // Libur yang jatuh pada satu tanggal (null kalau rental buka)
    public static function onDate(DateTimeInterface $date): ?object
    {
        $tanggal = $date->format('Y-m-d');

        return static::all()->first(
            fn ($libur) => $libur->start_date <= $tanggal && $libur->end_date >= $tanggal
        );
    }

    public static function find(string $id): ?object
    {
        return static::all()->firstWhere('id', $id);
    }

    public static function add(string $name, string $startDate, ?string $endDate = null): object
    {
        $id = Str::random(8);

        static::save(static::all()->push((object) [
            'id' => $id,
            'name' => $name,
            'start_date' => Carbon::parse($startDate)->format('Y-m-d'),
            'end_date' => Carbon::parse($endDate ?? $startDate)->format('Y-m-d'),
        ]));

        return static::find($id);
    }

    public static function remove(string $id): void
    {
        static::save(static::all()->where('id', '!=', $id));
    }

    private static function all(): Collection
    {
        return collect(json_decode(Setting::get(self::KUNCI) ?? '[]'))->map(function ($libur) {
            $mulai = Carbon::parse($libur->start_date)->translatedFormat('j M Y');
            $selesai = Carbon::parse($libur->end_date)->translatedFormat('j M Y');
            $libur->date_label = $mulai === $selesai ? $mulai : $mulai . ' sampai ' . $selesai;

            return $libur;
        });
    }

    private static function save(Collection $daftar): void
    {
        Setting::set(self::KUNCI, $daftar->map(fn ($libur) => [
            'id' => $libur->id,
            'name' => $libur->name,
            'start_date' => $libur->start_date,
            'end_date' => $libur->end_date,
        ])->values()->toJson());
    }
}
