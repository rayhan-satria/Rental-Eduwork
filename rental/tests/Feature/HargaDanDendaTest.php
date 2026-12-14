<?php

// Tes rumus harga sewa per jam tambahan dan denda keterlambatan.
// Angka aturannya memakai nilai bawaan di menu Pengaturan:
// toleransi 15 menit, Rp 30.000 per jam, lebih dari 6 jam dihitung 1 hari.

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Support\Carbon;

const HARGA_HARIAN = 150000;

function hargaSewa(int $menit): array
{
    $mulai = Carbon::parse('2026-12-16 10:00');

    return Booking::priceBreakdown(HARGA_HARIAN, $mulai, $mulai->copy()->addMinutes($menit));
}

function dendaTelat(int $menitTelat): int
{
    $batas = Carbon::parse('2026-12-17 10:00');
    $booking = new Booking(['end_date' => $batas, 'daily_price' => HARGA_HARIAN]);

    return $booking->calculateLateFee($batas->copy()->addMinutes($menitTelat));
}

// ---------- Harga sewa ----------

test('sewa tepat 1 hari dihitung 1 hari', function () {
    expect(hargaSewa(24 * 60))->toMatchArray(['days' => 1, 'extra_fee' => 0, 'total' => 150000]);
});

test('kelebihan 10 menit masih dalam toleransi', function () {
    expect(hargaSewa(24 * 60 + 10))->toMatchArray(['days' => 1, 'extra_fee' => 0, 'total' => 150000]);
});

test('1 hari 2 jam dikenai 2 jam tambahan', function () {
    expect(hargaSewa(26 * 60))->toMatchArray(['days' => 1, 'extra_hours' => 2, 'extra_fee' => 60000, 'total' => 210000]);
});

test('jam tambahan dibulatkan ke atas', function () {
    // 1 hari 1 jam 20 menit dihitung 2 jam tambahan
    expect(hargaSewa(24 * 60 + 80))->toMatchArray(['extra_hours' => 2, 'extra_fee' => 60000]);
});

test('biaya jam tambahan tidak melebihi harga 1 hari', function () {
    // 6 jam x 30.000 = 180.000, dibatasi jadi 150.000
    expect(hargaSewa(30 * 60))->toMatchArray(['extra_fee' => 150000, 'total' => 300000]);
});

test('lebih dari 6 jam tambahan dihitung 1 hari penuh', function () {
    expect(hargaSewa(31 * 60))->toMatchArray(['days' => 1, 'extra_fee' => 150000, 'total' => 300000]);
});

test('2 hari 3 jam', function () {
    expect(hargaSewa(51 * 60))->toMatchArray(['days' => 2, 'extra_fee' => 90000, 'total' => 390000]);
});

test('harga ikut berubah kalau tarif per jam diubah admin', function () {
    Setting::set('late_fee_per_hour', 20000);

    expect(hargaSewa(26 * 60))->toMatchArray(['extra_fee' => 40000, 'total' => 190000]);
});

// ---------- Denda telat ----------

test('telat sampai 15 menit tidak kena denda', function () {
    expect(dendaTelat(0))->toBe(0);
    expect(dendaTelat(15))->toBe(0);
});

test('telat 16 menit kena denda 1 jam', function () {
    expect(dendaTelat(16))->toBe(30000);
});

test('telat 2 jam 10 menit dihitung 3 jam', function () {
    expect(dendaTelat(130))->toBe(90000);
});

test('denda per jam tidak melebihi harga 1 hari', function () {
    // 6 jam x 30.000 = 180.000, dibatasi jadi 150.000
    expect(dendaTelat(6 * 60))->toBe(150000);
});

test('telat lebih dari 6 jam dihitung per 24 jam', function () {
    expect(dendaTelat(7 * 60))->toBe(150000);
    expect(dendaTelat(30 * 60))->toBe(300000);
});

test('dikembalikan lebih awal tidak kena denda', function () {
    expect(dendaTelat(-60))->toBe(0);
});
