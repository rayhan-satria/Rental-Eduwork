<?php

// Tes hari libur: motor tidak bisa diambil atau dikembalikan saat rental tutup.

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use App\Models\User;
use App\Services\HariLibur;

function hariKe(int $hari): string
{
    return now()->addDays($hari)->format('Y-m-d');
}

function buatLibur(int $mulai, int $selesai): object
{
    return HariLibur::add('Nyepi', hariKe($mulai), hariKe($selesai));
}

beforeEach(function () {
    $this->customer = User::factory()->create(['role' => 'customer', 'is_verified' => true]);
    $this->admin = User::factory()->create(['role' => 'admin']);

    $motor = Motorcycle::forceCreate([
        'brand' => 'Honda', 'model' => 'Beat', 'category' => 'matic', 'cc' => 110, 'daily_price' => 80000,
    ]);
    $this->unit = MotorcycleUnit::forceCreate([
        'motorcycle_id' => $motor->id, 'license_plate' => 'DK 2 LB', 'year' => 2024, 'color' => 'Hitam',
        'status' => 'available', 'unit_condition' => 'good',
    ]);

    $this->pesan = fn (int $mulai, int $selesai) => $this->actingAs($this->customer)->post(route('bookings.store'), [
        'motorcycle_unit_id' => $this->unit->id,
        'start_date' => hariKe($mulai), 'start_time' => '09:00',
        'end_date' => hariKe($selesai), 'end_time' => '09:00',
        'agree_terms' => '1',
    ]);
});

test('motor tidak bisa diambil di hari libur', function () {
    buatLibur(5, 6);

    ($this->pesan)(6, 8)->assertSessionHasErrors('start_date');

    expect(Booking::count())->toBe(0);
});

test('motor tidak bisa dikembalikan di hari libur', function () {
    buatLibur(5, 6);

    ($this->pesan)(3, 5)->assertSessionHasErrors('end_date');

    expect(Booking::count())->toBe(0);
});

test('sewa yang melewati hari libur tetap bisa', function () {
    buatLibur(5, 6);

    ($this->pesan)(4, 7)->assertSessionHasNoErrors();

    expect(Booking::count())->toBe(1);
});

test('admin bisa menambah libur satu hari dan menghapusnya', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.holidays.store'), ['name' => 'Galungan', 'start_date' => hariKe(10)])
        ->assertSessionHasNoErrors();

    $libur = HariLibur::upcoming()->first();
    expect($libur->end_date)->toBe($libur->start_date);

    $this->actingAs($this->admin)->delete(route('admin.holidays.destroy', $libur->id));
    expect(HariLibur::upcoming()->count())->toBe(0);
});

test('admin diberi tahu kalau ada pesanan di hari libur', function () {
    ($this->pesan)(5, 8);

    $this->actingAs($this->admin)
        ->post(route('admin.holidays.store'), ['name' => 'Nyepi', 'start_date' => hariKe(5)])
        ->assertSessionHas('terdampak', [Booking::first()->booking_code]);
});

test('customer tidak bisa membuka atau menambah hari libur', function () {
    $this->actingAs($this->customer)->get(route('admin.holidays.index'))->assertForbidden();
    $this->actingAs($this->customer)
        ->post(route('admin.holidays.store'), ['name' => 'Libur', 'start_date' => hariKe(5)])
        ->assertForbidden();
});
