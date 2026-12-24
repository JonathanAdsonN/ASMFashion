@props(['active', 'search'])

<nav aria-label="Filter kategori" class="flex flex-wrap gap-2">
    <x-filter-link :href="route('catalog', ['search' => $search ?: null])" :active="$active === null">
        Semua
    </x-filter-link>

    @foreach (\App\Enums\ProductCategory::cases() as $category)
        <x-filter-link
            :href="route('catalog', ['category' => $category->value, 'search' => $search ?: null])"
            :active="$active === $category"
        >
            {{ $category->label() }}
        </x-filter-link>
    @endforeach
</nav>
