@extends('layouts.customer')

@section('title', $motorcycle->brand . ' ' . $motorcycle->model)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <a href="{{ route('catalog.index') }}"
        class="text-sm text-teal-700 hover:underline">
        &larr; Kembali ke katalog
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-4">

        {{-- Foto --}}
        <div>
            @if ($motorcycle->image)
                <img src="{{ $motorcycle->image_url}}"
                    alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}"
                    class="w-full h-max object-cover rounded-xl">
            @else
                <div class="h-max bg-gray-200 flex items-center justify-center text-sm text-gray-600 rounded-xl">
                    Belum ada foto
                </div>
            @endif
        </div>

        {{-- Informasi --}}
        <div>
            <h1 class="text-3xl font-bold mb-4">
                {{ $motorcycle->brand }} {{ $motorcycle->model }}
            </h1>

            <p class="text-gray-600 mb-4">
                Harga per hari: Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
            </p>

            <p class="text-gray-600 mb-4">
                Jumlah unit tersedia: {{ $motorcycle->available_units_count }}
            </p>

            <p class="mb-4">
                {{ ucfirst($motorcycle->category) }} · {{ $motorcycle->cc }} cc
            </p>

            <p>
                {{ $motorcycle->description ?: 'Tidak ada deskripsi.' }}
            </p>
            
        </div>
        <div class="md:col-span-2">
            <h2 class="text-2xl font-semibold mb-4">Daftar Unit</h2>

            <div class="space-y-4">
                @forelse ($motorcycle->units as $motorcycleUnit)
                    <div class="flex items-center justify-between gap-4 border-b pb-4">
                        {{-- Informasi Unit --}}
                        <div>
                            <p><strong>Plat Nomor:</strong> {{ $motorcycleUnit->license_plate }}</p>
                            <p><strong>Tahun:</strong> {{ $motorcycleUnit->year }}</p>
                            <p><strong>Warna:</strong> {{ $motorcycleUnit->color }}</p>
                        </div>

                        {{-- Tombol --}}
                        @if (auth()->check() && auth()->user()->role === 'customer')
                            @if ($motorcycleUnit->status === 'available' && $motorcycleUnit->unit_condition === 'good')
                                <a href="{{ route('bookings.create', $motorcycleUnit) }}"
                                    class="shrink-0 py-2 px-4 rounded-lg bg-teal-700 text-white font-semibold text-center hover:bg-teal-800">
                                    Sewa Sekarang
                                </a>
                                @else
                                <span class="shrink-0 py-2 px-4 rounded-lg bg-gray-400 text-white font-semibold text-center cursor-not-allowed">
                                    Tidak Tersedia
                                </span>
                            @endif
                        @else
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <span class="shrink-0 py-2 px-4 rounded-lg bg-gray-400 text-white font-semibold text-center cursor-not-allowed">
                                    Hanya untuk customer
                                </span>
                            @else
                                <span class="shrink-0 py-2 px-4 rounded-lg bg-gray-400 text-white font-semibold text-center cursor-not-allowed">
                                    Login untuk menyewa
                                </span>
                            @endif
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">
                        Belum ada unit.
                    </p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection