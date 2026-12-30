<x-app-layout>
    <x-slot name="title">Pesanan Masuk</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan Masuk</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            @if ($waitingCount > 0)
                <div class="mb-4 p-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-md text-sm">
                    Ada {{ $waitingCount }} pesanan yang menunggu verifikasi pembayaran.
                    <a href="{{ route('admin.bookings.index', ['status' => 'waiting_verification']) }}" class="font-semibold underline">Lihat</a>
                </div>
            @endif

            <div class="flex gap-3">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="mb-4">
                    <label for="status" class="mr-2 text-sm text-zinc-300">Filter status:</label>
                    <select name="status" id="status" onchange="this.form.submit()" class="rounded border-gray-300 text-sm">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Booking::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('admin.reports.index') }}"
                    class="px-4 py-2 mb-6 bg-teal-700 text-white rounded-md hover:bg-teal-800">
                    Lihat Laporan
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Motor</th>
                            <th class="px-4 py-3">Tanggal Sewa</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3">{{ $booking->user->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    {{ $booking->motorcycleUnit->motorcycle->full_name ?? '-' }}
                                    <span class="text-gray-500">({{ $booking->motorcycleUnit->license_plate ?? '-' }})</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $booking->start_date->translatedFormat('d M Y') }} - {{ $booking->end_date->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">@include('bookings._status-badge', ['booking' => $booking])</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="text-teal-700 font-semibold hover:underline">
                                        {{ $booking->status === 'waiting_verification' ? 'Periksa' : 'Lihat' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 [&_p]:text-zinc-300">{{ $bookings->links() }}</div>
        </div>
    </div>
</x-app-layout>
