<x-app-layout>
    <x-slot name="title">Laporan Transaksi</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Filter tanggal --}}
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('admin.reports.index') }}" method="GET"
                    class="flex flex-wrap items-end gap-4">

                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">
                            Dari Tanggal
                        </label>
                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            value="{{ $validated['start_date'] ?? '' }}"
                            class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                            Sampai Tanggal
                        </label>
                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            value="{{ $validated['end_date'] ?? '' }}"
                            class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>

                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Filter
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        Reset
                    </a>

                    <a href="{{ route('admin.reports.export', request()->only('start_date', 'end_date')) }}"
                        class="px-4 py-2 bg-teal-700 text-white rounded-md hover:bg-teal-800">
                        Export CSV
                    </a>
                </form>
            </div>

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Total Transaksi</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalTransactions, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Tabel transaksi --}}
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Riwayat Transaksi Terverifikasi
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Menampilkan pembayaran yang sudah diverifikasi admin.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Tanggal Verifikasi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Kode Booking
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Customer
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Motor
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Jenis Pembayaran
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Metode
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Nominal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($payments as $payment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $payment->verified_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600">
                                        {{ $payment->booking->booking_code ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $payment->booking->user->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $payment->booking->motorcycleUnit->motorcycle->full_name ?? '-' }}
                                        <span class="block text-xs text-gray-500">
                                            {{ $payment->booking->motorcycleUnit->license_plate ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        @switch($payment->payment_type)
                                            @case('dp')
                                                DP
                                                @break
                                            @case('full_payment')
                                                Pelunasan
                                                @break
                                            @case('balance_payment')
                                                Sisa Pembayaran
                                                @break
                                            @case('late_fee')
                                                Denda Keterlambatan
                                                @break
                                            @case('damage_fee')
                                                Biaya Kerusakan
                                                @break
                                            @default
                                                {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                                        @endswitch
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $payment->payment_method
                                            ? ucfirst(str_replace('_', ' ', $payment->payment_method))
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-right text-gray-800">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Belum ada transaksi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200">
                    {{ $payments->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
