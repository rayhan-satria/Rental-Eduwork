<header class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('catalog.index') }}" class="text-xl font-bold text-teal-700">Roda Dua Rental</a>

        <nav class="flex items-center gap-3 text-sm font-semibold">
            @auth
                <span class="text-gray-700 font-normal">Halo, {{ Auth::user()->name }}</span>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Halaman Admin</a>
                        @else (Auth::user()->role === 'customer')
                            <a href="{{ route('bookings.index') }}" class="px-4 py-2 rounded-lg border border-teal-700 text-teal-700 hover:bg-teal-50">Pesanan Saya</a>
                            <a href="{{ route('profile.edit') }}"class="px-4 py-2 rounded-lg bg-teal-700 text-white hover:bg-teal-800">Profil Customer</a>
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