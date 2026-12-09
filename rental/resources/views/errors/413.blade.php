<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>File terlalu besar - Roda Dua Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 text-center">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-bold text-teal-700">Roda Dua Rental</a>

        <p class="mt-10 text-6xl font-bold text-teal-700">413</p>
        <h1 class="mt-4 text-2xl font-bold">Ukuran file terlalu besar</h1>
        <p class="mt-2 max-w-md text-gray-600">Foto yang kamu kirim melebihi batas. Pakai foto berukuran maksimal 2 MB, lalu coba lagi.</p>

        <a href="{{ url()->previous() }}" class="mt-8 px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Kembali dan coba lagi</a>
    </main>
</body>
</html>
