<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-8">

            {{-- Kartu ringkasan --}}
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

            {{-- Tombol cepat --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.motorcycles.index') }}" class="px-5 py-3 rounded-lg bg-teal-700 text-white font-semibold hover:bg-teal-800">Kelola Armada Motor</a>
                <a href="{{ route('admin.motorcycle-units.index') }}" class="px-5 py-3 rounded-lg border border-teal-700 text-teal-700 font-semibold hover:bg-teal-50">Kelola Unit Motor</a>
            </div>

        </div>
    </div>
</x-app-layout>
