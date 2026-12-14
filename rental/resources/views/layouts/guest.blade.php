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
        <div class="min-h-screen flex">

            {{-- Kiri: foto banner dan slogan. Disembunyikan di layar kecil --}}
            <div id="panel-foto-login" class="hidden lg:flex lg:w-1/2 relative bg-teal-900 bg-cover bg-center"
                style="background-image: url('{{ asset('storage/rental banner.avif') }}')">
                <div class="absolute inset-0 bg-teal-900/80"></div>

                <div class="relative z-10 flex flex-col justify-between w-full p-12 text-white">
                    <a href="{{ route('catalog.index') }}" class="text-2xl font-bold">Roda Dua Rental</a>

                    <div>
                        <h2 class="text-4xl font-bold leading-tight">Sewa motor gampang,<br>tinggal pilih dan jalan.</h2>

                        <ul class="mt-8 space-y-3 text-teal-50">
                            <li class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-sm">&check;</span>
                                Lihat motor yang tersedia sesuai tanggal sewa
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-sm">&check;</span>
                                Bayar online lewat QRIS, transfer bank, atau e-wallet
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-sm">&check;</span>
                                Pantau status pesanan dari mana saja
                            </li>
                        </ul>
                    </div>

                    <p class="text-sm text-teal-100">&copy; {{ date('Y') }} Roda Dua Rental</p>
                </div>
            </div>

            {{-- Kanan: form login, daftar, atau halaman akun lainnya --}}
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-4 py-10 bg-gray-50">

                {{-- Nama rental, klik untuk kembali ke katalog. Di layar besar sudah ada di panel kiri --}}
                <div class="text-center lg:hidden">
                    <a href="{{ route('catalog.index') }}" class="text-3xl font-bold text-teal-700">Roda Dua Rental</a>
                    <p class="mt-1 text-sm text-gray-600">Sewa motor gampang, tinggal pilih dan jalan</p>
                </div>

                <div class="w-full sm:max-w-md mt-6 lg:mt-0 px-6 py-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                    {{ $slot }}
                </div>

                <a href="{{ route('catalog.index') }}" class="mt-6 text-sm font-semibold text-teal-700 hover:underline">Lihat katalog motor tanpa masuk</a>
            </div>
        </div>
    </body>
</html>
