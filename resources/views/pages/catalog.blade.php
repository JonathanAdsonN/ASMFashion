@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
        <header>
            <h1 class="font-display text-4xl font-semibold text-stone-900">
                {{ $category?->label() ?? 'Semua Koleksi' }}
            </h1>
            <p class="mt-2 text-sm text-stone-600">
                {{ $category?->description() ?? 'Busana, alas kaki, dan aksesori dari UMKM lokal' }}
            </p>
        </header>

        <div class="mt-8 flex flex-col gap-4 border-y border-stone-200 py-4 lg:flex-row lg:items-center lg:justify-between">
            <x-category-filter :active="$category" :search="$search" />
            <x-search-form :category="$category" :search="$search" />
        </div>

        <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p class="col-span-full py-12 text-center text-stone-600">
                    Produk tidak ditemukan.
                    <a href="{{ route('catalog') }}" class="font-medium text-amber-900 underline">Lihat semua koleksi</a>
                </p>
            @endforelse
        </div>
    </section>
@endsection
