@extends('layouts.customer')

@section('title', 'Pesanan ' . $booking->booking_code)

@section('content')

@php
    $dpPercent = \App\Models\Setting::dpPercent();
    $dpAmount = ceil($booking->total_price * $dpPercent / 100);
    $bisaBayar = $booking->status === 'pending_payment'
        && $booking->hold_expires_at
        && $booking->hold_expires_at->isFuture();

    $labelJenisBayar = ['dp' => 'DP', 'full_payment' => 'Lunas', 'balance_payment' => 'Pelunasan', 'late_fee' => 'Denda telat', 'damage_fee' => 'Biaya kerusakan'];
    $labelStatusBayar = ['pending' => 'Menunggu diperiksa', 'verified' => 'Diterima', 'rejected' => 'Ditolak'];
@endphp

<div class="max-w-3xl mx-auto py-8 px-4">

    <a href="{{ route('bookings.index') }}" class="text-sm text-teal-300 hover:underline">
        &larr; Semua pesanan saya
    </a>

    {{-- Pesan berhasil / gagal --}}
    @if (session('success'))
        <div class="mt-4 p-4 rounded-xl bg-emerald-400/15 text-emerald-200 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 p-4 rounded-xl bg-red-500/15 text-red-200 font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <div class="mt-4 flex items-start justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold">Detail Pesanan</h1>
            <p class="text-zinc-400 mt-1">Kode pesanan: <span class="font-semibold text-white">{{ $booking->booking_code }}</span></p>
        </div>

        @include('bookings._status-badge', ['booking' => $booking])
    </div>

    {{-- Langkah berikutnya, sesuai status --}}
    <div class="mt-6 p-5 rounded-xl border border-teal-400/30 bg-teal-400/10">
        <p class="font-semibold text-teal-200">Langkah berikutnya</p>

        @if ($booking->status === 'pending_payment' && $bisaBayar)
            <p class="mt-1 text-zinc-300">
                Transfer lalu unggah bukti pembayaran di bagian <span class="font-semibold">Pembayaran</span> di bawah, sebelum
                <span class="font-semibold">{{ $booking->hold_expires_at->translatedFormat('d M Y, H:i T') }}</span>.
            </p>
        @elseif ($booking->status === 'pending_payment')
            <p class="mt-1 text-zinc-300">Batas waktu pembayaran sudah lewat. Silakan buat pesanan baru dari katalog.</p>
        @elseif ($booking->status === 'waiting_verification')
            <p class="mt-1 text-zinc-300">Bukti pembayaran sudah kami terima dan sedang diperiksa admin. Mohon tunggu.</p>
        @elseif ($booking->status === 'approved')
            <p class="mt-1 text-zinc-300">Pesanan disetujui. Motor siap diambil sesuai jadwal sewa.</p>
        @elseif ($booking->status === 'ongoing')
            <p class="mt-1 text-zinc-300">Motor sedang kamu sewa. Kembalikan paling lambat di tanggal selesai.</p>
        @elseif ($booking->status === 'completed')
            <p class="mt-1 text-zinc-300">Sewa sudah selesai. Terima kasih sudah memakai Roda Dua Rental.</p>
        @elseif ($booking->notes === \App\Models\Booking::CATATAN_KEDALUWARSA)
            <p class="mt-1 text-zinc-300">
                Pesanan ini dibatalkan otomatis karena batas waktu pembayaran sudah lewat.
                Kamu bisa membuat pesanan baru dari katalog.
            </p>
        @else
            <p class="mt-1 text-zinc-300">Pesanan ini dibatalkan. Kamu bisa membuat pesanan baru dari katalog.</p>
        @endif
    </div>

    {{-- Motor --}}
    <div class="mt-6 bg-zinc-900 border border-white/10 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Motor</h2>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm text-zinc-400">Motor</dt>
                <dd class="font-semibold">
                    {{ $booking->motorcycleUnit->motorcycle->brand }}
                    {{ $booking->motorcycleUnit->motorcycle->model }}
                </dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-400">Plat nomor</dt>
                <dd class="font-semibold">{{ $booking->motorcycleUnit->license_plate }}</dd>
            </div>
        </dl>
    </div>

    {{-- Jadwal --}}
    <div class="mt-6 bg-zinc-900 border border-white/10 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Jadwal Sewa</h2>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <dt class="text-sm text-zinc-400">Mulai</dt>
                <dd class="font-semibold">{{ $booking->start_date->translatedFormat('d F Y, H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-400">Selesai</dt>
                <dd class="font-semibold">{{ $booking->end_date->translatedFormat('d F Y, H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-400">Durasi</dt>
                <dd class="font-semibold">{{ $booking->duration_label }}</dd>
            </div>
        </dl>
    </div>

    {{-- Biaya --}}
    <div class="mt-6 bg-zinc-900 border border-white/10 rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Rincian Biaya</h2>

        <div class="flex justify-between py-2">
            <span class="text-zinc-400">
                Rp {{ number_format($booking->daily_price, 0, ',', '.') }} x {{ $booking->duration_days }} hari
            </span>
            <span>Rp {{ number_format($booking->daily_price * $booking->duration_days, 0, ',', '.') }}</span>
        </div>

        @if ($booking->extra_fee > 0)
            <div class="flex justify-between py-2">
                <span class="text-zinc-400">Jam tambahan</span>
                <span>Rp {{ number_format($booking->extra_fee, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="flex justify-between py-3 mt-2 border-t border-white/10 text-lg font-bold">
            <span>Total</span>
            <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>

        {{-- Sisa pembayaran dilunasi saat mengambil motor --}}
        @if ($booking->status === 'approved' && $booking->remainingAmount() > 0)
            <div class="mt-3 p-3 rounded-lg bg-yellow-400/10 border border-yellow-400/30 text-sm text-yellow-200">
                Sisa pembayaran <span class="font-semibold">Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}</span>
                dilunasi saat kamu mengambil motor.
            </div>
        @endif

        {{-- Denda keterlambatan, kalau ada --}}
        @if ($booking->late_fee > 0)
            <div class="flex justify-between py-2 mt-2 text-red-300 font-semibold">
                <span>Denda keterlambatan</span>
                <span>Rp {{ number_format($booking->late_fee, 0, ',', '.') }}</span>
            </div>
            <p class="text-sm text-zinc-400">
                Batas kembali {{ $booking->end_date->translatedFormat('d M Y, H:i') }},
                dikembalikan {{ $booking->actual_return_date?->translatedFormat('d M Y, H:i') }}.
            </p>
        @endif

        {{-- Biaya kerusakan, kalau ada --}}
        @if ($booking->damage_fee > 0)
            <div class="flex justify-between py-2 mt-2 text-red-300 font-semibold">
                <span>Biaya kerusakan</span>
                <span>Rp {{ number_format($booking->damage_fee, 0, ',', '.') }}</span>
            </div>
            <p class="text-sm text-zinc-400">
                Biaya kerusakan ditetapkan admin berdasarkan hasil inspeksi motor.
            </p>
        @endif
    </div>

    {{-- Pemberitahuan kalau bukti transfer terakhir ditolak admin --}}
    @php
        $pembayaranTerakhir = $booking->payments->sortByDesc('id')->first();
    @endphp
    @if ($booking->status === 'pending_payment' && $pembayaranTerakhir && $pembayaranTerakhir->status === 'rejected')
        <div class="mt-6 p-4 rounded-xl bg-red-500/10 border border-red-400/30 text-red-200">
            <p class="font-semibold">Pembayaran kamu ditolak</p>
            <p class="mt-1 text-sm">
                Alasan: {{ $pembayaranTerakhir->rejection_reason ?: 'Bukti transfer tidak sesuai.' }}
            </p>
            <p class="mt-1 text-sm">Silakan unggah bukti transfer yang baru di bawah ini.</p>
        </div>
    @endif

    {{-- Pembayaran: form unggah bukti transfer --}}
    @if ($bisaBayar)
        <div class="mt-6 bg-zinc-900 border border-white/10 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4">Pembayaran</h2>

            {{-- Total yang harus dibayar --}}
            <div class="text-center">
                <p class="text-sm text-zinc-400">Total Pembayaran</p>
                <p class="mt-1 text-4xl font-bold text-white">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-zinc-400">
                    Pesanan {{ $booking->booking_code }} · {{ $booking->motorcycleUnit->motorcycle->full_name ?? '' }}
                </p>
            </div>

            {{-- Hitung mundur batas waktu bayar --}}
            <div class="mt-5 p-5 rounded-xl border border-white/10 text-center">
                <p class="text-sm text-zinc-400">Selesaikan pembayaran dalam</p>
                <p id="sisa-waktu" data-batas="{{ $booking->hold_expires_at->toIso8601String() }}"
                    class="mt-1 text-3xl font-bold text-teal-300 tabular-nums">--:--:--</p>
            </div>

            {{-- Rekening tujuan --}}
            <p class="mt-6 font-semibold">Transfer ke Rekening</p>
            {{-- Rekening tujuan: diambil dari data yang diatur admin di menu Rekening --}}
            @php
                $rekeningAktif = \App\Models\BankAccount::where('is_active', true)->orderBy('bank_name')->get();
            @endphp

            @forelse ($rekeningAktif as $rekening)
                <div class="mt-2 p-4 rounded-xl bg-zinc-800/60 border border-white/10 flex items-center gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-lg bg-white text-zinc-950 flex items-center justify-center font-bold text-xs text-center">
                        {{ \Illuminate\Support\Str::limit($rekening->bank_name, 5, '') }}
                    </div>
                    <div>
                        <p class="text-sm text-zinc-400">{{ $rekening->bank_name }}</p>
                        <p class="text-xl font-bold tracking-wide">{{ $rekening->account_number }}</p>
                        <p class="text-sm text-zinc-400">a.n. {{ $rekening->account_holder }}</p>
                    </div>
                </div>
            @empty
                <div class="mt-2 p-4 rounded-xl bg-yellow-400/10 border border-yellow-400/30 text-sm text-yellow-200">
                    Rekening tujuan belum diatur. Hubungi admin untuk nomor rekeningnya.
                </div>
            @endforelse

            <script>
                (function () {
                    var el = document.getElementById('sisa-waktu');
                    if (!el) return;
                    var batas = new Date(el.dataset.batas).getTime();
                    function dua(n) { return String(n).padStart(2, '0'); }
                    function hitung() {
                        var sisa = Math.floor((batas - Date.now()) / 1000);
                        if (sisa <= 0) {
                            el.textContent = 'Waktu habis';
                            el.classList.remove('text-teal-300');
                            el.classList.add('text-red-300');
                            clearInterval(timer);
                            return;
                        }
                        el.textContent = dua(Math.floor(sisa / 3600)) + ':' + dua(Math.floor((sisa % 3600) / 60)) + ':' + dua(sisa % 60);
                    }
                    var timer = setInterval(hitung, 1000);
                    hitung();
                })();
            </script>

            {{-- Bayar online lewat Midtrans: dikonfirmasi otomatis, tanpa menunggu admin --}}
            @php
                $onlineMenunggu = $booking->payments
                    ->where('payment_method', 'midtrans')
                    ->where('status', 'pending')
                    ->sortByDesc('id')
                    ->first();
            @endphp
            <div class="mt-6 p-5 rounded-xl border-2 border-teal-400/60 bg-teal-400/10">
                <p class="font-semibold text-lg">Bayar online</p>
                <p class="text-sm text-zinc-300 mt-1">
                    QRIS, transfer bank (virtual account), atau e-wallet lewat Midtrans.
                    Pesanan dikonfirmasi otomatis setelah pembayaran berhasil.
                </p>

                @if ($onlineMenunggu)
                    <div class="mt-4 p-3 rounded-lg bg-zinc-900 border border-teal-400/30 text-sm">
                        <p>
                            Ada pembayaran online Rp {{ number_format($onlineMenunggu->amount, 0, ',', '.') }} yang belum selesai.
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            @if ($onlineMenunggu->gateway_redirect_url)
                                <a href="{{ $onlineMenunggu->gateway_redirect_url }}"
                                    class="px-4 py-2 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">
                                    Lanjutkan pembayaran
                                </a>
                            @endif
                            <form method="POST" action="{{ route('bookings.payments.check', $booking) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg border border-teal-300 text-teal-300 font-semibold hover:bg-teal-400/15">
                                    Saya sudah bayar, cek status
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.payments.online', $booking) }}" class="mt-4">
                    @csrf
                    <label class="flex items-center justify-between gap-3 p-3 mb-2 rounded-lg bg-zinc-900 border border-white/15 cursor-pointer">
                        <span class="flex items-center gap-3">
                            <input type="radio" name="payment_type" value="dp" checked class="text-teal-300 focus:ring-teal-600">
                            <span class="font-semibold">DP {{ $dpPercent }}%</span>
                        </span>
                        <span class="font-bold">Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
                    </label>
                    <label class="flex items-center justify-between gap-3 p-3 rounded-lg bg-zinc-900 border border-white/15 cursor-pointer">
                        <span class="flex items-center gap-3">
                            <input type="radio" name="payment_type" value="full_payment" class="text-teal-300 focus:ring-teal-600">
                            <span class="font-semibold">Bayar lunas</span>
                        </span>
                        <span class="font-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </label>

                    <button type="submit" class="mt-4 px-5 py-3 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">
                        Bayar sekarang
                    </button>
                </form>
            </div>

            <p class="mt-8 font-semibold text-lg">Atau transfer manual</p>
            <p class="text-sm text-zinc-400">Transfer ke rekening di atas lalu unggah buktinya. Pembayaran ini diperiksa admin dulu.</p>

            <form method="POST" action="{{ route('bookings.payments.store', $booking) }}" enctype="multipart/form-data" class="mt-5">
                @csrf

                <p class="font-semibold mb-2">Bukti pembayaran</p>

                <label class="flex items-center justify-between gap-3 p-4 mb-3 rounded-lg border border-white/15 cursor-pointer">
                    <span class="flex items-center gap-3">
                        <input type="radio" name="payment_type" value="dp" class="text-teal-300 focus:ring-teal-600"
                            {{ old('payment_type', 'dp') === 'dp' ? 'checked' : '' }}>
                        <span>
                            <span class="font-semibold">DP {{ $dpPercent }}%</span>
                            <span class="block text-sm text-zinc-400">Sisanya dilunasi saat mengambil motor.</span>
                        </span>
                    </span>
                    <span class="font-bold">Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
                </label>

                <label class="flex items-center justify-between gap-3 p-4 mb-3 rounded-lg border border-white/15 cursor-pointer">
                    <span class="flex items-center gap-3">
                        <input type="radio" name="payment_type" value="full_payment" class="text-teal-300 focus:ring-teal-600"
                            {{ old('payment_type') === 'full_payment' ? 'checked' : '' }}>
                        <span>
                            <span class="font-semibold">Bayar lunas</span>
                            <span class="block text-sm text-zinc-400">Tidak ada pembayaran lagi saat mengambil motor.</span>
                        </span>
                    </span>
                    <span class="font-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </label>

                @error('payment_type')
                    <p class="text-red-300 text-sm mb-3">{{ $message }}</p>
                @enderror

                <label for="payment_proof" class="block font-semibold mt-5 mb-2">Bukti transfer</label>
                <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.webp" required
                    class="block w-full text-sm border border-white/15 rounded-lg p-2">
                <p class="text-sm text-zinc-400 mt-1">Foto atau screenshot bukti transfer. Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>

                @error('payment_proof')
                    <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="mt-5 px-5 py-3 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">
                    Kirim bukti pembayaran
                </button>
            </form>
        </div>
    @endif

    @php
        $tagihanKerusakan = $booking->payments
            ->where('payment_type', 'damage_fee')
            ->sortByDesc('id')
            ->first();
    @endphp

    @if (
        $booking->status === 'completed' &&
        $booking->damage_fee > 0 &&
        $tagihanKerusakan
    )
        <div class="mt-6 rounded-xl border border-white/10 bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-zinc-100">
                Pembayaran Biaya Kerusakan
            </h3>

            <p class="mt-2 text-sm text-zinc-400">
                Total tagihan:
                <span class="font-bold text-white">
                    Rp {{ number_format($tagihanKerusakan->amount, 0, ',', '.') }}
                </span>
            </p>

            @if ($tagihanKerusakan->status === 'verified')
                <p class="mt-4 text-sm font-medium text-emerald-300">
                    Pembayaran biaya kerusakan sudah diverifikasi admin.
                </p>

            @elseif (
                $tagihanKerusakan->status === 'pending' &&
                $tagihanKerusakan->payment_proof
            )
                <p class="mt-4 text-sm text-yellow-200">
                    Bukti pembayaran sedang diperiksa admin.
                </p>

            @elseif (
                $tagihanKerusakan->status === 'pending' ||
                $tagihanKerusakan->status === 'rejected'
            )
                @if ($tagihanKerusakan->status === 'rejected')
                    <div class="mt-4 rounded-lg bg-red-500/10 p-4 text-sm text-red-300">
                        <p class="font-semibold">Pembayaran ditolak.</p>
                        <p class="mt-1">
                            Alasan: {{ $tagihanKerusakan->rejection_reason }}
                        </p>
                        <p class="mt-1">
                            Silakan unggah ulang bukti pembayaran.
                        </p>
                    </div>
                @endif

                <form
                    action="{{ route('bookings.payments.store', $booking) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-5 space-y-4"
                >
                    @csrf

                    <input type="hidden" name="payment_type" value="damage_fee">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-300">
                            Bukti Transfer
                        </label>

                        <input
                            type="file"
                            name="payment_proof"
                            accept="image/jpeg,image/png,image/webp"
                            required
                            class="block w-full text-sm text-zinc-400"
                        >

                        @error('payment_proof')
                            <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-zinc-200"
                    >
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif
        </div>
    @endif

    {{-- Riwayat pembayaran --}}
    @if ($booking->payments->isNotEmpty())
        <div class="mt-6 bg-zinc-900 border border-white/10 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4">Riwayat Pembayaran</h2>

            @foreach ($booking->payments as $payment)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-t border-white/10 first:border-t-0">
                    <div>
                        <p class="font-semibold">
                            {{ $labelJenisBayar[$payment->payment_type] ?? $payment->payment_type }}
                            · Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-zinc-400">
                            Dikirim {{ $payment->submitted_at->translatedFormat('d M Y, H:i T') }}
                            @if ($payment->payment_proof)
                                · <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="text-teal-300 hover:underline">Lihat bukti</a>
                            @endif
                        </p>
                        @if ($payment->status === 'rejected' && $payment->rejection_reason)
                            <p class="text-sm text-red-300">Alasan ditolak: {{ $payment->rejection_reason }}</p>
                        @endif
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $payment->status === 'verified' ? 'bg-emerald-400/15 text-emerald-200' : ($payment->status === 'rejected' ? 'bg-red-500/15 text-red-200' : 'bg-sky-400/15 text-sky-200') }}">
                        {{ $labelStatusBayar[$payment->status] ?? $payment->status }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('bookings.index') }}"
            class="px-5 py-3 rounded-lg bg-white text-zinc-950 font-semibold hover:bg-zinc-200">
            Lihat semua pesanan
        </a>
        <a href="{{ route('catalog.index') }}"
            class="px-5 py-3 rounded-lg border border-teal-300 text-teal-300 font-semibold hover:bg-teal-400/10">
            Kembali ke katalog
        </a>


        {{-- Batalkan pesanan: hanya selama belum dibayar --}}
        @if ($booking->status === 'pending_payment')
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                onsubmit="return confirm('Yakin mau membatalkan pesanan ini?');">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="px-5 py-3 rounded-lg border border-red-400/60 text-red-300 font-semibold hover:bg-red-500/10">
                    Batalkan pesanan
                </button>
            </form>
        @endif
    </div>

</div>
@endsection
