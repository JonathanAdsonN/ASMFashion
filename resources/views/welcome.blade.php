<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASMFashion — Katalog Fesyen Lokal &amp; EKRAF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-stone-900">
                ASMFashion
            </a>
            <nav aria-label="Navigasi utama" class="flex items-center gap-6 text-sm font-medium text-stone-600">
                <a href="#kategori" class="hover:text-stone-900">Kategori</a>
                <a href="#prinsip" class="hover:text-stone-900">Arsitektur</a>
                <a href="{{ url('/katalog') }}" class="rounded-lg bg-stone-900 px-4 py-2 text-white hover:bg-stone-800">
                    Lihat Katalog
                </a>
            </nav>
        </div>
    </header>

    <main>
        <section class="mx-auto max-w-6xl px-6 py-16 md:py-24">
            <div class="max-w-3xl space-y-6">
                <p class="inline-block rounded-full bg-amber-100 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-amber-900">
                    INFORMIND FEST VOL. II (2026) &bull; Subtema EKRAF
                </p>
                <h1 class="text-4xl font-bold tracking-tight text-stone-900 sm:text-5xl">
                    Kurasi Fesyen Lokal Nusantara dengan Arsitektur Frontend yang Bersih.
                </h1>
                <p class="text-base leading-relaxed text-stone-600 sm:text-lg">
                    ASMFashion menghadirkan etalase produk ekonomi kreatif lokal berbasis Laravel Blade dan
                    Tailwind CSS—menekankan keterbacaan kode, pemisahan tanggung jawab, serta performa ringan
                    tanpa ketergantungan database maupun JavaScript kompleks.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ url('/katalog') }}" class="rounded-lg bg-stone-900 px-5 py-3 text-sm font-semibold text-white hover:bg-stone-800">
                        Jelajahi Katalog
                    </a>
                    <a href="#kategori" class="rounded-lg border border-stone-300 bg-white px-5 py-3 text-sm font-semibold text-stone-800 hover:bg-stone-100">
                        Lihat Kategori Produk
                    </a>
                </div>
            </div>
        </section>

        <section id="kategori" class="border-t border-stone-200 bg-white py-16">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-8 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-stone-900">Kategori Katalog Statis</h2>
                        <p class="text-sm text-stone-600">
                            Struktur produk terpusat untuk mendukung presentasi material, ukuran, dan cerita jenama.
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded-xl border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold text-stone-900">Baju</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Kemeja dan kaus berbahan lokal dengan panduan ukuran jelas.</p>
                    </article>
                    <article class="rounded-xl border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold text-stone-900">Celana</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Potongan kasual dan utilitas untuk mobilitas harian.</p>
                    </article>
                    <article class="rounded-xl border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold text-stone-900">Sepatu</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Produk alas kaki pengrajin lokal dengan detail insole.</p>
                    </article>
                    <article class="rounded-xl border border-stone-200 bg-stone-50 p-5">
                        <h3 class="font-semibold text-stone-900">Aksesori</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Pelengkap gaya beraksen tenun dan kerajinan tangan.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="prinsip" class="border-t border-stone-200 bg-stone-50 py-16">
            <div class="mx-auto max-w-6xl px-6">
                <h2 class="text-2xl font-bold tracking-tight text-stone-900">Standar Engineering Tim</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-stone-200 bg-white p-5">
                        <h3 class="font-semibold text-stone-900">Pure Frontend Blade</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Rendering sisi server yang ringan dan konsisten di seluruh rute.</p>
                    </div>
                    <div class="rounded-xl border border-stone-200 bg-white p-5">
                        <h3 class="font-semibold text-stone-900">DRY &amp; Modular</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Pemisahan layout, komponen, halaman, serta data katalog statis.</p>
                    </div>
                    <div class="rounded-xl border border-stone-200 bg-white p-5">
                        <h3 class="font-semibold text-stone-900">Clean Code (PSR-12)</h3>
                        <p class="mt-1.5 text-sm text-stone-600">Penamaan konsisten, markup semantik, dan siap audit juri.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-200 bg-white py-6 text-sm text-stone-600">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-6 sm:flex-row">
            <span>ASMFashion &mdash; Tim AimSoapMin1</span>
            <span>Laravel Blade &amp; Tailwind CSS</span>
        </div>
    </footer>
</body>
</html>