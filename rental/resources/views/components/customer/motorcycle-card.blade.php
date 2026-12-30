<article class="group bg-white border border-gray-200 rounded-2xl overflow-hidden flex flex-col shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl motion-reduce:transform-none">
    {{-- Foto, membesar sedikit saat kursor lewat --}}
    <a href="{{ route('motorcycles.show', $motorcycle) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        @if ($motorcycle->image_url)
            <img src="{{ $motorcycle->image_url }}" alt="" loading="lazy"
                class="h-52 w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transform-none">
        @else
            <div class="h-52 bg-gray-100 flex items-center justify-center text-sm text-gray-600">Belum ada foto</div>
        @endif
    </a>

    {{-- Info motor --}}
    <div class="p-5 flex flex-col flex-1">
        <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
            @if ($motorcycle->available_units_count > 0)
                <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800">{{ $motorcycle->available_units_count }} unit tersedia</span>
            @else
                <span class="px-2.5 py-1 rounded-full bg-gray-200 text-gray-700">Tidak tersedia</span>
            @endif
            <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ ucfirst($motorcycle->category) }}</span>
            <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $motorcycle->cc }} cc</span>
        </div>

        <h2 class="mt-3 text-lg font-semibold">{{ $motorcycle->full_name }}</h2>

        {{-- mt-auto: harga dan tombol selalu sejajar di bawah --}}
        <div class="mt-auto pt-4">
            <p class="text-2xl font-bold text-teal-700">
                Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}
                <span class="text-sm font-normal text-gray-600">/ hari</span>
            </p>

            <a href="{{ route('motorcycles.show', $motorcycle) }}" class="mt-4 block py-2.5 px-4 rounded-lg bg-teal-700 text-white font-semibold text-center transition hover:bg-teal-800">Lihat detail</a>
        </div>
    </div>
</article>
