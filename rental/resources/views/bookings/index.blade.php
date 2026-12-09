@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">

    <a href="{{ route('catalog.index') }}" class="text-sm text-teal-700 hover:underline">
        &larr; Kembali ke katalog
    </a>

    <h1 class="text-3xl font-bold mt-3">Pesanan Saya</h1>
    <p class="text-gray-600 mt-1 mb-6">Semua pesanan sewa motor kamu, dari yang terbaru.</p>

    @forelse ($bookings as $booking)
        <a href="{{ route('bookings.show', $booking) }}"
            class="block bg-white border border-gray-200 rounded-xl p-5 mb-4 hover:border-teal-600">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-lg font-semibold">
                        {{ $booking->motorcycleUnit->motorcycle->brand }}
                        {{ $booking->motorcycleUnit->motorcycle->model }}
                    </p>
                    <p class="text-sm text-gray-600">
                        {{ $booking->motorcycleUnit->license_plate }} · Kode {{ $booking->booking_code }}
                    </p>
                </div>

                @include('bookings._status-badge', ['booking' => $booking])
            </div>

            <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                <p class="text-sm text-gray-700">
                    {{ $booking->start_date->translatedFormat('d M Y') }}
                    sampai
                    {{ $booking->end_date->translatedFormat('d M Y') }}
                    ({{ $booking->duration_days }} hari)
                </p>

                <p class="text-lg font-bold">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </p>
            </div>
        </a>
    @empty
        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
            <p class="font-semibold">Kamu belum punya pesanan.</p>
            <p class="text-gray-600 mt-1">Pilih motor di katalog untuk mulai menyewa.</p>

            <a href="{{ route('catalog.index') }}"
                class="inline-block mt-5 px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">
                Lihat katalog motor
            </a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>

</div>
@endsection
