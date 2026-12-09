<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sesi berakhir - Roda Dua Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 text-center">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-bold text-teal-700">Roda Dua Rental</a>

        <p class="mt-10 text-6xl font-bold text-teal-700">419</p>
        <h1 class="mt-4 text-2xl font-bold">Sesi kamu sudah berakhir</h1>
        <p class="mt-2 max-w-md text-gray-600">Halaman ini terlalu lama dibiarkan terbuka. Kembali ke halaman sebelumnya, muat ulang, lalu coba lagi.</p>

        <a href="{{ url()->previous() }}" class="mt-8 px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Kembali</a>
    </main>
</body>
</html>
