<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . " - " : "" }}Roda Dua Rental</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10 bg-gray-50">

            {{-- Nama rental, klik untuk kembali ke katalog --}}
            <a href="{{ route('catalog.index') }}" class="text-3xl font-bold text-teal-700">Roda Dua Rental</a>
            <p class="mt-1 text-sm text-gray-600">Sewa motor gampang, tinggal pilih dan jalan</p>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                {{ $slot }}
            </div>

            <a href="{{ route('catalog.index') }}" class="mt-6 text-sm font-semibold text-teal-700 hover:underline">Lihat katalog motor tanpa masuk</a>
        </div>
    </body>
</html>
