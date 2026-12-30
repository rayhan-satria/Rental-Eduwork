@extends('layouts.customer')

@section('title', 'Katalog Motor')

@section('content')

    @include('partials.data-libur', ['holidays' => $holidays])

    {{-- Banner lebar: tulisan di kiri, motor bergantian di kanan --}}
    <section class="relative overflow-hidden bg-zinc-950 bg-cover bg-bottom" style="background-image: url('{{ asset('images/banner-malam.webp') }}')">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-28 lg:py-0 lg:h-[42rem] lg:flex lg:items-center">
            <div class="relative z-10 max-w-xl lg:pb-24">
                <h1 class="text-4xl sm:text-5xl xl:text-6xl font-semibold leading-tight text-balance">
                    Keliling Bali lebih bebas naik motor
                </h1>
                <p class="mt-5 text-lg text-zinc-300 max-w-md">
                    Pilih motornya, tentukan tanggalnya, lalu bayar DP atau lunas.
                    Semua bisa dari HP kamu.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#daftar-motor" class="px-6 py-3 rounded-lg bg-white text-zinc-950 font-semibold transition hover:bg-zinc-200">Lihat motor</a>
                    <a href="#cara-sewa" class="px-6 py-3 rounded-lg border border-white/40 font-semibold transition hover:bg-white/10">Cara sewa</a>
                </div>
            </div>

            @if ($heroMotorcycles->isNotEmpty())
                <div class="relative mt-10 h-72 sm:h-96 lg:mt-0 lg:absolute lg:right-8 lg:bottom-32 lg:h-[30rem] lg:w-[37rem]"
                    x-data="{ aktif: 0, jumlah: {{ $heroMotorcycles->count() }}, timer: null,
                        mulai() { clearInterval(this.timer); if (this.jumlah > 1 && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.timer = setInterval(() => this.aktif = (this.aktif + 1) % this.jumlah, 5000) } }"
                    x-init="mulai()">

                    @foreach ($heroMotorcycles as $heroMotor)
                        <a href="{{ route('motorcycles.show', $heroMotor) }}"
                            class="absolute inset-0 flex flex-col justify-end transition ease-out {{ $loop->first ? 'duration-700 delay-200' : 'duration-200 opacity-0 translate-x-16 pointer-events-none' }}"
                            :class="{ 'duration-700 delay-200': aktif === {{ $loop->index }}, 'duration-200 opacity-0 translate-x-16 pointer-events-none': aktif !== {{ $loop->index }} }"
                            :tabindex="aktif === {{ $loop->index }} ? 0 : -1">
                            <img src="{{ $heroMotor->image_url }}" alt="{{ $heroMotor->full_name }}" class="min-h-0 w-full object-contain object-bottom">
                            <span class="mt-2 flex flex-wrap items-baseline justify-center gap-x-3">
                                <span class="font-semibold">{{ $heroMotor->full_name }}</span>
                                <span class="text-zinc-300">Rp {{ number_format($heroMotor->daily_price, 0, ',', '.') }} / hari</span>
                            </span>
                        </a>
                    @endforeach

                    {{-- Titik untuk pindah motor --}}
                    @if ($heroMotorcycles->count() > 1)
                        <div class="absolute -bottom-9 inset-x-0 flex justify-center">
                            @foreach ($heroMotorcycles as $heroMotor)
                                <button type="button" class="p-2" aria-label="Tampilkan {{ $heroMotor->full_name }}"
                                    @click="aktif = {{ $loop->index }}; mulai()">
                                    <span class="block h-2.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-8 bg-white' : 'w-2.5 bg-white/40' }}"
                                        :class="{ 'w-8 bg-white': aktif === {{ $loop->index }}, 'w-2.5 bg-white/40': aktif !== {{ $loop->index }} }"></span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Pencarian cepat, menumpuk di tepi bawah banner --}}
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 -mt-16">
        <form method="GET" action="{{ route('catalog.index') }}#daftar-motor"
            class="bg-zinc-900 border border-white/10 rounded-2xl shadow-2xl p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label for="cepat_mulai" class="block text-sm font-semibold mb-1.5">Mulai sewa</label>
                <input type="date" data-kalender id="cepat_mulai" name="start_date" required data-mulai="cepat_selesai"
                    value="{{ request('start_date') }}" min="{{ now()->toDateString() }}"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div>
                <label for="cepat_selesai" class="block text-sm font-semibold mb-1.5">Selesai sewa</label>
                <input type="date" data-kalender id="cepat_selesai" name="end_date" required
                    value="{{ request('end_date') }}" min="{{ request('start_date', now()->toDateString()) }}"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div>
                <label for="cepat_jenis" class="block text-sm font-semibold mb-1.5">Jenis motor</label>
                <select id="cepat_jenis" name="category" class="w-full rounded-xl border-gray-300 focus:border-teal-600 focus:ring-teal-600">
                    @foreach (['' => 'Semua jenis', 'matic' => 'Matic', 'manual' => 'Manual', 'sport' => 'Sport'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('category', '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="py-2.5 px-6 rounded-lg bg-white text-zinc-950 font-semibold transition hover:bg-zinc-200">Cari motor</button>
        </form>
    </div>

    {{-- Isi halaman: judul, filter yang bisa dibuka, lalu daftar motor --}}
    <div id="daftar-motor" class="scroll-mt-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16"
        x-data="{ buka: {{ $errors->any() ? 'true' : 'false' }} }">

        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-semibold">Pilih motor kamu</h2>
                <p class="mt-1 text-zinc-400">{{ $motorcycles->count() }} jenis motor</p>
            </div>
            <div class="flex items-center gap-4">
                @if (request()->hasAny(['q', 'category', 'available', 'min_price', 'max_price', 'start_date', 'end_date']))
                    <a href="{{ route('catalog.index') }}#daftar-motor" class="text-sm font-semibold text-teal-300 hover:underline">Hapus filter</a>
                @endif
                <button type="button" @click="buka = ! buka" :aria-expanded="buka" aria-controls="filter-motor"
                    class="px-5 py-2.5 rounded-lg border border-white/25 text-sm font-semibold transition hover:bg-white/10">
                    <span x-text="buka ? 'Tutup filter' : 'Filter'">Filter</span>
                </button>
            </div>
        </div>

        {{-- Filter --}}
        <div id="filter-motor">
            <form method="GET" action="{{ route('catalog.index') }}#daftar-motor" class="hidden mb-8 bg-zinc-900 border border-white/10 rounded-2xl p-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-start"
                :class="{ 'hidden': ! buka, 'grid': buka }">

                {{-- Cari nama --}}
                <div class="flex flex-col gap-2">
                    <label for="q" class="font-semibold">Cari motor</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Contoh: Vario"
                        class="rounded-xl border-white/15 focus:border-teal-500 focus:ring-teal-500">
                </div>

                {{-- Jenis motor --}}
                <fieldset class="flex flex-col gap-2">
                    <legend class="font-semibold mb-2">Jenis motor</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['' => 'Semua', 'matic' => 'Matic', 'manual' => 'Manual', 'sport' => 'Sport'] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="{{ $value }}" class="sr-only peer" @checked(request('category', '') === $value)>
                                <span class="inline-block px-4 py-2 rounded-full border border-white/15 text-sm font-medium text-zinc-300 peer-checked:bg-white peer-checked:border-white peer-checked:text-zinc-950 peer-focus-visible:ring-2 peer-focus-visible:ring-teal-500 peer-focus-visible:ring-offset-2">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- Rentang harga --}}
                <div class="flex flex-col gap-3">
                    <h3 class="font-semibold">Harga per hari</h3>

                    <div>
                        <label for="min_price" class="block text-sm text-zinc-400 mb-1">
                            Harga minimum
                        </label>
                        <input
                            type="number"
                            id="min_price"
                            name="min_price"
                            min="0"
                            value="{{ request('min_price') }}"
                            placeholder="Contoh: 50000"
                            class="w-full rounded-xl border-white/15 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>

                    <div>
                        <label for="max_price" class="block text-sm text-zinc-400 mb-1">
                            Harga maksimum
                        </label>
                        <input
                            type="number"
                            id="max_price"
                            name="max_price"
                            min="0"
                            value="{{ request('max_price') }}"
                            placeholder="Contoh: 150000"
                            class="w-full rounded-xl border-white/15 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>
                </div>

                {{-- Periode sewa --}}
                <div class="flex flex-col gap-3">
                    <h3 class="font-semibold">Periode sewa</h3>

                    <div>
                        <label for="start_date" class="block text-sm text-zinc-400 mb-1">
                            Tanggal mulai
                        </label>
                        <input
                            type="date" data-kalender
                            id="start_date" data-mulai="end_date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            min="{{ now()->toDateString() }}"
                            class="w-full rounded-xl border-white/15 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm text-zinc-400 mb-1">
                            Tanggal selesai
                        </label>
                        <input
                            type="date" data-kalender
                            id="end_date"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            min="{{ request('start_date', now()->toDateString()) }}"
                            class="w-full rounded-xl border-white/15 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>
                </div>

                {{-- Hanya yang tersedia --}}
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="available" value="1" @checked(request()->boolean('available'))
                        class="h-5 w-5 rounded border-white/20 text-teal-300 focus:ring-teal-500">
                    <span>Hanya yang tersedia</span>
                </label>

                <button type="submit" class="lg:col-start-4 py-3 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">Tampilkan</button>
            </form>
        </div>

        {{-- Daftar motor --}}
        <section>
            {{-- Pesan dari halaman lain, misalnya unit yang dipilih sedang tidak tersedia --}}
            @if (session('error'))
                <div role="alert" class="mb-6 rounded-2xl bg-red-500/10 border border-red-400/30 p-4 text-sm font-semibold text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Tanggal yang dicari kena hari libur --}}
            @if ($libur)
                <div role="alert" class="mb-6 rounded-2xl bg-yellow-400/10 border border-yellow-400/30 p-4 text-sm text-yellow-200">
                    <span class="font-semibold">Rental libur {{ $libur->date_label }} ({{ $libur->name }}).</span>
                    Motor tidak bisa diambil atau dikembalikan di hari itu, jadi pilih tanggal lain.
                </div>
            @endif

            {{-- Pesan kalau isian filter salah --}}
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-2xl bg-red-500/10 border border-red-400/30 p-4 text-sm text-red-200">
                    <p class="font-semibold">Filter belum bisa dipakai:</p>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($motorcycles->isEmpty())
                <div class="rounded-3xl bg-zinc-900 border border-white/10 p-12 text-center">
                    <p class="text-xl font-bold">Tidak ada motor yang cocok</p>
                    <p class="mt-2 text-zinc-400">Coba ganti tanggal, longgarkan harganya, atau hapus filter.</p>
                    <a href="{{ route('catalog.index') }}#daftar-motor" class="inline-block mt-6 px-6 py-3 rounded-full bg-white text-zinc-950 font-semibold transition hover:bg-zinc-200">Hapus filter</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach ($motorcycles as $motorcycle)
                        <x-customer.motorcycle-card :motorcycle="$motorcycle" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Cara sewa --}}
    <section id="cara-sewa" class="scroll-mt-16 border-t border-white/10 bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <h2 class="text-3xl font-semibold text-center">Cara sewa</h2>
            <p class="mt-2 text-zinc-400 text-center">Siapkan foto KTP dan SIM, akun kamu akan diperiksa admin dulu.</p>

            <ol class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach ([
                    ['Daftar akun', 'Isi profil, lalu unggah foto KTP dan SIM.', 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0'],
                    ['Pilih motor dan jadwal', 'Sewa minimal 24 jam. Total harganya langsung kelihatan.', 'M6.75 3v2.25M17.25 3v2.25M3 9h18M5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25A2.25 2.25 0 0 1 18.75 21H5.25A2.25 2.25 0 0 1 3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25Z'],
                    ['Bayar DP atau lunas', 'Pesanan disimpan 2 jam sambil menunggu pembayaran.', 'M2.25 9h19.5M5.25 15h4.5M4.5 5.25h15A2.25 2.25 0 0 1 21.75 7.5v9a2.25 2.25 0 0 1-2.25 2.25h-15A2.25 2.25 0 0 1 2.25 16.5v-9A2.25 2.25 0 0 1 4.5 5.25Z'],
                    ['Ambil motor', 'Datang sesuai jadwal, serah terima, lalu berangkat.', 'M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.03 5.91c-.56-.1-1.16.03-1.56.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.82c0-.6.24-1.17.66-1.59l6.5-6.5c.4-.4.53-1 .43-1.56A6 6 0 1 1 21.75 8.25Z'],
                ] as [$judul, $isi, $ikon])
                    <li class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-10 w-10 text-teal-300" aria-hidden="true"><path d="{{ $ikon }}" /></svg>
                        <h3 class="mt-5 font-semibold">{{ $loop->iteration }}. {{ $judul }}</h3>
                        <p class="mt-2 text-sm text-zinc-400 max-w-60 mx-auto">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Tanggal selesai tidak boleh sebelum tanggal mulai --}}
    <script>
        document.querySelectorAll('[data-mulai]').forEach(function (mulai) {
            var selesai = document.getElementById(mulai.dataset.mulai);
            mulai.addEventListener('change', function () {
                selesai.min = mulai.value;
                if (selesai.value && selesai.value < mulai.value) selesai.value = mulai.value;
            });
        });
    </script>

@endsection
