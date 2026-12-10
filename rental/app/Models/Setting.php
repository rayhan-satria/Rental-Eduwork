<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Pengaturan yang bisa diubah admin tanpa mengubah kode
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    // Nilai awal, dipakai selama admin belum mengubahnya
    public const DEFAULTS = [
        'dp_percent' => '30',          // persen DP dari total sewa
        'late_grace_minutes' => '15',     // telat sampai sekian menit masih gratis
        'late_fee_per_hour' => '30000',   // denda per jam, dalam rupiah
        'late_daily_after_hours' => '6',  // telat lebih dari sekian jam dihitung sewa tambah hari
        'terms_text' => '',            // kosong = pakai halaman syarat bawaan
    ];

    // Ambil satu pengaturan. Contoh: Setting::get('dp_percent')
    public static function get(string $key): ?string
    {
        $value = static::where('key', $key)->value('value');

        return $value ?? (self::DEFAULTS[$key] ?? null);
    }

    // Simpan satu pengaturan. Contoh: Setting::set('dp_percent', 50)
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function dpPercent(): int
    {
        return (int) static::get('dp_percent');
    }

    public static function lateGraceMinutes(): int
    {
        return (int) static::get('late_grace_minutes');
    }

    public static function lateFeePerHour(): int
    {
        return (int) static::get('late_fee_per_hour');
    }

    public static function lateDailyAfterHours(): int
    {
        return (int) static::get('late_daily_after_hours');
    }
}
