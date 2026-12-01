<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Roda Dua Rental')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-gray-900 bg-gray-50 font-sans antialiased">

    <x-customer.navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-customer.footer />

</body>
</html>