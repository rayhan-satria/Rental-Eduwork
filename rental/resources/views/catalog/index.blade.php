@extends('layouts.customer')

@section('title', 'Katalog Motor')

@section('content')

    <!-- Hero Banner -->
    <div
        class="relative bg-cover bg-center text-white py-20"
        style="background-image: url('{{ asset('storage/rental banner.avif') }}')"
    >
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-black/60"></div>

        {{-- Konten --}}
        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Sewa Motor Berkualitas
            </h1>

            <p class="text-lg text-gray-200 max-w-3xl mx-auto">
                Temukan motor impianmu untuk perjalanan yang menyenangkan.
                Pilih dari berbagai jenis motor yang tersedia dan nikmati
                pengalaman berkendara yang tak terlupakan.
            </p>
        </div>

        {{-- Ketentuan --}}
        <div class="absolute bottom-0 left-0 right-0 bg-black/60 py-4 text-center">
            <a href="{{ route('terms.index') }}"
                class="bg-teal-800 p-2 rounded-lg"
            >
                Syarat dan Ketentuan
            </a>
            <p class="text-sm text-gray-200 max-w-3xl mx-auto mt-2">
                *Syarat dan ketentuan berlaku. Pastikan untuk membaca dan memahami
                ketentuan sebelum melakukan penyewaan motor.
            </p>

        </div>
    </div>

    {{-- Isi halaman: filter di kiri, daftar motor di kanan --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row gap-8">

        {{-- Kolom filter --}}
        <aside class="lg:w-64 lg:shrink-0">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col gap-5">

                {{-- Cari nama --}}
                <div class="flex flex-col gap-2">
                    <label for="q" class="font-semibold">Cari motor</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Contoh: Vario"
                        class="rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500">
                </div>

                {{-- Jenis motor --}}
                <fieldset class="flex flex-col gap-2">
                    <legend class="font-semibold mb-2">Jenis motor</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['' => 'Semua', 'matic' => 'Matic', 'manual' => 'Manual', 'sport' => 'Sport'] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="{{ $value }}" class="sr-only peer" @checked(request('category', '') === $value)>
                                <span class="inline-block px-4 py-2 rounded-lg border border-gray-400 text-sm font-medium text-gray-700 peer-checked:bg-teal-700 peer-checked:border-teal-700 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-teal-500 peer-focus-visible:ring-offset-2">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- Hanya yang tersedia --}}
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="available" value="1" @checked(request()->boolean('available'))
                        class="h-5 w-5 rounded border-gray-400 text-teal-700 focus:ring-teal-500">
                    <span>Hanya yang tersedia</span>
                </label>

                <button type="submit" class="py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Tampilkan</button>

                @if (request()->hasAny(['q', 'category', 'available']))
                    <a href="{{ route('catalog.index') }}" class="text-center text-sm font-semibold text-teal-700 hover:underline">Hapus filter</a>
                @endif
            </form>
        </aside>

        {{-- Daftar motor --}}
        <section class="flex-1 min-w-0">
            <div class="flex items-baseline justify-between mb-6">
                <h1 class="text-2xl font-bold">Pilih motor kamu</h1>
                <p class="text-sm text-gray-600">{{ $motorcycles->count() }} jenis motor</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse ($motorcycles as $motorcycle)
                    <x-customer.motorcycle-card :motorcycle="$motorcycle" />
                @empty
                    <p class="text-gray-600">Tidak ada motor yang cocok. Coba ubah atau hapus filternya.</p>
                @endforelse
            </div>
        </section>
    </main>

@endsection