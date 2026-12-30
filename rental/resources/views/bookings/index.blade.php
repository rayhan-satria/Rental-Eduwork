@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6">

    <a href="{{ route('catalog.index') }}" class="text-sm text-teal-300 hover:underline">
        &larr; Kembali ke katalog
    </a>

    <h1 class="text-4xl font-semibold mt-3">Pesanan Saya</h1>
    <p class="text-zinc-400 mt-1 mb-6">Semua pesanan sewa motor kamu, dari yang terbaru.</p>

    @forelse ($bookings as $booking)
        <a href="{{ route('bookings.show', $booking) }}"
            class="block bg-zinc-900 border border-white/10 rounded-2xl p-5 sm:p-6 mb-4 transition hover:border-teal-400/60 hover:bg-zinc-800/60">

            <div class="flex items-start justify-between gap-3">
                @if ($booking->motorcycleUnit->motorcycle->image_url)
                    <img src="{{ $booking->motorcycleUnit->motorcycle->image_url }}" alt=""
                        class="h-16 w-20 shrink-0 object-cover rounded-xl bg-zinc-600">
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-lg font-semibold">
                        {{ $booking->motorcycleUnit->motorcycle->brand }}
                        {{ $booking->motorcycleUnit->motorcycle->model }}
                    </p>
                    <p class="text-sm text-zinc-400">
                        {{ $booking->motorcycleUnit->license_plate }} · Kode {{ $booking->booking_code }}
                    </p>
                </div>

                @include('bookings._status-badge', ['booking' => $booking])
            </div>

            <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                <p class="text-sm text-zinc-300">
                    {{ $booking->start_date->translatedFormat('d M Y') }}
                    sampai
                    {{ $booking->end_date->translatedFormat('d M Y') }}
                    ({{ $booking->duration_label }})
                </p>

                <p class="text-xl font-bold text-teal-300">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </p>
            </div>
        </a>
    @empty
        <div class="bg-zinc-900 border border-white/10 rounded-2xl p-12 text-center">
            <p class="font-semibold">Kamu belum punya pesanan.</p>
            <p class="text-zinc-400 mt-1">Pilih motor di katalog untuk mulai menyewa.</p>

            <a href="{{ route('catalog.index') }}"
                class="inline-block mt-5 px-5 py-3 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">
                Lihat katalog motor
            </a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>

</div>
@endsection
