<x-app-layout>
    <x-slot name="title">Armada Motor</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Armada Motor</h2>
            <a href="{{ route('admin.motorcycles.create') }}"
               class="px-4 py-2 bg-teal-700 text-white text-sm rounded-md hover:bg-teal-800">
                + Tambah Jenis Motor
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            {{-- Cari dan filter --}}
            <form method="GET" action="{{ route('admin.motorcycles.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
                <div>
                    <label for="q" class="block text-xs text-zinc-300 mb-1">Cari motor</label>
                    <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Merek atau model"
                        class="rounded-md border-gray-300 text-sm w-56">
                </div>
                <div>
                    <label for="category" class="block text-xs text-zinc-300 mb-1">Kategori</label>
                    <select id="category" name="category" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                        <option value="">Semua kategori</option>
                        @foreach (['matic' => 'Matic', 'manual' => 'Manual', 'sport' => 'Sport'] as $value => $label)
                            <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-md bg-teal-700 text-white text-sm hover:bg-teal-800">Cari</button>
                @if ($q !== '' || $category)
                    <a href="{{ route('admin.motorcycles.index') }}" class="px-2 py-2 text-sm text-zinc-300 hover:underline">Reset</a>
                @endif
                <p class="ml-auto text-sm text-zinc-300">{{ $motorcycles->total() }} jenis motor</p>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Motor</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">CC</th>
                            <th class="px-4 py-3">Harga / 24 jam</th>
                            <th class="px-4 py-3">Jumlah Unit</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($motorcycles as $motorcycle)
                            <tr>
                                <td class="px-4 py-3">
                                    @if ($motorcycle->image_url)
                                        <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->full_name }}"
                                             class="w-16 h-12 object-cover rounded">
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $motorcycle->full_name }}</td>
                                <td class="px-4 py-3 capitalize">{{ $motorcycle->category }}</td>
                                <td class="px-4 py-3">{{ $motorcycle->cc }} cc</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $motorcycle->units_count }} unit
                                    <span class="block text-xs {{ $motorcycle->available_units_count > 0 ? 'text-green-700' : 'text-gray-400' }}">
                                        {{ $motorcycle->available_units_count }} tersedia
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.motorcycles.edit', $motorcycle) }}"
                                           class="text-teal-700 font-medium hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('admin.motorcycles.destroy', $motorcycle) }}"
                                              onsubmit="return confirm('Hapus jenis motor ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">{{ ($q !== '' || $category) ? 'Tidak ada motor yang cocok dengan pencarian.' : 'Belum ada data motor.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 [&_p]:text-zinc-300">{{ $motorcycles->links() }}</div>
        </div>
    </div>
</x-app-layout>