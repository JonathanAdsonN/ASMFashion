@props(['product'])

<article class="group overflow-hidden rounded-xl border border-stone-200 bg-white transition hover:border-amber-900/45">
    <div class="relative aspect-[4/5] overflow-hidden bg-stone-100">
        @if ($product['image'])
            <img
                src="{{ asset($product['image']) }}"
                alt="{{ $product['name'] }}"
                loading="lazy"
                class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-105"
            >
        @else
            <p class="flex h-full items-end p-4 text-xs text-stone-500">Foto belum tersedia</p>
        @endif

        <span class="absolute left-3 top-3 rounded bg-stone-900/85 px-2.5 py-1 text-xs font-medium uppercase tracking-wider text-[#FAF9F6]">
            {{ $product['category'] }}
        </span>
    </div>

    <div class="p-4">
        <p class="text-xs text-stone-500">{{ $product['brand'] }}</p>
        <h2 class="font-display mt-0.5 text-lg font-medium text-stone-900">{{ $product['name'] }}</h2>
        <p class="mt-2 text-sm font-semibold tabular-nums text-stone-900">
            Rp {{ number_format($product['price'], 0, ',', '.') }}
        </p>
    </div>
</article>
