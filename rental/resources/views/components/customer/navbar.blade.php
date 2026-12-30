<header class="sticky top-0 z-50 bg-zinc-950/90 backdrop-blur border-b border-white/10" x-data="{ buka: false }" @keydown.escape="buka = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('catalog.index') }}" class="text-lg font-semibold tracking-wide text-white">Roda Dua Rental</a>

        {{-- Tombol menu, hanya di HP --}}
        <button type="button" @click="buka = ! buka" :aria-expanded="buka" aria-controls="menu-customer"
            class="md:hidden px-4 py-2 rounded-lg border border-white/30 text-sm font-semibold text-white">
            <span x-text="buka ? 'Tutup' : 'Menu'">Menu</span>
        </button>

        {{-- Di HP jadi menu turun ke bawah, di laptop sejajar --}}
        <nav id="menu-customer"
            class="hidden md:flex absolute md:static top-16 inset-x-0 flex-col md:flex-row md:items-center gap-3 p-4 md:p-0 bg-zinc-950 md:bg-transparent border-b border-white/10 md:border-0 shadow-lg md:shadow-none text-sm font-semibold text-center"
            :class="{ 'hidden': ! buka, 'flex': buka }">
            @auth
                <span class="text-zinc-300 font-normal">Halo, {{ Auth::user()->name }}</span>
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-white text-zinc-950 transition hover:bg-zinc-200">Halaman Admin</a>
                @else
                    <a href="{{ route('bookings.index') }}" class="px-4 py-2 rounded-lg bg-white text-zinc-950 transition hover:bg-zinc-200">Pesanan Saya</a>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-lg border border-white/30 text-white transition hover:bg-white/10">Profil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 rounded-lg text-zinc-300 transition hover:bg-white/10">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-white/30 text-white transition hover:bg-white/10">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-white text-zinc-950 transition hover:bg-zinc-200">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
