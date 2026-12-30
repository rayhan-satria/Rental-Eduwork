<x-app-layout>
    <x-slot name="title">Unit Motor</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Unit Motor</h2>
            <a href="{{ route('admin.motorcycle-units.create') }}"
               class="px-4 py-2 bg-teal-700 text-white text-sm rounded-md hover:bg-teal-800">
                + Tambah Unit
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Cari dan filter --}}
            <form method="GET" action="{{ route('admin.motorcycle-units.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
                <div>
                    <label for="q" class="block text-xs text-zinc-300 mb-1">Cari plat nomor</label>
                    <input type="text" id="q" name="q" value="{{ $q }}" placeholder="DK 1234 AB"
                        class="rounded-md border-gray-300 text-sm w-44">
                </div>
                <div>
                    <label for="motorcycle_id" class="block text-xs text-zinc-300 mb-1">Jenis motor</label>
                    <select id="motorcycle_id" name="motorcycle_id" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                        <option value="">Semua jenis</option>
                        @foreach ($motorcycles as $motorcycle)
                            <option value="{{ $motorcycle->id }}" @selected((string) $motorcycleId === (string) $motorcycle->id)>{{ $motorcycle->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs text-zinc-300 mb-1">Status</label>
                    <select id="status" name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\MotorcycleUnit::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-md bg-teal-700 text-white text-sm hover:bg-teal-800">Cari</button>
                @if ($q !== '' || $status || $motorcycleId)
                    <a href="{{ route('admin.motorcycle-units.index') }}" class="px-2 py-2 text-sm text-zinc-300 hover:underline">Reset</a>
                @endif
                <p class="ml-auto text-sm text-zinc-300">{{ $units->total() }} unit</p>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Plat Nomor</th>
                            <th class="px-4 py-3">Jenis Motor</th>
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3">Warna</th>
                            <th class="px-4 py-3">Kondisi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($units as $unit)
                            @php
                                $badgeClass = match ($unit->status) {
                                    'available' => 'bg-green-100 text-green-800',
                                    'rented' => 'bg-blue-100 text-blue-800',
                                    'maintenance' => 'bg-yellow-100 text-yellow-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $unit->license_plate }}</td>
                                <td class="px-4 py-3">{{ $unit->motorcycle->full_name }}</td>
                                <td class="px-4 py-3">{{ $unit->year }}</td>
                                <td class="px-4 py-3">{{ $unit->color }}</td>
                                <td class="px-4 py-3">{{ \App\Models\MotorcycleUnit::CONDITIONS[$unit->unit_condition] ?? $unit->unit_condition }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                        {{ \App\Models\MotorcycleUnit::STATUSES[$unit->status] ?? $unit->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.motorcycle-units.edit', $unit) }}"
                                           class="text-teal-700 font-medium hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('admin.motorcycle-units.destroy', $unit) }}"
                                              onsubmit="return confirm('Hapus unit {{ $unit->license_plate }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">{{ ($q !== '' || $status || $motorcycleId) ? 'Tidak ada unit yang cocok dengan pencarian.' : 'Belum ada unit motor.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 [&_p]:text-zinc-300">{{ $units->links() }}</div>
        </div>
    </div>
</x-app-layout>