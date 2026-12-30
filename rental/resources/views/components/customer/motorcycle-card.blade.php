<article class="group rounded-2xl border border-white/10 bg-zinc-900 p-5 flex flex-col transition duration-300 hover:border-white/30">
    <h3 class="text-lg font-semibold">{{ $motorcycle->full_name }}</h3>
    <p class="mt-0.5 text-sm text-zinc-400">
        <span class="text-base font-semibold text-white">Rp {{ number_format($motorcycle->daily_price, 0, ',', '.') }}</span> / hari
    </p>

    {{-- Foto, dengan cahaya di belakang motor --}}
    <a href="{{ route('motorcycles.show', $motorcycle) }}" class="mt-4 block overflow-hidden rounded-xl bg-[radial-gradient(closest-side,#71717a,#18181b)]" tabindex="-1" aria-hidden="true">
        @if ($motorcycle->image_url)
            <img src="{{ $motorcycle->image_url }}" alt="" loading="lazy"
                class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transform-none">
        @else
            <div class="aspect-[4/3] flex items-center justify-center text-sm text-zinc-200">Belum ada foto</div>
        @endif
    </a>

    {{-- Spesifikasi singkat --}}
    <dl class="mt-5 grid grid-cols-3 gap-2 text-center">
        <div class="flex flex-col-reverse">
            <dt class="text-xs text-zinc-400">Mesin</dt>
            <dd class="text-sm font-semibold">{{ $motorcycle->cc }} cc</dd>
        </div>
        <div class="flex flex-col-reverse">
            <dt class="text-xs text-zinc-400">Jenis</dt>
            <dd class="text-sm font-semibold">{{ ucfirst($motorcycle->category) }}</dd>
        </div>
        <div class="flex flex-col-reverse">
            <dt class="text-xs text-zinc-400">Tersedia</dt>
            <dd class="text-sm font-semibold {{ $motorcycle->available_units_count > 0 ? 'text-teal-300' : 'text-zinc-400' }}">
                {{ $motorcycle->available_units_count > 0 ? $motorcycle->available_units_count . ' unit' : 'Kosong' }}
            </dd>
        </div>
    </dl>

    <div class="mt-auto pt-5">
        <a href="{{ route('motorcycles.show', $motorcycle) }}" class="block py-2.5 px-4 rounded-lg border border-white/25 text-sm font-semibold text-center transition hover:bg-white hover:text-zinc-950">Lihat detail</a>
    </div>
</article>
