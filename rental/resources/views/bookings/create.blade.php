@extends('layouts.customer')

@section('title', 'Booking ' . $motorcycleUnit->motorcycle->brand . ' ' . $motorcycleUnit->motorcycle->model)

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="max-w-6xl mx-auto py-8 px-4">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('motorcycles.show', $motorcycleUnit->motorcycle) }}"
            class="text-sm text-teal-700 hover:underline">
            &larr; Kembali ke detail motor
        </a>

        <h1 class="text-3xl font-bold mt-3">
            Form Booking
        </h1>

        <p class="text-gray-600 mt-1">
            {{ $motorcycleUnit->motorcycle->brand }}
            {{ $motorcycleUnit->motorcycle->model }}
            ({{ $motorcycleUnit->license_plate }})
        </p>
    </div>

    {{-- Identitas Penyewa --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-semibold">
                Identitas Penyewa
            </h2>

            <a href="{{ route('profile.edit') }}"
                class="text-sm text-teal-700 hover:underline">
                Edit Profil
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                <input type="text" value="{{ $user->name }}" readonly
                    class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" value="{{ $user->email }}" readonly
                    class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nomor Telepon</label>
                <input type="text" value="{{ $user->phone_number ?? 'Belum diisi' }}" readonly
                    class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Alamat</label>
                <input type="text" value="{{ $user->address ?? 'Belum diisi' }}" readonly
                    class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600">
            </div>

        </div>

        {{-- Dokumen Identitas --}}
        <div class="mt-6 pt-5 border-t border-gray-200">

            <h3 class="font-semibold mb-3">Dokumen Identitas</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4">
                    <span class="text-sm font-medium">Foto KTP</span>

                    @if ($user->ktp_image)
                        <span class="text-sm text-green-700 font-semibold">
                            Sudah diunggah
                        </span>
                    @else
                        <span class="text-sm text-red-600 font-semibold">
                            Belum diunggah
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4">
                    <span class="text-sm font-medium">Foto SIM</span>

                    @if ($user->sim_image)
                        <span class="text-sm text-green-700 font-semibold">
                            Sudah diunggah
                        </span>
                    @else
                        <span class="text-sm text-red-600 font-semibold">
                            Belum diunggah
                        </span>
                    @endif
                </div>

            </div>

            <div class="mt-4">
                @if ($user->is_verified)
                    <span class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                        Akun Terverifikasi
                    </span>
                @else
                    <span class="inline-flex px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                        Menunggu Verifikasi
                    </span>
                @endif
            </div>

        </div>
    </div>

    {{-- Form Booking --}}
    <form method="POST" action="{{ route('bookings.store') }}"
        class="bg-white border border-gray-200 rounded-xl p-6">

        @csrf

        <input type="hidden" name="motorcycle_unit_id"
            value="{{ $motorcycleUnit->id }}">

        <h2 class="text-xl font-semibold mb-5">
            Jadwal Penyewaan
        </h2>

        @if ($errors->has('error'))
            <div class="bg-red-100 text-red-700 rounded-lg p-3 text-sm mb-4">
                {{ $errors->first('error') }}
            </div>
        @endif

        {{-- Tanggal yang sudah dipesan untuk unit ini --}}
        @if ($bookedRanges->isNotEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm mb-5">
                <p class="font-semibold text-yellow-800">Unit ini sudah dipesan pada tanggal berikut:</p>
                <ul class="mt-2 list-disc list-inside text-gray-700">
                    @foreach ($bookedRanges as $range)
                        <li>
                            {{ $range->start_date->translatedFormat('d M Y') }}
                            sampai
                            {{ $range->end_date->translatedFormat('d M Y') }}
                        </li>
                    @endforeach
                </ul>
                <p class="mt-2 text-gray-600">Pilih tanggal di luar jadwal itu.</p>
            </div>
        @endif

        {{-- Tanggal Mulai --}}
        <div class="mb-5">
            <label for="start_date" class="block font-semibold mb-2">
                Tanggal dan Waktu Mulai
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="date" id="start_date" name="start_date"
                    value="{{ old('start_date') }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">

                <input type="time" id="start_time" name="start_time"
                    value="{{ old('start_time') }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            @error('start_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            @error('start_time')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal Selesai --}}
        <div class="mb-6">
            <label for="end_date" class="block font-semibold mb-2">
                Tanggal dan Waktu Selesai
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="date" id="end_date" name="end_date"
                    value="{{ old('end_date') }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">

                <input type="time" id="end_time" name="end_time"
                    value="{{ old('end_time') }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            @error('end_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            @error('end_time')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Review Booking --}}
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 mb-6">

            <h2 class="text-lg font-semibold mb-3">
                Review Booking
            </h2>

            <div class="space-y-2 text-sm">

                <p>
                    <strong>Motor:</strong>
                    {{ $motorcycleUnit->motorcycle->brand }}
                    {{ $motorcycleUnit->motorcycle->model }}
                </p>

                <p>
                    <strong>Plat Nomor:</strong>
                    {{ $motorcycleUnit->license_plate }}
                </p>

                <p>
                    <strong>Harga per Hari:</strong>
                    Rp {{ number_format($motorcycleUnit->motorcycle->daily_price, 0, ',', '.') }}
                </p>

                <p class="text-gray-500">
                    Durasi dan total harga akan dihitung setelah jadwal divalidasi.
                </p>

            </div>
        </div>

        <!-- Ketentuan Penyewaan -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-6">
            <h2 class="text-lg font-semibold mb-3">
                Ketentuan Penyewaan
            </h2>

            <ol class="list-decimal list-inside text-sm space-y-1">
                <li>Identitas Penyewa
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Penyewa wajib menggunakan identitas asli dan sesuai dengan data akun yang terdaftar. </li>
                        <li>Penyewa wajib mengunggah dokumen identitas berupa KTP dan SIM yang masih berlaku. </li>
                        <li>Booking hanya dapat dilakukan oleh akun yang sudah memenuhi persyaratan verifikasi. </li>
                    </ul>
                </li>
                 
                <li>Pembayaran
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Penyewa wajib menyelesaikan pembayaran sesuai nominal dan metode yang ditentukan.</li>
                        <li>Pembayaran uang muka (DP) maupun pelunasan harus dilakukan sesuai ketentuan.</li>
                        <li>Bukti pembayaran wajib diunggah untuk proses verifikasi.</li>
                        <li>Jika pembayaran tidak diselesaikan dalam batas waktu 2 jam sejak booking dibuat, pemesanan dapat dibatalkan secara otomatis.</li>
                    </ul>
                </li>
                    
                <li>Pengambilan Kendaraan
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Penyewa wajib mengambil motor sesuai jadwal yang telah disepakati.</li>
                        <li>Penyewa wajib memeriksa kondisi motor bersama petugas sebelum menerima kendaraan.</li>
                        <li>Kondisi awal kendaraan akan didokumentasikan melalui proses inspeksi bersama.</li>
                    </ul>
                </li>

                <li>Penggunaan Kendaraan
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Motor hanya boleh digunakan oleh penyewa yang terdaftar.</li>
                        <li>Penyewa wajib menjaga dan menggunakan kendaraan secara bertanggung jawab.</li>
                        <li>Dilarang menggadaikan, menyewakan kembali, atau memindahtangankan kendaraan kepada pihak lain tanpa persetujuan pengelola.</li>
                        <li>Penyewa wajib mematuhi peraturan lalu lintas dan menggunakan perlengkapan keselamatan berkendara.</li>
                    </ul>
                </li>

                <li>Pengembalian Kendaraan
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Motor wajib dikembalikan sesuai tanggal dan waktu yang telah disepakati.</li>
                        <li>Keterlambatan pengembalian dapat dikenakan biaya tambahan sesuai ketentuan denda.</li>
                        <li>Kondisi motor akan diperiksa kembali saat pengambilan.</li>
                        <li>Kerusakan baru yang terjadi selama masa penyewaan dapat menjadi tanggung jawab penyewa setelah dilakukan pemeriksaan.</li>
                    </ul>
                </li>

                <li>Denda dan Kerusakan
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Keterlambatan pengembalian dikenakan biaya sesuai aturan tarif keterlambatan.</li>
                        <li>Kerusakan atau kehilangan kendaraan akibat kelalaian penyewa dapat dikenakan biaya ganti rugi berdasarkan hasil pemeriksaan.</li>
                        <li>Biaya tambahan wajib diselesaikan sebelum transaki penyewaan dinyatakan selesai.</li>
                    </ul>
                </li>

                <li>Pembatalan dan Perubahan Jadwal
                    <ul class="list-disc list-inside pl-5 text-gray-500">
                        <li>Pembatalan maupun perubahan jadwal booking mengikuti kebijakan yang berlaku.</li>
                        <li>Pengembalian uang (refund), jika ada, mengikuti ketentuan pengelola rental.</li>
                    </ul>
                </li>
            </ol>

            <p class="my-4 font-bold">Syarat dan Ketentuan lebih lengkap, silahkan kunjungi halaman berikut:</p>
            <a href="{{ route('terms.index') }}"
                class="rounded-lg px-6 py-2 bg-teal-700 text-white font-semibold hover:bg-teal-800 transition"
            >
                Syarat dan Ketentuan
            </a>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-4">
                <label class="flex items-start gap-3">
                    <input 
                        type="checkbox"
                        name="agree_terms"
                        value="1"
                        required
                        class="mt-1 rounded border-gray-300 text-teal-700 focus:ring-teal-500"
                    >

                    <span class="text-sm text-gray-700">
                        Saya telah membaca, memahami, dan menyetujui seluruh ketentuan penyewaan yang berlaku.
                    </span>
                </label>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end">
            <button type="submit"
                class="w-full sm:w-auto py-3 px-6 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800 transition">
                Booking Sekarang
            </button>
        </div>

    </form>

</div>

@endsection