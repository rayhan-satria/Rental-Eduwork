@php
    // Angka kecil di menu: hal yang perlu dikerjakan admin
    $pesananMenunggu = \App\Models\Booking::where('status', 'waiting_verification')->count();
    $pelangganMenunggu = \App\Models\User::where('role', 'customer')->where('is_verified', false)->count();

    // Menu admin per kelompok. Mau menambah menu? Cukup tambah satu baris di sini.
    // Urutannya: tulisan, nama route, pola route yang dianggap aktif, angka (opsional)
    $menuAdmin = [
        '' => [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ],
        'Transaksi' => [
            ['Pesanan Masuk', 'admin.bookings.index', 'admin.bookings.*', $pesananMenunggu],
            ['Laporan', 'admin.reports.index', 'admin.reports.*'],
            ['Pelanggan', 'admin.customers.index', 'admin.customers.*', $pelangganMenunggu],
        ],
        'Armada' => [
            ['Jenis Motor', 'admin.motorcycles.index', 'admin.motorcycles.*'],
            ['Unit Motor', 'admin.motorcycle-units.index', 'admin.motorcycle-units.*'],
        ],
        'Pengaturan' => [
            ['DP dan Denda', 'admin.settings.edit', 'admin.settings.*'],
            ['Hari Libur', 'admin.holidays.index', 'admin.holidays.*'],
            ['Rekening', 'admin.bank-accounts.index', 'admin.bank-accounts.*'],
            ['Syarat dan Ketentuan', 'admin.terms.edit', 'admin.terms.*'],
            ['Riwayat Aktivitas', 'admin.activity-logs.index', 'admin.activity-logs.*'],
        ],
    ];
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false">
    {{-- Baris atas, hanya di HP dan tablet --}}
    <div class="lg:hidden flex items-center justify-between h-16 px-4 border-b border-zinc-800 bg-zinc-950 text-white">
        <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold">Roda Dua Rental</a>
        <button type="button" @click="open = true" :aria-expanded="open" aria-controls="menu-admin"
            class="px-4 py-2 rounded-lg border border-zinc-700 text-sm font-medium hover:bg-zinc-800">
            Menu
        </button>
    </div>

    {{-- Latar gelap saat menu dibuka di HP --}}
    <div x-show="open" x-cloak @click="open = false" class="lg:hidden fixed inset-0 z-30 bg-black/50"></div>

    {{-- Menu samping --}}
    <aside id="menu-admin" :class="{ 'flex': open, 'hidden': ! open }"
        class="hidden lg:flex fixed inset-y-0 left-0 z-40 w-64 flex-col border-r border-zinc-800 bg-zinc-950 text-zinc-300">
        <div class="flex items-center justify-between h-16 px-5 shrink-0 border-b border-zinc-800">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold text-white">Roda Dua Rental</a>
            <button type="button" @click="open = false" aria-label="Tutup menu" class="lg:hidden px-2 text-2xl leading-none hover:text-white">&times;</button>
        </div>

        <nav aria-label="Menu admin" class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
            @foreach ($menuAdmin as $kelompok => $daftarMenu)
                <div>
                    @if ($kelompok)
                        <p class="px-3 mb-1 text-xs font-semibold text-zinc-400">{{ $kelompok }}</p>
                    @endif

                    @foreach ($daftarMenu as $menu)
                        @php $aktif = request()->routeIs($menu[2]); @endphp
                        <a href="{{ route($menu[1]) }}" @if ($aktif) aria-current="page" @endif
                            class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium {{ $aktif ? 'bg-teal-700 text-white' : 'hover:bg-zinc-800 hover:text-white' }}">
                            {{ $menu[0] }}
                            @if (($menu[3] ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full bg-amber-300 text-xs font-semibold text-zinc-950">{{ $menu[3] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="shrink-0 px-3 py-4 border-t border-zinc-800 text-sm font-medium">
            <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-lg hover:bg-zinc-800 hover:text-white">Lihat Katalog</a>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-teal-700 text-white' : 'hover:bg-zinc-800 hover:text-white' }}">Profil ({{ Auth::user()->name }})</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg text-left hover:bg-zinc-800 hover:text-white">Keluar</button>
            </form>
        </div>
    </aside>
</div>
