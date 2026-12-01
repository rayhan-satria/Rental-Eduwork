<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Motor - Roda Dua Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="text-xl font-bold text-teal-700">Roda Dua Rental</a>

            <nav class="flex items-center gap-3 text-sm font-semibold">
                @auth
                                        <span class="text-gray-700 font-normal">Halo, {{ Auth::user()->name }}</span>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.motorcycles.index') }}" class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Halaman Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg border border-teal-700 text-teal-700 hover:bg-teal-50">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-teal-700 text-teal-700 hover:bg-teal-50">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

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
                    <article class="bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col">
                        {{-- Foto --}}
                        @if ($motorcycle->image_url)
                            <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->full_name }}" class="h-44 w-full object-cover">
                        @else
                            <div class="h-44 bg-gray-200 flex items-center justify-center text-sm text-gray-600">Belum ada foto</div>
                        @endif

                        {{-- Info --}}
                        <div class="p-4 flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-lg font-semibold">{{ $motorcycle->full_name }}</h2>

                                @if ($motorcycle->available_units_count > 0)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 whitespace-nowrap">Tersedia</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700 whitespace-nowrap">Habis</span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-600">{{ ucfirst($motorcycle->category) }} · {{ $motorcycle->cc }} cc</p>

                            <p class="mt-1 text-lg font-bold">
                                Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
                                <span class="text-sm font-normal text-gray-600">/ hari</span>
                            </p>
                        </div>
                    </article>
                @empty
                    <p class="text-gray-600">Tidak ada motor yang cocok. Coba ubah atau hapus filternya.</p>
                @endforelse
            </div>
        </section>
    </main>

</body>
</html>
