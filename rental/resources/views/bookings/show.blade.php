@extends('layouts.customer')

@section('title', 'Pesanan ' . $booking->booking_code)

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    <a href="{{ route('bookings.index') }}" class="text-sm text-teal-700 hover:underline">
        &larr; Semua pesanan saya
    </a>

    {{-- Pesan setelah pesanan berhasil dibuat --}}
    @if (session('success'))
        <div class="mt-4 p-4 rounded-xl bg-green-100 text-green-800 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 flex items-start justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold">Detail Pesanan</h1>
            <p class="text-gray-600 mt-1">Kode pesanan: <span class="font-semibold text-gray-900">{{ $booking->booking_code }}</span></p>
        </div>

        @include('bookings._status-badge', ['booking' => $booking])
    </div>

    {{-- Langkah berikutnya, sesuai status --}}
    <div class="mt-6 p-5 rounded-xl border border-teal-200 bg-teal-50">
        <p class="font-semibold text-teal-800">Langkah berikutnya</p>

        @if ($booking->status === 'pending_payment')
            <p class="mt-1 text-gray-700">
                Lakukan pembayaran sebelum
                <span class="font-semibold">{{ $booking->hold_expires_at->translatedFormat('d M Y, H:i') }} WIB</span>.
                Kalau lewat dari waktu itu, pesanan bisa dibatalkan otomatis.
            </p>
        @elseif ($booking->status === 'waiting_verification')
            <p class="mt-1 text-gray-700">Pembayaran kamu sedang diperiksa admin. Mohon tunggu.</p>
        @elseif ($booking->status === 'approved')
            <p class="mt-1 text-gray-700">Pesanan disetujui. Motor siap diambil sesuai jadwal sewa.</p>
        @elseif ($booking->status === 'ongoing')
            <p class="mt-1 text-gray-700">Motor sedang kamu sewa. Kembalikan paling lambat di tanggal selesai.</p>
        @elseif ($booking->status === 'completed')
            <p class="mt-1 text-gray-700">Sewa sudah selesai. Terima kasih sudah memakai Roda Dua Rental.</p>
        @else
            <p class="mt-1 text-gray-700">Pesanan ini dibatalkan. Kamu bisa membuat pesanan baru dari katalog.</p>
        @endif
    </div>

    {{-- Motor --}}
    <div class="mt-6 bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Motor</h2>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm text-gray-600">Motor</dt>
                <dd class="font-semibold">
                    {{ $booking->motorcycleUnit->motorcycle->brand }}
                    {{ $booking->motorcycleUnit->motorcycle->model }}
                </dd>
            </div>
            <div>
                <dt class="text-sm text-gray-600">Plat nomor</dt>
                <dd class="font-semibold">{{ $booking->motorcycleUnit->license_plate }}</dd>
            </div>
        </dl>
    </div>

    {{-- Jadwal --}}
    <div class="mt-6 bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Jadwal Sewa</h2>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <dt class="text-sm text-gray-600">Mulai</dt>
                <dd class="font-semibold">{{ $booking->start_date->translatedFormat('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-600">Selesai</dt>
                <dd class="font-semibold">{{ $booking->end_date->translatedFormat('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-600">Durasi</dt>
                <dd class="font-semibold">{{ $booking->duration_days }} hari</dd>
            </div>
        </dl>
    </div>

    {{-- Biaya --}}
    <div class="mt-6 bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Rincian Biaya</h2>

        <div class="flex justify-between py-2">
            <span class="text-gray-600">
                Rp {{ number_format($booking->daily_price, 0, ',', '.') }} x {{ $booking->duration_days }} hari
            </span>
            <span>Rp {{ number_format($booking->daily_price * $booking->duration_days, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between py-3 mt-2 border-t border-gray-200 text-lg font-bold">
            <span>Total</span>
            <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('bookings.index') }}"
            class="px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">
            Lihat semua pesanan
        </a>
        <a href="{{ route('catalog.index') }}"
            class="px-5 py-3 rounded-lg border border-teal-700 text-teal-700 font-semibold hover:bg-teal-50">
            Kembali ke katalog
        </a>
    </div>

</div>
@endsection
