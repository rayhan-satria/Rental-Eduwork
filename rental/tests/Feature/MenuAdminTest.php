<?php

// Tes menu dan halaman admin: semua menu bisa dibuka dan data pelanggan lengkap.

use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('semua menu admin bisa dibuka', function (string $route) {
    $this->actingAs($this->admin)->get(route($route))->assertOk();
})->with([
    'admin.dashboard',
    'admin.bookings.index',
    'admin.reports.index',
    'admin.customers.index',
    'admin.motorcycles.index',
    'admin.motorcycle-units.index',
    'admin.settings.edit',
    'admin.holidays.index',
    'admin.bank-accounts.index',
    'admin.terms.edit',
    'admin.activity-logs.index',
    'profile.edit',
]);

test('halaman pelanggan menampilkan lebih dari 5 pelanggan yang menunggu', function () {
    $pelanggan = User::factory()->count(7)->create(['role' => 'customer', 'is_verified' => false]);

    $halaman = $this->actingAs($this->admin)->get(route('admin.customers.index'))->assertOk();

    $pelanggan->each(fn ($user) => $halaman->assertSee($user->email));
});

test('admin bisa memverifikasi pelanggan yang dokumennya lengkap', function () {
    $pelanggan = User::factory()->create([
        'role' => 'customer', 'is_verified' => false, 'ktp_image' => 'ktp.jpg', 'sim_image' => 'sim.jpg',
    ]);

    $this->actingAs($this->admin)->patch(route('admin.customers.verify', $pelanggan))->assertSessionHas('success');

    expect($pelanggan->fresh()->is_verified)->toBeTrue();
});

test('customer tidak bisa membuka halaman pelanggan', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)->get(route('admin.customers.index'))->assertForbidden();
});
