<?php

// Tes keamanan: customer hanya boleh melihat dan mengubah pesanannya sendiri,
// dan halaman admin tertutup untuk customer.

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use App\Models\User;

function buatPesanan(User $pemilik, array $ubah = []): Booking
{
    $motor = Motorcycle::forceCreate([
        'brand' => 'Honda',
        'model' => 'Beat',
        'category' => 'matic',
        'cc' => 110,
        'daily_price' => 80000,
    ]);

    $unit = MotorcycleUnit::forceCreate([
        'motorcycle_id' => $motor->id,
        'license_plate' => 'DK ' . random_int(1000, 9999) . ' TS',
        'year' => 2024,
        'color' => 'Hitam',
    ]);

    return Booking::forceCreate(array_merge([
        'booking_code' => 'BKG-TES' . random_int(100000, 999999),
        'user_id' => $pemilik->id,
        'motorcycle_unit_id' => $unit->id,
        'start_date' => now()->addDay(),
        'end_date' => now()->addDays(2),
        'hold_expires_at' => now()->addHours(2),
        'duration_days' => 1,
        'daily_price' => 80000,
        'total_price' => 80000,
        'status' => 'pending_payment',
    ], $ubah));
}

beforeEach(function () {
    $this->pemilik = User::factory()->create(['role' => 'customer']);
    $this->orangLain = User::factory()->create(['role' => 'customer']);
    $this->pesanan = buatPesanan($this->pemilik);
});

// ---------- Melihat pesanan ----------

test('pemilik bisa membuka detail pesanannya', function () {
    $this->actingAs($this->pemilik)
        ->get(route('bookings.show', $this->pesanan))
        ->assertOk()
        ->assertSee($this->pesanan->booking_code);
});

test('customer lain tidak bisa membuka detail pesanan orang lain', function () {
    $this->actingAs($this->orangLain)
        ->get(route('bookings.show', $this->pesanan))
        ->assertForbidden();
});

test('pengunjung yang belum login diarahkan ke halaman login', function () {
    $this->get(route('bookings.show', $this->pesanan))
        ->assertRedirect(route('login'));
});

test('daftar Pesanan Saya hanya berisi pesanan sendiri', function () {
    $milikOrangLain = buatPesanan($this->orangLain);

    $this->actingAs($this->pemilik)
        ->get(route('bookings.index'))
        ->assertOk()
        ->assertSee($this->pesanan->booking_code)
        ->assertDontSee($milikOrangLain->booking_code);
});

// ---------- Mengubah pesanan ----------

test('customer lain tidak bisa membatalkan pesanan orang lain', function () {
    $this->actingAs($this->orangLain)
        ->patch(route('bookings.cancel', $this->pesanan))
        ->assertForbidden();

    expect($this->pesanan->fresh()->status)->toBe('pending_payment');
});

test('pemilik bisa membatalkan pesanan yang belum dibayar', function () {
    $this->actingAs($this->pemilik)
        ->patch(route('bookings.cancel', $this->pesanan))
        ->assertRedirect(route('bookings.show', $this->pesanan));

    expect($this->pesanan->fresh()->status)->toBe('cancelled');
});

test('pesanan yang sudah disetujui tidak bisa dibatalkan customer', function () {
    $this->pesanan->update(['status' => 'approved']);

    $this->actingAs($this->pemilik)
        ->patch(route('bookings.cancel', $this->pesanan));

    expect($this->pesanan->fresh()->status)->toBe('approved');
});

test('customer lain tidak bisa mengunggah pembayaran untuk pesanan orang lain', function () {
    $this->actingAs($this->orangLain)
        ->post(route('bookings.payments.store', $this->pesanan), ['payment_type' => 'dp'])
        ->assertForbidden();

    expect($this->pesanan->payments()->count())->toBe(0);
});

test('customer lain tidak bisa memulai pembayaran online untuk pesanan orang lain', function () {
    $this->actingAs($this->orangLain)
        ->post(route('bookings.payments.online', $this->pesanan), ['payment_type' => 'dp'])
        ->assertForbidden();

    expect($this->pesanan->payments()->count())->toBe(0);
});

// ---------- Halaman admin ----------

test('customer tidak bisa membuka halaman admin', function () {
    $this->actingAs($this->pemilik)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($this->pemilik)->get(route('admin.bookings.index'))->assertForbidden();
    $this->actingAs($this->pemilik)->get(route('admin.settings.edit'))->assertForbidden();
});

test('customer tidak bisa menyetujui pembayaran lewat alamat admin', function () {
    $this->pesanan->update(['status' => 'waiting_verification']);

    $this->actingAs($this->pemilik)
        ->patch(route('admin.bookings.approve', $this->pesanan))
        ->assertForbidden();

    expect($this->pesanan->fresh()->status)->toBe('waiting_verification');
});

test('admin bisa membuka pesanan siapa pun', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.bookings.show', $this->pesanan))
        ->assertOk()
        ->assertSee($this->pesanan->booking_code);
});
