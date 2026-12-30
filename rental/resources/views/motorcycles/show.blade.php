@extends('layouts.customer')

@section('title', $motorcycle->full_name)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-teal-300 hover:underline">
        &larr; Kembali ke katalog
    </a>

    {{-- Atas: foto di kiri, info utama di kanan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 mt-4 items-start">

        {{-- Foto --}}
        @if ($motorcycle->image_url)
            <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->full_name }}"
                class="w-full aspect-[4/3] object-cover rounded-2xl bg-[radial-gradient(closest-side,#71717a,#18181b)]">
        @else
            <div class="w-full aspect-[4/3] bg-[radial-gradient(closest-side,#71717a,#18181b)] rounded-2xl flex items-center justify-center text-sm text-zinc-200">
                Belum ada foto
            </div>
        @endif

        {{-- Informasi --}}
        <div>
            <div class="flex flex-wrap items-center gap-2 text-sm font-medium">
                @if ($motorcycle->available_units_count > 0)
                    <span class="px-3 py-1 rounded-full bg-emerald-400/15 text-emerald-200">{{ $motorcycle->available_units_count }} unit tersedia</span>
                @else
                    <span class="px-3 py-1 rounded-full bg-zinc-800 text-zinc-300">Tidak tersedia</span>
                @endif
                <span class="px-3 py-1 rounded-full bg-zinc-900 border border-white/10 text-zinc-300">{{ ucfirst($motorcycle->category) }}</span>
                <span class="px-3 py-1 rounded-full bg-zinc-900 border border-white/10 text-zinc-300">{{ $motorcycle->cc }} cc</span>
            </div>

            <h1 class="mt-4 text-4xl md:text-5xl font-semibold">{{ $motorcycle->full_name }}</h1>

            <p class="mt-4 text-3xl font-semibold text-white">
                Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
                <span class="text-base font-normal text-zinc-400">/ hari</span>
            </p>

            <p class="mt-6 text-zinc-300 leading-relaxed">
                {{ $motorcycle->description ?: 'Belum ada deskripsi untuk motor ini.' }}
            </p>

            @if ($motorcycle->available_units_count > 0)
                <a href="#pilih-unit"
                    class="mt-8 block sm:inline-block px-8 py-3 rounded-lg bg-white text-zinc-950 font-semibold text-center transition hover:bg-zinc-200">
                    Pilih unit
                </a>
            @endif
        </div>
    </div>

    {{-- Bawah: satu kartu untuk tiap unit --}}
    <section id="pilih-unit" class="mt-12 scroll-mt-24">
        <h2 class="text-3xl font-semibold mb-6">Pilih unit</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($motorcycle->units as $motorcycleUnit)
                @php
                    $bisaDisewa = $motorcycleUnit->status === 'available' && $motorcycleUnit->unit_condition === 'good';
                @endphp

                <div class="bg-zinc-900 border border-white/10 rounded-2xl p-6 flex flex-col">
                    <p class="text-lg font-semibold">{{ $motorcycleUnit->license_plate }}</p>
                    <p class="mt-1 text-sm text-zinc-400">{{ $motorcycleUnit->color }} · {{ $motorcycleUnit->year }}</p>

                    <div class="mt-auto pt-5">
                        @if (! $bisaDisewa)
                            <span class="block py-2.5 px-4 rounded-lg bg-zinc-800 text-zinc-400 font-semibold text-center cursor-not-allowed">Tidak tersedia</span>
                        @elseif (auth()->user()?->role === 'admin')
                            <span class="block py-2.5 px-4 rounded-lg bg-zinc-800 text-zinc-400 font-semibold text-center cursor-not-allowed">Hanya untuk customer</span>
                        @else
                            {{-- Yang belum login otomatis diarahkan ke halaman login dulu --}}
                            <a href="{{ route('bookings.create', $motorcycleUnit) }}"
                                class="block py-2.5 px-4 rounded-lg bg-white text-zinc-950 font-semibold text-center transition hover:bg-zinc-200">
                                {{ auth()->check() ? 'Sewa sekarang' : 'Masuk untuk menyewa' }}
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-zinc-400">Belum ada unit untuk motor ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
