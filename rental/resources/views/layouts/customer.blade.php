<!DOCTYPE html>
<html lang="id" class="tema-gelap scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Roda Dua Rental')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-zinc-100 bg-zinc-950 font-[Montserrat,sans-serif] antialiased min-h-screen flex flex-col">

    <x-customer.navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-customer.footer />

    {{-- Tombol WhatsApp melayang, muncul di semua halaman customer --}}
    <a href="https://wa.me/821068185211?text={{ urlencode(isset($booking) && $booking instanceof \App\Models\Booking ? 'Halo admin Roda Dua Rental, saya mau tanya soal pesanan ' . $booking->booking_code : 'Halo admin Roda Dua Rental, saya mau tanya soal sewa motor.') }}"
        target="_blank" rel="noopener"
        aria-label="Tanya via WhatsApp"
        class="fixed bottom-5 right-5 z-40 flex items-center gap-2 px-4 py-3 rounded-full bg-green-700 text-white font-semibold shadow-lg hover:bg-green-800">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5" aria-hidden="true">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </svg>
        <span class="hidden sm:inline">Tanya via WhatsApp</span>
    </a>

</body>
</html>