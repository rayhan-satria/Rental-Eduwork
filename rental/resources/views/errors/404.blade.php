<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman tidak ditemukan - Roda Dua Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 text-center">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-bold text-teal-700">Roda Dua Rental</a>

        <p class="mt-10 text-6xl font-bold text-teal-700">404</p>
        <h1 class="mt-4 text-2xl font-bold">Halaman tidak ditemukan</h1>
        <p class="mt-2 max-w-md text-gray-600">Alamat yang kamu buka tidak ada atau sudah dipindah. Coba cek lagi alamatnya, atau kembali ke katalog.</p>

        <a href="{{ route('catalog.index') }}" class="mt-8 px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Ke katalog motor</a>
    </main>
</body>
</html>
