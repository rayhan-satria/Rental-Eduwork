<x-app-layout>
    <x-slot name="title">Pesanan {{ $booking->booking_code }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan {{ $booking->booking_code }}</h2>
            @include('bookings._status-badge', ['booking' => $booking])
        </div>
    </x-slot>

    @php
        $labelJenisBayar = ['dp' => 'DP', 'full_payment' => 'Lunas', 'balance_payment' => 'Pelunasan saat ambil motor', 'late_fee' => 'Denda keterlambatan', 'damage_fee' => 'Biaya kerusakan'];
        $labelCaraBayar = ['cash' => 'Tunai', 'bank_transfer' => 'Transfer bank', 'midtrans' => 'Online (Midtrans)'];
        $labelStatusBayar = ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Data Pesanan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Customer</dt>
                        <dd class="font-medium">{{ $booking->user->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium">{{ $booking->user->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">No. HP</dt>
                        <dd class="font-medium">{{ $booking->user->phone_number ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Motor</dt>
                        <dd class="font-medium">
                            {{ $booking->motorcycleUnit->motorcycle->full_name ?? '-' }}
                            ({{ $booking->motorcycleUnit->license_plate ?? '-' }})
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal sewa</dt>
                        <dd class="font-medium">
                            {{ $booking->start_date->translatedFormat('d M Y, H:i') }} - {{ $booking->end_date->translatedFormat('d M Y, H:i') }}
                            ({{ $booking->duration_days }} hari)
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total</dt>
                        <dd class="font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Pembayaran</h3>

                @forelse ($booking->payments as $payment)
                    <div class="py-4 border-t border-gray-200 first:border-t-0 first:pt-0">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold">
                                    {{ $labelJenisBayar[$payment->payment_type] ?? $payment->payment_type }}
                                    · Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    {{ $payment->payment_proof ? 'Dikirim' : 'Dicatat' }} {{ $payment->submitted_at->translatedFormat('d M Y, H:i') }}
                                    @if (! $payment->payment_proof)
                                        · {{ $labelCaraBayar[$payment->payment_method] ?? $payment->payment_method }}
                                    @endif
                                    @if ($payment->verified_at)
                                        <br>{{ $payment->status === 'rejected' ? 'Ditolak' : 'Diterima' }} oleh
                                        {{ $payment->verifier->name ?? ($payment->payment_method === 'midtrans' ? 'sistem (Midtrans)' : 'admin') }}
                                        pada {{ $payment->verified_at->translatedFormat('d M Y, H:i') }}
                                    @endif
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $payment->status === 'verified' ? 'bg-green-100 text-green-800' : ($payment->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                                {{ $labelStatusBayar[$payment->status] ?? $payment->status }}
                            </span>
                        </div>

                        @if ($payment->status === 'rejected' && $payment->rejection_reason)
                            <p class="mt-2 text-sm text-red-700">Alasan ditolak: {{ $payment->rejection_reason }}</p>
                        @endif

                        @if ($payment->payment_proof)
                            <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="block mt-3">
                                <img src="{{ asset('storage/' . $payment->payment_proof) }}" alt="Bukti transfer"
                                    class="max-h-80 rounded-md border border-gray-200">
                            </a>
                            <p class="text-xs text-gray-500 mt-1">Klik gambar untuk melihat ukuran penuh.</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Customer belum mengunggah bukti transfer.</p>
                @endforelse

                @if ($booking->status === 'waiting_verification')
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}"
                            onsubmit="return confirm('Setujui pembayaran ini?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
                                Setujui
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="mt-6"
                            onsubmit="return confirm('Tolak pembayaran ini? Customer harus mengunggah bukti baru.');">
                            @csrf
                            @method('PATCH')
                            <label for="reason_choice" class="block text-sm font-semibold text-gray-700">
                                Atau tolak, pilih alasannya (akan dibaca customer)
                            </label>
                            <select id="reason_choice" name="reason_choice" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                                onchange="document.getElementById('kotak-alasan-lain').classList.toggle('hidden', this.value !== 'Lainnya')">
                                <option value="">Pilih alasan penolakan</option>
                                @foreach (\App\Models\Payment::REJECTION_REASONS as $alasan)
                                    <option value="{{ $alasan }}" @selected(old('reason_choice') === $alasan)>{{ $alasan }}</option>
                                @endforeach
                            </select>
                            @error('reason_choice')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror

                            <div id="kotak-alasan-lain" class="mt-3 {{ old('reason_choice') === 'Lainnya' ? '' : 'hidden' }}">
                                <label for="reason_other" class="block text-sm text-gray-700">Tulis alasannya</label>
                                <input type="text" id="reason_other" name="reason_other" maxlength="255"
                                    value="{{ old('reason_other') }}"
                                    placeholder="Contoh: Nama pengirim berbeda dengan nama pemesan."
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                @error('reason_other')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="mt-3 px-5 py-2 rounded-md border border-red-600 text-red-600 font-semibold hover:bg-red-50">
                                Tolak
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Serah terima: pelunasan dilakukan saat motor diambil --}}
            @if ($booking->status === 'approved')
                @php $sisa = $booking->remainingAmount(); @endphp
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Serah Terima Motor</h3>

                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Total sewa</dt>
                            <dd class="font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Sudah dibayar</dt>
                            <dd class="font-medium">Rp {{ number_format($booking->paidAmount(), 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Sisa yang harus dilunasi</dt>
                            <dd class="font-bold text-lg {{ $sisa > 0 ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($sisa, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('admin.bookings.pickup', $booking) }}" class="mt-5"
                        onsubmit="return confirm('Motor sudah diserahkan ke customer?');">
                        @csrf
                        @method('PATCH')

                        @if ($sisa > 0)
                            <label for="payment_method" class="block text-sm font-semibold text-gray-700">Customer melunasi sisa pembayaran dengan</label>
                            <select id="payment_method" name="payment_method" required class="mt-1 block w-56 rounded-md border-gray-300 text-sm">
                                <option value="cash">Tunai</option>
                                <option value="bank_transfer">Transfer bank</option>
                            </select>
                            @error('payment_method') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            <p class="text-sm text-gray-500 mt-2">Pastikan sisa pembayaran sudah diterima sebelum motor diserahkan.</p>
                        @else
                            <p class="text-sm text-green-700">Pembayaran sudah lunas.</p>
                        @endif

                        <button type="submit" class="mt-4 px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
                            Motor diambil
                        </button>
                    </form>
                </div>
            @endif

            {{-- Pengembalian: denda telat dihitung otomatis --}}
            @if ($booking->status === 'ongoing')
                @php $perkiraanDenda = $booking->calculateLateFee(); @endphp
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Pengembalian Motor</h3>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Batas waktu kembali</dt>
                            <dd class="font-medium">{{ $booking->end_date->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Denda kalau dikembalikan sekarang</dt>
                            <dd class="font-bold text-lg {{ $perkiraanDenda > 0 ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($perkiraanDenda, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('admin.bookings.return', $booking) }}" class="mt-5"
                        onsubmit="return confirm('Motor sudah dikembalikan? Denda akan dihitung dari waktu yang diisi.');">
                        @csrf
                        @method('PATCH')

                        <p class="text-sm text-gray-700">
                            Waktu kembali dicatat otomatis oleh sistem saat tombol di bawah diklik, dan tidak bisa diubah.
                            Klik tombol ini tepat saat motor diterima.
                        </p>
                        <p class="text-sm text-gray-500 mt-2">Denda dibayar customer saat pengembalian.</p>

                        <button type="submit" class="mt-4 px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
                            Motor dikembalikan
                        </button>
                    </form>
                </div>
            @endif

            {{-- Ringkasan setelah selesai --}}
            @if ($booking->status === 'completed')
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Pengembalian Motor</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Batas waktu kembali</dt>
                            <dd class="font-medium">{{ $booking->end_date->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Dikembalikan pada</dt>
                            <dd class="font-medium">{{ $booking->actual_return_date?->translatedFormat('d M Y, H:i') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Denda keterlambatan</dt>
                            <dd class="font-medium">Rp {{ number_format($booking->late_fee, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>
            @endif

            <a href="{{ route('admin.bookings.index') }}" class="inline-block text-teal-700 font-semibold hover:underline">
                &larr; Kembali ke daftar pesanan
            </a>
        </div>
    </div>
</x-app-layout>
