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
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-teal-700 text-teal-700 hover:bg-teal-50">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Isi halaman --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-baseline justify-between mb-6">
            <h1 class="text-2xl font-bold">Pilih motor kamu</h1>
            <p class="text-sm text-gray-600">{{ $motorcycles->count() }} jenis motor</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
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
                <p class="text-gray-600">Belum ada motor di katalog.</p>
            @endforelse
        </div>
    </main>

</body>
</html>
