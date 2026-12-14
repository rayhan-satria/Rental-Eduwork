<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    @if (session('success'))
        <div class="p-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-lg bg-red-100 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @php
        $menunggu = $bookingsPerStatus['waiting_verification'] ?? 0;
        $warnaBatang = [
            'pending_payment' => 'bg-yellow-400',
            'waiting_verification' => 'bg-blue-500',
            'approved' => 'bg-teal-600',
            'ongoing' => 'bg-teal-800',
            'completed' => 'bg-green-600',
            'cancelled' => 'bg-gray-400',
        ];
        $maksStatus = max(1, $bookingsPerStatus->max() ?? 0);
        $maksMotor = max(1, $topMotorcycles->max() ?? 0);
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-8">

            {{-- Pengingat pesanan yang perlu diperiksa --}}
            @if ($menunggu > 0)
                <a href="{{ route('admin.bookings.index', ['status' => 'waiting_verification']) }}"
                    class="block p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 hover:bg-blue-100">
                    <span class="font-semibold">{{ $menunggu }} pesanan menunggu verifikasi pembayaran.</span>
                    Klik untuk memeriksa.
                </a>
            @endif

            {{-- Ringkasan pesanan --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Pesanan</h3>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white shadow-sm rounded-xl p-5">
                        <p class="text-sm text-gray-600">Total pesanan</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalBookings }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-blue-600">
                        <p class="text-sm text-gray-600">Menunggu verifikasi</p>
                        <p class="mt-1 text-3xl font-bold text-blue-800">{{ $menunggu }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-teal-600">
                        <p class="text-sm text-gray-600">Berhasil disewa</p>
                        <p class="mt-1 text-3xl font-bold text-teal-800">{{ $totalRented }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-green-600">
                        <p class="text-sm text-gray-600">Pendapatan terverifikasi</p>
                        <p class="mt-1 text-2xl font-bold text-green-800">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Ringkasan armada --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Armada</h3>
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-white shadow-sm rounded-xl p-5">
                        <p class="text-sm text-gray-600">Jenis motor</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalMotorcycles }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5">
                        <p class="text-sm text-gray-600">Total unit</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalUnits }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-green-600">
                        <p class="text-sm text-gray-600">Tersedia</p>
                        <p class="mt-1 text-3xl font-bold text-green-800">{{ $unitsPerStatus['available'] ?? 0 }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-blue-600">
                        <p class="text-sm text-gray-600">Disewa</p>
                        <p class="mt-1 text-3xl font-bold text-blue-800">{{ $unitsPerStatus['rented'] ?? 0 }}</p>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border-l-4 border-amber-500">
                        <p class="text-sm text-gray-600">Perawatan</p>
                        <p class="mt-1 text-3xl font-bold text-amber-800">{{ $unitsPerStatus['maintenance'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            {{-- Grafik --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm rounded-xl p-6">
                    <h3 class="font-semibold text-gray-800">Motor paling banyak disewa</h3>
                    <p class="text-sm text-gray-500 mb-4">Dihitung dari pesanan yang disetujui, sedang disewa, atau selesai.</p>

                    @forelse ($topMotorcycles as $nama => $jumlah)
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>{{ $nama }}</span>
                                <span class="font-semibold">{{ $jumlah }}x</span>
                            </div>
                            <div class="h-3 rounded-full bg-gray-100">
                                <div class="h-3 rounded-full bg-teal-600" style="width: {{ round($jumlah / $maksMotor * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada pesanan yang disetujui.</p>
                    @endforelse
                </div>

                <div class="bg-white shadow-sm rounded-xl p-6">
                    <h3 class="font-semibold text-gray-800">Pesanan per status</h3>
                    <p class="text-sm text-gray-500 mb-4">Jumlah semua pesanan di tiap tahap.</p>

                    @foreach (\App\Models\Booking::STATUSES as $kode => $label)
                        @php $jumlah = $bookingsPerStatus[$kode] ?? 0; @endphp
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>{{ $label }}</span>
                                <span class="font-semibold">{{ $jumlah }}</span>
                            </div>
                            <div class="h-3 rounded-full bg-gray-100">
                                <div class="h-3 rounded-full {{ $warnaBatang[$kode] ?? 'bg-gray-400' }}" style="width: {{ round($jumlah / $maksStatus * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pesanan terbaru --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Pesanan terbaru</h3>
                    <a href="{{ route('admin.bookings.index') }}" class="text-sm text-teal-700 font-semibold hover:underline">Lihat semua</a>
                </div>

                @forelse ($latestBookings as $booking)
                    <a href="{{ route('admin.bookings.show', $booking) }}"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 border-t border-gray-100 first:border-t-0 hover:bg-gray-50">
                        <div>
                            <p class="font-medium">{{ $booking->booking_code }} · {{ $booking->user->name ?? '-' }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $booking->motorcycleUnit->motorcycle->full_name ?? '-' }}
                                · Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                        @include('bookings._status-badge', ['booking' => $booking])
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Belum ada pesanan.</p>
                @endforelse
            </div>

            {{-- Manajemen pelanggan --}}
            <div
                x-data="{ open: false, selectedUser: null }"
                class="flex flex-col gap-8"
            >
                {{-- Verifikasi pelanggan --}}
                <div class="bg-white shadow-sm rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Verifikasi Pelanggan
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $pendingVerificationCount }} pelanggan menunggu verifikasi.
                        </p>
                    </div>
                </div>

                @forelse ($pendingUsers as $user)
                    <div class="flex items-center justify-between gap-4 py-3 border-t border-gray-100">
                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $user->name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $user->email }}
                            </p>
                            @if ($user->verification_note)
                                <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    Ditolak - Perlu Perbaikan
                                </span>
                            @else
                                <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                    Belum Diperiksa
                                </span>
                            @endif
                        </div>

                        <button
                            type="button"
                            @click="
                                selectedUser = {
                                    id: {{ $user->id }},
                                    name: @js($user->name),
                                    email: @js($user->email),
                                    phone: @js($user->phone_number),
                                    address: @js($user->address),
                                    ktp: @js($user->ktp_image ? asset('storage/' . $user->ktp_image) : null),
                                    sim: @js($user->sim_image ? asset('storage/' . $user->sim_image) : null),
                                    verification_note: @js($user->verification_note),
                                    verified: false
                                };
                                open = true;
                            "
                            class="px-4 py-2 text-sm font-semibold rounded-lg bg-teal-700 text-white hover:bg-teal-800"
                        >
                            Periksa
                        </button>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 border-t pt-3">
                        Tidak ada pelanggan yang menunggu verifikasi.
                    </p>
                @endforelse

                {{-- Modal --}}
                <div
                    x-show="open"
                    x-cloak
                    @keydown.escape.window="open = false"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4"
                >
                    {{-- Overlay --}}
                    <div
                        class="absolute inset-0 bg-black/50"
                        @click="open = false"
                    ></div>

                    {{-- Modal content --}}
                    <div
                        @click.stop
                        class="relative w-full max-w-3xl max-h-[90vh] overflow-y-auto bg-white rounded-xl shadow-xl p-6"
                    >
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-gray-800">
                                Pemeriksaan Dokumen Pelanggan
                            </h3>
                        <button
                            type="button"
                            @click="open = false"
                            class="text-gray-500 hover:text-gray-800 text-xl"
                        >
                            &times;
                        </button>
                        </div>

                        <template x-if="selectedUser">
                            <div>
                                {{-- Informasi pelanggan --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <p class="text-sm text-gray-500">Nama</p>
                                        <p class="font-semibold" x-text="selectedUser.name"></p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="font-semibold break-all" x-text="selectedUser.email"></p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Nomor telepon</p>
                                        <p class="font-semibold" x-text="selectedUser.phone || '-'"></p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Alamat</p>
                                        <p class="font-semibold" x-text="selectedUser.address || '-'"></p>
                                    </div>
                                </div>

                                {{-- Dokumen --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="font-semibold mb-2">Foto KTP</h4>

                                        <template x-if="selectedUser.ktp">
                                            <a :href="selectedUser.ktp" target="_blank">
                                                <img
                                                    :src="selectedUser.ktp"
                                                    alt="Foto KTP"
                                                    class="w-full h-56 object-contain bg-gray-100 rounded-lg"
                                                >
                                            </a>
                                        </template>

                                        <template x-if="!selectedUser.ktp">
                                            <p class="text-sm text-red-600">Dokumen KTP belum tersedia.</p>
                                        </template>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold mb-2">Foto SIM</h4>

                                        <template x-if="selectedUser.sim">
                                            <a :href="selectedUser.sim" target="_blank">
                                                <img
                                                    :src="selectedUser.sim"
                                                    alt="Foto SIM"
                                                    class="w-full h-56 object-contain bg-gray-100 rounded-lg"
                                                >
                                            </a>
                                        </template>

                                        <template x-if="!selectedUser.sim">
                                            <p class="text-sm text-red-600">Dokumen SIM belum tersedia.</p>
                                        </template>
                                    </div>
                                </div>

                                {{-- Action --}}
                                <div class="flex justify-end gap-3 mt-8">
                                    
                                    <template x-if="!selectedUser.verified">
                                        <div class="w-full space-y-4">
                                            {{-- Form penolakan --}}
                                            <form
                                                :action="'/admin/customers/' + selectedUser.id + '/reject'"
                                                method="POST"
                                                class="space-y-3 rounded-lg border border-red-200 bg-red-50 p-4"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div>
                                                    <label
                                                        :for="'rejection_reason_' + selectedUser.id"
                                                        class="block text-sm font-semibold text-red-800 mb-1"
                                                    >
                                                        Alasan penolakan / perbaikan dokumen
                                                    </label>

                                                    <textarea
                                                        :id="'rejection_reason_' + selectedUser.id"
                                                        name="verification_note"
                                                        rows="3"
                                                        required
                                                        maxlength="1000"
                                                        x-model="selectedUser.verification_note"
                                                        placeholder="Contoh: Foto KTP buram, mohon unggah ulang foto yang lebih jelas."
                                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500"
                                                    ></textarea>

                                                    <p class="mt-1 text-xs text-red-700">
                                                        Alasan ini akan dikirimkan kepada pelanggan.
                                                    </p>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700"
                                                >
                                                    Tolak & Hubungi via WhatsApp
                                                </button>
                                            </form>                                      

                                            <div class="flex justify-end items-center gap-3">
                                                <button
                                                    type="button"
                                                    @click="open = false"
                                                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                                                >
                                                    Tutup
                                                </button>

                                                {{-- Form persetujuan --}}
                                                <form
                                                    :action="'/admin/customers/' + selectedUser.id + '/verify'"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        :disabled="!selectedUser.ktp || !selectedUser.sim"
                                                        class="px-4 py-2 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
                                                    >
                                                        Verifikasi Pelanggan
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="selectedUser.verified">
                                        <span class="px-4 py-2 rounded-lg bg-green-100 text-green-800 font-semibold">
                                            Pelanggan Terverifikasi
                                        </span>
                                    </template>
  
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
            {{-- Data pelanggan terverifikasi --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Data Pelanggan Terverifikasi
                        </h3>
                        <p class="text-sm text-gray-500">
                            Pelanggan yang sudah lolos verifikasi.
                        </p>
                    </div>
                </div>

                @forelse ($verifiedUsers as $user)
                    <div class="flex items-center justify-between gap-4 py-3 border-t border-gray-100">
                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $user->name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Terverifikasi
                            </span>

                            <button
                                type="button"
                                @click="
                                    selectedUser = {
                                        id: {{ $user->id }},
                                        name: @js($user->name),
                                        email: @js($user->email),
                                        phone: @js($user->phone_number),
                                        address: @js($user->address),
                                        ktp: @js($user->ktp_image ? asset('storage/' . $user->ktp_image) : null),
                                        sim: @js($user->sim_image ? asset('storage/' . $user->sim_image) : null),
                                        verification_note: @js($user->verification_note),
                                        verified: true
                                    };
                                    open = true;
                                "
                                class="px-4 py-2 text-sm font-semibold rounded-lg border border-teal-700 text-teal-700 hover:bg-teal-50"
                            >
                                Lihat Dokumen
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 border-t pt-3">
                        Belum ada pelanggan yang terverifikasi.
                    </p>
                @endforelse
            </div>
            </div>

            {{-- Tombol cepat --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.bookings.index') }}" class="px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Pesanan Masuk</a>
                <a href="{{ route('admin.motorcycles.index') }}" class="px-5 py-3 rounded-lg border border-teal-700 text-teal-700 font-semibold hover:bg-teal-50">Kelola Armada Motor</a>
                <a href="{{ route('admin.motorcycle-units.index') }}" class="px-5 py-3 rounded-lg border border-teal-700 text-teal-700 font-semibold hover:bg-teal-50">Kelola Unit Motor</a>
            </div>

        </div>
    </div>
</x-app-layout>
