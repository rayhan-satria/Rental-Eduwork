<x-app-layout>
    <x-slot name="title">Riwayat Aktivitas</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Aktivitas</h2>
    </x-slot>

    @php
        $namaKolom = [
            'dp_percent' => 'Persen DP',
            'late_grace_minutes' => 'Toleransi telat (menit)',
            'late_fee_per_hour' => 'Denda per jam',
            'late_daily_after_hours' => 'Batas jam',
            'bank_name' => 'Nama bank',
            'account_number' => 'Nomor rekening',
            'account_holder' => 'Atas nama',
            'is_active' => 'Aktif',
            'alasan' => 'Alasan',
            'pelunasan' => 'Pelunasan (Rp)',
            'cara_bayar' => 'Cara bayar',
            'batas_kembali' => 'Batas kembali',
            'waktu_kembali' => 'Waktu kembali',
            'denda' => 'Denda (Rp)',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-4 text-sm text-zinc-300">
                Semua tindakan penting admin tercatat otomatis di sini. Catatan ini tidak bisa diubah atau dihapus dari aplikasi.
            </p>

            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="mb-4 flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode pesanan atau nama admin"
                    class="rounded border-gray-300 text-sm w-72">
                <button type="submit" class="px-4 py-2 rounded-md bg-teal-700 text-white text-sm hover:bg-teal-800">Cari</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Admin</th>
                            <th class="px-4 py-3">Tindakan</th>
                            <th class="px-4 py-3">Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($logs as $log)
                            <tr class="align-top">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</td>
                                <td class="px-4 py-3">
                                    {{ $log->user_name ?? '-' }}
                                    <span class="block text-xs text-gray-500">{{ $log->ip_address }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $log->description }}</td>
                                <td class="px-4 py-3 text-gray-700">
                                    @foreach (($log->changes ?? []) as $kunci => $nilai)
                                        @continue(is_null($nilai))
                                        <div>
                                            <span class="text-gray-500">{{ $namaKolom[$kunci] ?? $kunci }}:</span>
                                            @if (is_array($nilai))
                                                {{ $nilai['lama'] ?? '-' }} &rarr; <span class="font-semibold">{{ $nilai['baru'] ?? '-' }}</span>
                                            @else
                                                <span class="font-semibold">{{ $nilai }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada aktivitas yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 [&_p]:text-zinc-300">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
