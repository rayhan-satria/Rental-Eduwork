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

            {{-- Pengingat pelanggan yang perlu diverifikasi --}}
            @if ($pendingVerificationCount > 0)
                <a href="{{ route('admin.customers.index') }}"
                    class="block p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800 hover:bg-yellow-100">
                    <span class="font-semibold">{{ $pendingVerificationCount }} pelanggan menunggu verifikasi.</span>
                    Klik untuk memeriksa dokumennya.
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

        </div>
    </div>
</x-app-layout>
