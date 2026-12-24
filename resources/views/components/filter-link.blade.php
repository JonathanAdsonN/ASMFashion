@props(['href', 'active'])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    @class([
        'rounded-md border px-4 py-2 text-sm font-medium transition',
        'border-stone-900 bg-stone-900 text-[#FAF9F6]' => $active,
        'border-stone-200 bg-white text-stone-700 hover:border-amber-900/45' => ! $active,
    ])
>
    {{ $slot }}
</a>
