<x-app-layout>
    <x-slot name="title">Pesanan {{ $booking->booking_code }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan {{ $booking->booking_code }}</h2>
            @include('bookings._status-badge', ['booking' => $booking])
        </div>
    </x-slot>

    @php
        $labelJenisBayar = ['dp' => 'DP 30%', 'full_payment' => 'Lunas'];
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
                            {{ $booking->start_date->translatedFormat('d M Y') }} - {{ $booking->end_date->translatedFormat('d M Y') }}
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
                                    Dikirim {{ $payment->submitted_at->translatedFormat('d M Y, H:i') }}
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

            <a href="{{ route('admin.bookings.index') }}" class="inline-block text-teal-700 font-semibold hover:underline">
                &larr; Kembali ke daftar pesanan
            </a>
        </div>
    </div>
</x-app-layout>
