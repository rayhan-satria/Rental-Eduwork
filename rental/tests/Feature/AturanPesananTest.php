<?php

// Tes aturan pesanan: verifikasi akun, unit yang terkunci, pembayaran online, dan profil.

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\MotorcycleUnit;
use App\Models\User;
use Illuminate\Support\Facades\Http;

function unitUntukTes(): MotorcycleUnit
{
    $motor = Motorcycle::forceCreate([
        'brand' => 'Honda', 'model' => 'Vario', 'category' => 'matic', 'cc' => 160, 'daily_price' => 100000,
    ]);

    return MotorcycleUnit::forceCreate([
        'motorcycle_id' => $motor->id, 'license_plate' => 'DK 1 AB', 'year' => 2024, 'color' => 'Biru',
        'status' => 'available', 'unit_condition' => 'good',
    ]);
}

function pesananUntukTes(User $pemilik, MotorcycleUnit $unit, array $ubah = []): Booking
{
    return Booking::forceCreate(array_merge([
        'booking_code' => 'BKG-ATURAN' . random_int(1000, 9999),
        'user_id' => $pemilik->id,
        'motorcycle_unit_id' => $unit->id,
        'start_date' => now()->addDays(5)->setTime(9, 0),
        'end_date' => now()->addDays(7)->setTime(9, 0),
        'hold_expires_at' => now()->addHours(2),
        'duration_days' => 2,
        'daily_price' => 100000,
        'total_price' => 200000,
        'status' => 'pending_payment',
    ], $ubah));
}

function isianPesanan(MotorcycleUnit $unit): array
{
    return [
        'motorcycle_unit_id' => $unit->id,
        'start_date' => now()->addDays(5)->format('Y-m-d'), 'start_time' => '09:00',
        'end_date' => now()->addDays(7)->format('Y-m-d'), 'end_time' => '09:00',
        'agree_terms' => '1',
    ];
}

function bayarOnline(Booking $pesanan, string $orderId, array $ubah = [])
{
    return $pesanan->payments()->create(array_merge([
        'payment_type' => 'full_payment', 'amount' => 200000, 'payment_method' => 'midtrans',
        'gateway_order_id' => $orderId, 'status' => 'pending', 'submitted_at' => now(),
    ], $ubah));
}

beforeEach(function () {
    config(['services.midtrans.server_key' => 'kunci-tes']);
    Http::preventStrayRequests();
    $this->customer = User::factory()->create(['role' => 'customer', 'is_verified' => true]);
    $this->unit = unitUntukTes();
});

test('customer yang belum diverifikasi tidak bisa memesan', function () {
    $this->customer->update(['is_verified' => false]);

    $this->actingAs($this->customer)
        ->post(route('bookings.store'), isianPesanan($this->unit))
        ->assertSessionHasErrors('error');

    expect(Booking::count())->toBe(0);
});

test('customer yang sudah diverifikasi bisa memesan tanpa mengisi identitas lagi', function () {
    $this->actingAs($this->customer)
        ->post(route('bookings.store'), isianPesanan($this->unit))
        ->assertSessionHasNoErrors();

    expect(Booking::first()->user_id)->toBe($this->customer->id);
});

test('unit tetap terkunci selama pembayaran online masih diproses', function () {
    $lama = pesananUntukTes(User::factory()->create(), $this->unit, ['hold_expires_at' => now()->subHour()]);
    bayarOnline($lama, 'ORDER-1');

    $this->actingAs($this->customer)
        ->post(route('bookings.store'), isianPesanan($this->unit))
        ->assertSessionHasErrors('error');
});

test('unit bebas lagi kalau batas bayar lewat tanpa pembayaran', function () {
    pesananUntukTes(User::factory()->create(), $this->unit, ['hold_expires_at' => now()->subHour()]);

    $this->actingAs($this->customer)
        ->post(route('bookings.store'), isianPesanan($this->unit))
        ->assertSessionHasNoErrors();
});

test('pesanan yang ternyata sudah dibayar online tidak ikut dibatalkan', function () {
    Http::fake(['*' => Http::response(['transaction_status' => 'settlement', 'gross_amount' => '200000.00'])]);
    $pesanan = pesananUntukTes($this->customer, $this->unit);
    bayarOnline($pesanan, 'ORDER-2');

    $this->actingAs($this->customer)->patch(route('bookings.cancel', $pesanan));

    expect($pesanan->fresh()->status)->toBe('approved');
});

test('pembayaran lewat halaman lama tetap dikenali', function () {
    Http::fake([
        '*ORDER-LAMA*' => Http::response(['transaction_status' => 'settlement', 'gross_amount' => '200000.00']),
        '*' => Http::response(['status_code' => '404'], 404),
    ]);
    $pesanan = pesananUntukTes($this->customer, $this->unit);
    bayarOnline($pesanan, 'ORDER-LAMA', ['status' => 'rejected', 'rejection_reason' => 'Diganti']);
    bayarOnline($pesanan, 'ORDER-BARU');

    $this->actingAs($this->customer)->post(route('bookings.payments.check', $pesanan))->assertSessionHas('success');

    expect($pesanan->fresh()->status)->toBe('approved');
});

test('cek status tidak error saat internet putus', function () {
    Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('putus'));
    $pesanan = pesananUntukTes($this->customer, $this->unit);
    bayarOnline($pesanan, 'ORDER-3');

    $this->actingAs($this->customer)
        ->post(route('bookings.payments.check', $pesanan))
        ->assertRedirect(route('bookings.show', $pesanan))
        ->assertSessionHas('error');
});

test('nomor HP yang berisi huruf ditolak', function () {
    $this->actingAs($this->customer)
        ->patch('/profile', [
            'name' => 'Tes', 'email' => $this->customer->email, 'phone_number' => '987837483u4893', 'address' => 'Jl. Contoh',
        ])
        ->assertSessionHasErrors('phone_number');
});

test('akun yang punya pesanan tidak bisa dihapus', function () {
    pesananUntukTes($this->customer, $this->unit);

    $this->actingAs($this->customer)
        ->delete('/profile', ['password' => 'password'])
        ->assertSessionHasErrorsIn('userDeletion', 'password');

    expect($this->customer->fresh())->not->toBeNull();
});
