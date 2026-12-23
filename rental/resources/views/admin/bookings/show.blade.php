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
                            ({{ $booking->duration_label }})
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total</dt>
                        <dd class="font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Riwayat Pembayaran</h3>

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
                                        · {{ $payment->payment_method
                                            ? ($labelCaraBayar[$payment->payment_method] ?? $payment->payment_method)
                                            : 'Belum dibayar' }}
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
                        @if (
                            $booking->status === 'completed' &&
                            $payment->payment_type === 'damage_fee' &&
                            $payment->status === 'pending' &&
                            $payment->payment_proof
                        )
                            <div class="mt-4 border-t border-gray-200 pt-4 space-y-4">

                                <p class="text-sm font-semibold text-gray-700">
                                    Verifikasi Pembayaran Kerusakan
                                </p>

                                <form
                                    method="POST"
                                    action="{{ route('admin.bookings.damage-payment.verify', $booking) }}"
                                    onsubmit="return confirm('Verifikasi pembayaran biaya kerusakan ini?');"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
                                        Verifikasi Pembayaran
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.bookings.damage-payment.reject', $booking) }}"
                                    onsubmit="return confirm('Tolak pembayaran biaya kerusakan ini?');"
                                    class="space-y-3"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <label class="block text-sm font-semibold text-gray-700">
                                        Alasan penolakan
                                    </label>

                                    <select
                                        id="damage_reason_choice"
                                        name="reason_choice"
                                        required
                                        class="block w-full rounded-md border-gray-300 text-sm"
                                        onchange="document.getElementById('damage_reason_other_box').classList.toggle('hidden', this.value !== 'Lainnya')"
                                    >
                                        <option value="">Pilih alasan penolakan</option>

                                        @foreach (\App\Models\Payment::REJECTION_REASONS as $alasan)
                                            <option value="{{ $alasan }}" @selected(old('reason_choice') === $alasan)>
                                                {{ $alasan }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div
                                        id="damage_reason_other_box"
                                        class="{{ old('reason_choice') === 'Lainnya' ? '' : 'hidden' }}"
                                    >
                                        <input
                                            type="text"
                                            name="reason_other"
                                            maxlength="255"
                                            value="{{ old('reason_other') }}"
                                            placeholder="Tulis alasan jika memilih Lainnya"
                                            class="block w-full rounded-md border-gray-300 text-sm"
                                        >
                                    </div>

                                    <button type="submit"
                                        class="px-5 py-2 rounded-md border border-red-600 text-red-600 font-semibold hover:bg-red-50">
                                        Tolak Pembayaran
                                    </button>
                                </form>
                            </div>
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

            {{-- Riwayat Inspeksi Motor --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Riwayat Inspeksi Motor</h3>

                @forelse ($booking->bookingInspections->sortBy('inspection_date') as $inspection)
                    <div class="py-5 border-t border-gray-200 first:border-t-0 first:pt-0">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <h4 class="font-semibold text-gray-800">
                                {{ $inspection->inspection_type === 'before'
                                    ? 'Inspeksi Sebelum Disewa'
                                    : 'Inspeksi Setelah Dikembalikan' }}
                            </h4>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $inspection->unit_condition === 'good'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-red-100 text-red-800' }}">
                                {{ \App\Models\MotorcycleUnit::CONDITIONS[$inspection->unit_condition] ?? $inspection->unit_condition }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Diperiksa oleh</dt>
                                <dd class="font-medium">{{ $inspection->inspector->name ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-gray-500">Waktu inspeksi</dt>
                                <dd class="font-medium">
                                    {{ $inspection->inspection_date?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-gray-500">Odometer</dt>
                                <dd class="font-medium">{{ number_format($inspection->odometer, 0, ',', '.') }} KM</dd>
                            </div>

                            <div>
                                <dt class="text-gray-500">Level bensin</dt>
                                <dd class="font-medium">
                                    {{ ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi'][$inspection->fuel_level] ?? '-' }}
                                </dd>
                            </div>

                            <div class="sm:col-span-2">
                                <dt class="text-gray-500">Catatan kondisi</dt>
                                <dd class="font-medium whitespace-pre-line">{{ $inspection->condition_notes }}</dd>
                            </div>
                        </dl>

                        @if ($inspection->photo_path)
                            <div class="mt-4">
                                <p class="text-sm text-gray-500 mb-2">Foto kondisi motor</p>

                                <a href="{{ asset('storage/' . $inspection->photo_path) }}" target="_blank">
                                    <img
                                        src="{{ asset('storage/' . $inspection->photo_path) }}"
                                        alt="Foto inspeksi motor"
                                        class="max-h-80 rounded-md border border-gray-200">
                                </a>

                                <p class="text-xs text-gray-500 mt-1">
                                    Klik gambar untuk melihat ukuran penuh.
                                </p>
                            </div>
                        @endif

                        {{-- Laporan kerusakan --}}
                        @if ($inspection->damageReports->isNotEmpty())
                            <div class="mt-5 border border-red-200 bg-red-50 rounded-md p-4">
                                <h5 class="font-semibold text-red-800 mb-3">
                                    Laporan Kerusakan
                                </h5>

                                @foreach ($inspection->damageReports as $damage)
                                    <div class="text-sm space-y-2">
                                        <div>
                                            <p class="text-gray-500">Deskripsi kerusakan</p>
                                            <p class="font-medium">{{ $damage->description }}</p>
                                        </div>

                                        <div>
                                            <p class="text-gray-500">Estimasi biaya perbaikan</p>
                                            <p class="font-medium">
                                                Rp {{ number_format($damage->estimated_cost, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-gray-500">Biaya final perbaikan</p>
                                            <p class="font-medium">
                                                {{ $damage->final_cost !== null
                                                    ? 'Rp ' . number_format($damage->final_cost, 0, ',', '.')
                                                    : 'Belum ditentukan' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if (
                            $booking->status === 'completed' &&
                            $inspection->inspection_type === 'after' &&
                            $inspection->damageReports->isNotEmpty()
                        )
                            @php
                                $damageReport = $inspection->damageReports->first();
                                $damagePayment = $booking->payments
                                    ->where('payment_type', 'damage_fee')
                                    ->sortByDesc('id')
                                    ->first();

                                $damagePaymentExists = $damagePayment !== null;
                            @endphp

                            @if (
                                !$damagePaymentExists &&
                                $booking->damage_fee <= 0
                            )
                                <form
                                    action="{{ route('admin.bookings.damage-cost', $booking) }}"
                                    method="POST"
                                    class="mt-4 space-y-3"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">
                                            Biaya Final Kerusakan (Rp)
                                        </label>

                                        <input
                                            type="number"
                                            name="final_cost"
                                            min="0"
                                            step="1"
                                            value="{{ old('final_cost', $damageReport->final_cost) }}"
                                            class="mt-1 w-full rounded-lg border-gray-300"
                                            required
                                        >

                                        @error('final_cost')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button
                                        type="submit"
                                        class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800"
                                    >
                                        Simpan Biaya Final
                                    </button>
                                </form>
                            @else
                                <p class="mt-3 text-sm font-medium text-green-700">
                                    Tagihan biaya kerusakan sudah dibuat. Lihat statusnya di Riwayat Pembayaran.
                                </p>
                            @endif
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">
                        Belum ada inspeksi motor yang tercatat.
                    </p>
                @endforelse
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
                        <form method="POST" action="{{ route('admin.bookings.pickup', $booking) }}"
                            class="mt-5 space-y-5"
                            enctype="multipart/form-data"
                            onsubmit="return confirm('Pastikan pembayaran dan inspeksi sudah benar. Serahkan motor sekarang?');">
                            @csrf
                            @method('PATCH')

                            {{-- Pelunasan --}}
                            @if ($sisa > 0)
                                <div>
                                    <label for="payment_method" class="block text-sm font-semibold text-gray-700">
                                        Customer melunasi sisa pembayaran dengan
                                    </label>
                                    <select id="payment_method" name="payment_method" required
                                        class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                        <option value="cash" @selected(old('payment_method') === 'cash')>Tunai</option>
                                        <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Transfer bank</option>
                                    </select>
                                    @error('payment_method')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <p class="text-sm text-gray-500 mt-2">
                                        Pastikan pembayaran sudah diterima sebelum motor diserahkan.
                                    </p>
                                </div>
                            @else
                                <p class="text-sm text-green-700">Pembayaran sudah lunas.</p>
                            @endif

                            <div class="border-t border-gray-200 pt-5">
                                <h4 class="font-semibold text-gray-800">Inspeksi Kondisi Motor</h4>
                                <p class="text-sm text-gray-500 mt-1">
                                    Catat kondisi motor sebelum diserahkan kepada customer.
                                </p>
                            </div>

                            {{-- Kondisi motor --}}
                            <div>
                                <label for="unit_condition" class="block text-sm font-semibold text-gray-700">
                                    Kondisi motor
                                </label>
                                <select id="unit_condition" name="unit_condition" required
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    <option value="">Pilih kondisi</option>
                                    <option value="good" @selected(old('unit_condition') === 'good')>Baik</option>
                                    <option value="needs_repair" @selected(old('unit_condition') === 'needs_repair')>Perlu Servis</option>
                                    <option value="damaged" @selected(old('unit_condition') === 'damaged')>Rusak</option>
                                </select>
                                @error('unit_condition')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Catatan kondisi --}}
                            <div>
                                <label for="condition_notes" class="block text-sm font-semibold text-gray-700">
                                    Catatan kondisi motor
                                </label>
                                <textarea id="condition_notes" name="condition_notes" rows="3" required
                                    maxlength="2000"
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                                    placeholder="Contoh: Bodi bersih, lampu dan rem berfungsi normal.">{{ old('condition_notes') }}</textarea>
                                @error('condition_notes')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Odometer dan bensin --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="odometer" class="block text-sm font-semibold text-gray-700">
                                        Odometer (KM)
                                    </label>
                                    <input type="number" id="odometer" name="odometer" min="0" required
                                        value="{{ old('odometer') }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                                        placeholder="Contoh: 12500">
                                    @error('odometer')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="fuel_level" class="block text-sm font-semibold text-gray-700">
                                        Level bensin
                                    </label>
                                    <select id="fuel_level" name="fuel_level" required
                                        class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                        <option value="">Pilih level bensin</option>
                                        <option value="low" @selected(old('fuel_level') === 'low')>Rendah</option>
                                        <option value="medium" @selected(old('fuel_level') === 'medium')>Sedang</option>
                                        <option value="high" @selected(old('fuel_level') === 'high')>Tinggi</option>
                                    </select>
                                    @error('fuel_level')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Foto inspeksi --}}
                            <div>
                                <label for="inspection_photo" class="block text-sm font-semibold text-gray-700">
                                    Foto kondisi motor
                                </label>
                                <input type="file" id="inspection_photo" name="inspection_photo"
                                    accept=".jpg,.jpeg,.png,.webp" required
                                    class="mt-1 block w-full text-sm text-gray-700">
                                <p class="text-xs text-gray-500 mt-1">
                                    Format JPG, JPEG, PNG, AVIF, atau WEBP. Maksimal 2 MB.
                                </p>
                                @error('inspection_photo')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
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

                <form method="POST"
                    action="{{ route('admin.bookings.return', $booking) }}"
                    class="mt-5 space-y-5"
                    enctype="multipart/form-data"
                    x-data="{ condition: '{{ old('unit_condition', 'good') }}' }"
                    onsubmit="return confirm('Pastikan inspeksi sudah benar. Selesaikan pengembalian motor?');">

                    @csrf
                    @method('PATCH')

                    <div class="border-t border-gray-200 pt-5">
                        <h4 class="font-semibold text-gray-800">Inspeksi Kondisi Motor</h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Periksa kondisi motor setelah dikembalikan customer.
                        </p>
                    </div>

                    {{-- Kondisi motor --}}
                    <div>
                        <label for="unit_condition" class="block text-sm font-semibold text-gray-700">
                            Kondisi motor
                        </label>

                        <select id="unit_condition"
                            name="unit_condition"
                            x-model="condition"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            <option value="good">Baik</option>
                            <option value="needs_repair">Perlu Servis</option>
                            <option value="damaged">Rusak</option>
                        </select>

                        @error('unit_condition')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan kondisi --}}
                    <div>
                        <label for="condition_notes" class="block text-sm font-semibold text-gray-700">
                            Catatan kondisi motor
                        </label>

                        <textarea id="condition_notes"
                            name="condition_notes"
                            rows="3"
                            maxlength="2000"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                            placeholder="Contoh: Bodi lecet pada bagian kanan, rem masih berfungsi normal.">{{ old('condition_notes') }}</textarea>

                        @error('condition_notes')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Odometer dan bensin --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="odometer" class="block text-sm font-semibold text-gray-700">
                                Odometer (KM)
                            </label>

                            <input type="number"
                                id="odometer"
                                name="odometer"
                                min="0"
                                required
                                value="{{ old('odometer') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm">

                            @error('odometer')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fuel_level" class="block text-sm font-semibold text-gray-700">
                                Level bensin
                            </label>

                            <select id="fuel_level"
                                name="fuel_level"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                <option value="">Pilih level bensin</option>
                                <option value="low" @selected(old('fuel_level') === 'low')>Rendah</option>
                                <option value="medium" @selected(old('fuel_level') === 'medium')>Sedang</option>
                                <option value="high" @selected(old('fuel_level') === 'high')>Tinggi</option>
                            </select>

                            @error('fuel_level')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Foto inspeksi --}}
                    <div>
                        <label for="inspection_photo" class="block text-sm font-semibold text-gray-700">
                            Foto kondisi motor
                        </label>

                        <input type="file"
                            id="inspection_photo"
                            name="inspection_photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                            class="mt-1 block w-full text-sm text-gray-700">

                        <p class="text-xs text-gray-500 mt-1">
                            Format JPG, JPEG, PNG, AVIF, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('inspection_photo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Laporan kerusakan --}}
                    <div x-show="condition !== 'good'"
                        x-cloak
                        class="border border-red-200 bg-red-50 rounded-md p-4 space-y-4">

                        <h4 class="font-semibold text-red-800">
                            Laporan Kerusakan Motor
                        </h4>

                        <div>
                            <label for="damage_description"
                                class="block text-sm font-semibold text-gray-700">
                                Deskripsi kerusakan
                            </label>

                            <textarea id="damage_description"
                                name="damage_description"
                                rows="3"
                                maxlength="2000"
                                :required="condition !== 'good'"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                                placeholder="Jelaskan kerusakan yang ditemukan...">{{ old('damage_description') }}</textarea>

                            @error('damage_description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="estimated_cost"
                                class="block text-sm font-semibold text-gray-700">
                                Estimasi biaya perbaikan (Rp)
                            </label>

                            <input type="number"
                                id="estimated_cost"
                                name="estimated_cost"
                                min="0"
                                step="0.01"
                                :required="condition !== 'good'"
                                value="{{ old('estimated_cost') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm">

                            @error('estimated_cost')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <p class="text-sm text-gray-700">
                            Waktu pengembalian dicatat otomatis oleh sistem saat tombol diklik.
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Denda keterlambatan dihitung berdasarkan waktu pengembalian aktual.
                        </p>
                    </div>

                    <button type="submit"
                        class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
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
