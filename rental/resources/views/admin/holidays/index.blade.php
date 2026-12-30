<x-app-layout>
    <x-slot name="title">Hari Libur</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hari Libur</h2>
            <a href="{{ route('admin.settings.edit') }}" class="text-sm font-medium text-teal-700 hover:underline">Kembali ke Pengaturan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            @if (session('terdampak'))
                <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-md text-sm">
                    <p class="font-semibold">Ada pesanan yang jadwal ambil atau kembalinya di hari libur ini:</p>
                    <p class="mt-1">{{ implode(', ', session('terdampak')) }}</p>
                    <p class="mt-1">Pesanan ini tidak dibatalkan otomatis. Hubungi customernya untuk mengatur ulang jadwal.</p>
                </div>
            @endif

            {{-- Form tambah --}}
            <form method="POST" action="{{ route('admin.holidays.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf
                <h3 class="text-lg font-semibold text-gray-800">Tambah hari libur</h3>
                <p class="mt-1 text-sm text-gray-600">Di hari libur, customer tidak bisa mengambil atau mengembalikan motor. Sewa yang melewati hari libur tetap bisa.</p>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="name" value="Keterangan" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" placeholder="Contoh: Tahun Baru, Imlek, Nyepi" maxlength="100" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="start_date" value="Mulai libur" />
                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" min="{{ now()->format('Y-m-d') }}" required />
                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="end_date" value="Selesai libur" />
                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" min="{{ now()->format('Y-m-d') }}" />
                        <p class="mt-1 text-xs text-gray-600">Kosongkan kalau liburnya cuma satu hari.</p>
                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                    </div>
                </div>

                <button type="submit" class="mt-5 px-4 py-2 bg-teal-700 text-white text-sm font-semibold rounded-md hover:bg-teal-800">Tambah hari libur</button>
            </form>

            {{-- Daftar --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($holidays as $holiday)
                            <tr>
                                <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $holiday->date_label }}</td>
                                <td class="px-4 py-3">{{ $holiday->name }}</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.holidays.destroy', $holiday->id) }}" onsubmit="return confirm('Hapus hari libur ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada hari libur yang akan datang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
