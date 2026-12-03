<article class="bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col">
    {{-- Foto --}}
    @if ($motorcycle->image_url)
        <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->full_name }}" class="h-60 w-full object-cover">
    @else
        <div class="h-60 bg-gray-200 flex items-center justify-center text-sm text-gray-600">Belum ada foto</div>
    @endif

    {{-- Info motor --}}
    <div class="p-4 flex flex-col gap-1">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-semibold">{{ $motorcycle->full_name }}</h2>

            @if ($motorcycle->available_units_count > 0)
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 whitespace-nowrap">Tersedia</span>
            @else
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700 whitespace-nowrap">Tidak tersedia</span>
            @endif
        </div>

        <p class="text-sm text-gray-600">{{ ucfirst($motorcycle->category) }} · {{ $motorcycle->cc }} cc</p>

        <p class="mt-1 text-lg font-bold">
            Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
            <span class="text-sm font-normal text-gray-600">/ hari</span>
        </p>

        <a href="{{ route('motorcycles.show', $motorcycle) }}" class="mt-3 py-2 px-4 rounded-lg bg-teal-700 text-white font-semibold text-center hover:bg-teal-800">Lihat detail</a>
    </div>
</article>