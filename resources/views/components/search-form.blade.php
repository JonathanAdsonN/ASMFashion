@props(['category', 'search'])

<form action="{{ route('catalog') }}" method="GET" role="search" class="flex gap-2">
    @if ($category)
        <input type="hidden" name="category" value="{{ $category->value }}">
    @endif

    <label for="search" class="sr-only">Cari produk atau merek</label>
    <input
        id="search"
        type="search"
        name="search"
        value="{{ $search }}"
        maxlength="50"
        placeholder="Cari produk atau merek"
        class="w-full rounded-md border border-stone-200 bg-white px-4 py-2 text-sm focus:border-amber-900 focus:outline-none lg:w-72"
    >
    <button type="submit" class="rounded-md bg-amber-200 px-5 py-2 text-sm font-semibold text-stone-950 hover:bg-amber-300">
        Cari
    </button>
</form>
