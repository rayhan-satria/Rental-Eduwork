<x-app-layout>
    <x-slot name="title">Pengaturan</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengaturan</h2>
            <a href="{{ route('admin.holidays.index') }}" class="px-4 py-2 bg-teal-700 text-white text-sm rounded-md hover:bg-teal-800">Atur Hari Libur</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                    <h3 class="font-semibold text-lg">Pembayaran</h3>

                    <div>
                        <label for="dp_percent" class="block text-sm font-medium text-gray-700">Persen DP (%)</label>
                        <input type="number" id="dp_percent" name="dp_percent" min="1" max="100" required
                            value="{{ old('dp_percent', $dpPercent) }}"
                            class="mt-1 block w-40 rounded-md border-gray-300">
                        <p class="text-sm text-gray-500 mt-1">Uang muka yang dibayar customer saat memesan. Contoh: 30 berarti 30% dari total sewa.</p>
                        @error('dp_percent') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                    <h3 class="font-semibold text-lg">Denda keterlambatan</h3>

                    <div>
                        <label for="late_grace_minutes" class="block text-sm font-medium text-gray-700">Toleransi telat (menit)</label>
                        <input type="number" id="late_grace_minutes" name="late_grace_minutes" min="0" max="120" required
                            value="{{ old('late_grace_minutes', $lateGraceMinutes) }}"
                            class="mt-1 block w-40 rounded-md border-gray-300">
                        <p class="text-sm text-gray-500 mt-1">Telat sampai sekian menit tidak kena denda.</p>
                        @error('late_grace_minutes') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="late_fee_per_hour" class="block text-sm font-medium text-gray-700">Denda per jam (Rp)</label>
                        <input type="number" id="late_fee_per_hour" name="late_fee_per_hour" min="0" step="1000" required
                            value="{{ old('late_fee_per_hour', $lateFeePerHour) }}"
                            class="mt-1 block w-56 rounded-md border-gray-300">
                        <p class="text-sm text-gray-500 mt-1">Dihitung per jam, dibulatkan ke atas, dan tidak pernah melebihi harga sewa 1 hari.</p>
                        @error('late_fee_per_hour') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="late_daily_after_hours" class="block text-sm font-medium text-gray-700">Batas jam (jam)</label>
                        <input type="number" id="late_daily_after_hours" name="late_daily_after_hours" min="1" max="24" required
                            value="{{ old('late_daily_after_hours', $lateDailyAfterHours) }}"
                            class="mt-1 block w-40 rounded-md border-gray-300">
                        <p class="text-sm text-gray-500 mt-1">Telat lebih dari sekian jam dihitung sewa tambahan: 1x harga harian motor untuk tiap 24 jam.</p>
                        @error('late_daily_after_hours') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg">Syarat dan Ketentuan</h3>
                    <p class="text-sm text-gray-500 mt-1">Isi halaman Syarat dan Ketentuan diedit langsung di halamannya.</p>
                    <a href="{{ route('admin.terms.edit') }}"
                        class="inline-block mt-3 px-4 py-2 rounded-md border border-teal-700 text-teal-700 text-sm font-semibold hover:bg-teal-50">
                        Edit Syarat dan Ketentuan
                    </a>
                </div>

                <button type="submit" class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">
                    Simpan pengaturan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
