@extends('layouts.customer')

@section('title', 'Katalog Motor')

@section('content')

    {{-- Banner carousel: berganti otomatis tiap 5 detik --}}
    <div id="hero-carousel" class="relative text-white overflow-hidden h-[32rem]">

        {{-- Slide 1: banner utama --}}
        <div class="hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-700 opacity-100"
            style="background-image: url('{{ asset('storage/rental banner.avif') }}')">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative z-10 h-full max-w-6xl mx-auto px-12 sm:px-16 pb-24 flex flex-col items-center justify-center text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Sewa Motor Berkualitas</h1>
                <p class="text-lg text-gray-200 max-w-3xl mx-auto">
                    Temukan motor impianmu untuk perjalanan yang menyenangkan.
                    Pilih dari berbagai jenis motor yang tersedia dan nikmati
                    pengalaman berkendara yang tak terlupakan.
                </p>
            </div>
        </div>

        {{-- Slide berikutnya: motor dari katalog --}}
        @foreach ($heroMotorcycles as $heroMotor)
            <div class="hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-700 opacity-0 pointer-events-none"
                style="background-image: url('{{ $heroMotor->image_url }}')">
                <div class="absolute inset-0 bg-black/60"></div>
                <div class="relative z-10 h-full max-w-6xl mx-auto px-12 sm:px-16 pb-24 flex flex-col items-center justify-center text-center">
                    <p class="text-sm uppercase tracking-widest text-teal-200 mb-2">{{ ucfirst($heroMotor->category) }}</p>
                    <h2 class="text-4xl md:text-5xl font-bold mb-3">{{ $heroMotor->full_name }}</h2>
                    <p class="text-lg text-gray-200 mb-6">
                        Mulai Rp {{ number_format($heroMotor->daily_price, 0, ',', '.') }} per hari
                    </p>
                    <a href="{{ route('motorcycles.show', $heroMotor) }}"
                        class="px-6 py-3 rounded-lg bg-teal-700 font-semibold hover:bg-teal-800">
                        Lihat motor
                    </a>
                </div>
            </div>
        @endforeach

        {{-- Tombol kiri dan kanan --}}
        <button type="button" id="hero-prev" aria-label="Slide sebelumnya"
            class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-2xl leading-none">&lsaquo;</button>
        <button type="button" id="hero-next" aria-label="Slide berikutnya"
            class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-2xl leading-none">&rsaquo;</button>

        {{-- Titik penanda slide --}}
        <div id="hero-dots" class="absolute bottom-24 left-0 right-0 z-20 flex justify-center gap-2"></div>

        {{-- Ketentuan --}}
        <div class="absolute bottom-0 left-0 right-0 z-20 bg-black/60 py-4 text-center">
            <a href="{{ route('terms.index') }}" class="bg-teal-800 p-2 rounded-lg">
                Syarat dan Ketentuan
            </a>
            <p class="text-sm text-gray-200 max-w-3xl mx-auto mt-2">
                *Syarat dan ketentuan berlaku. Pastikan untuk membaca dan memahami
                ketentuan sebelum melakukan penyewaan motor.
            </p>
        </div>
    </div>

    <script>
        (function () {
            var slides = document.querySelectorAll('#hero-carousel .hero-slide');
            var dotsBox = document.getElementById('hero-dots');
            var sekarang = 0;
            var timer = null;

            // Kalau cuma ada 1 slide, tombol dan titik tidak perlu
            if (slides.length < 2) {
                document.getElementById('hero-prev').classList.add('hidden');
                document.getElementById('hero-next').classList.add('hidden');
                return;
            }

            slides.forEach(function (slide, nomor) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Slide ' + (nomor + 1));
                dot.className = 'w-3 h-3 rounded-full bg-white/40';
                dot.addEventListener('click', function () { tampilkan(nomor); mulai(); });
                dotsBox.appendChild(dot);
            });

            function tampilkan(nomor) {
                sekarang = (nomor + slides.length) % slides.length;
                slides.forEach(function (slide, i) {
                    var aktif = i === sekarang;
                    slide.classList.toggle('opacity-100', aktif);
                    slide.classList.toggle('opacity-0', !aktif);
                    slide.classList.toggle('pointer-events-none', !aktif);
                });
                dotsBox.querySelectorAll('button').forEach(function (dot, i) {
                    dot.classList.toggle('bg-white', i === sekarang);
                    dot.classList.toggle('bg-white/40', i !== sekarang);
                });
            }

            function mulai() {
                clearInterval(timer);
                timer = setInterval(function () { tampilkan(sekarang + 1); }, 5000);
            }

            document.getElementById('hero-prev').addEventListener('click', function () { tampilkan(sekarang - 1); mulai(); });
            document.getElementById('hero-next').addEventListener('click', function () { tampilkan(sekarang + 1); mulai(); });

            tampilkan(0);
            mulai();
        })();
    </script>

    {{-- Isi halaman: filter di kiri, daftar motor di kanan --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row gap-8">

        {{-- Kolom filter --}}
        <aside class="lg:w-64 lg:shrink-0">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col gap-5">

                {{-- Cari nama --}}
                <div class="flex flex-col gap-2">
                    <label for="q" class="font-semibold">Cari motor</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Contoh: Vario"
                        class="rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500">
                </div>

                {{-- Jenis motor --}}
                <fieldset class="flex flex-col gap-2">
                    <legend class="font-semibold mb-2">Jenis motor</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['' => 'Semua', 'matic' => 'Matic', 'manual' => 'Manual', 'sport' => 'Sport'] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="{{ $value }}" class="sr-only peer" @checked(request('category', '') === $value)>
                                <span class="inline-block px-4 py-2 rounded-lg border border-gray-400 text-sm font-medium text-gray-700 peer-checked:bg-teal-700 peer-checked:border-teal-700 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-teal-500 peer-focus-visible:ring-offset-2">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- Rentang harga --}}
                <div class="flex flex-col gap-3">
                    <h3 class="font-semibold">Harga per hari</h3>

                    <div>
                        <label for="min_price" class="block text-sm text-gray-600 mb-1">
                            Harga minimum
                        </label>
                        <input
                            type="number"
                            id="min_price"
                            name="min_price"
                            min="0"
                            value="{{ request('min_price') }}"
                            placeholder="Contoh: 50000"
                            class="w-full rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>

                    <div>
                        <label for="max_price" class="block text-sm text-gray-600 mb-1">
                            Harga maksimum
                        </label>
                        <input
                            type="number"
                            id="max_price"
                            name="max_price"
                            min="0"
                            value="{{ request('max_price') }}"
                            placeholder="Contoh: 150000"
                            class="w-full rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>
                </div>

                {{-- Periode sewa --}}
                <div class="flex flex-col gap-3">
                    <h3 class="font-semibold">Periode sewa</h3>

                    <div>
                        <label for="start_date" class="block text-sm text-gray-600 mb-1">
                            Tanggal mulai
                        </label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            min="{{ now()->toDateString() }}"
                            class="w-full rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm text-gray-600 mb-1">
                            Tanggal selesai
                        </label>
                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            min="{{ request('start_date', now()->toDateString()) }}"
                            class="w-full rounded-lg border-gray-400 focus:border-teal-500 focus:ring-teal-500"
                        >
                    </div>
                </div>

                {{-- Hanya yang tersedia --}}
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="available" value="1" @checked(request()->boolean('available'))
                        class="h-5 w-5 rounded border-gray-400 text-teal-700 focus:ring-teal-500">
                    <span>Hanya yang tersedia</span>
                </label>

                <button type="submit" class="py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Tampilkan</button>
                    @if (request()->hasAny([
                        'q',
                        'category',
                        'available',
                        'min_price',
                        'max_price',
                        'start_date',
                        'end_date'
                    ]))
                    <a href="{{ route('catalog.index') }}" class="text-center text-sm font-semibold text-teal-700 hover:underline">Hapus filter</a>
                @endif
            </form>
        </aside>

        {{-- Daftar motor --}}
        <section class="flex-1 min-w-0">
            <div class="flex items-baseline justify-between mb-6">
                <h1 class="text-2xl font-bold">Pilih motor kamu</h1>
                <p class="text-sm text-gray-600">{{ $motorcycles->count() }} jenis motor</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse ($motorcycles as $motorcycle)
                    <x-customer.motorcycle-card :motorcycle="$motorcycle" />
                @empty
                    <p class="text-gray-600">Tidak ada motor yang cocok. Coba ubah atau hapus filternya.</p>
                @endforelse
            </div>
        </section>
    </main>

@endsection