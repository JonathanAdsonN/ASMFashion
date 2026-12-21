@extends('layouts.app')

@section('content')
    @php
        $categories = [
            ['name' => 'Baju', 'slug' => 'baju', 'desc' => 'Kemeja linen, outer tenun, dan atasan kurasi'],
            ['name' => 'Celana', 'slug' => 'celana', 'desc' => 'Trousers tailored, wide-leg, dan chino hangat'],
            ['name' => 'Sepatu', 'slug' => 'sepatu', 'desc' => 'Loafers kulit lokal, mules, dan sneakers bersih'],
            ['name' => 'Aksesori', 'slug' => 'aksesori', 'desc' => 'Tas anyaman, scarf, dan belt minimalis'],
        ];

        $featuredProducts = [
            [
                'name' => 'Kaos Oversized Hitam',
                'brand' => 'Atelier Bandung',
                'category' => 'Baju',
                'price' => 'Rp 249.000',
                'image' => 'images/1a.avif',
            ],
            [
                'name' => 'Tailored Pleated Trousers',
                'brand' => 'Karsa Studio',
                'category' => 'Celana',
                'price' => 'Rp 429.000',
                'image' => null,
            ],
            [
                'name' => 'Suede Penny Loafers',
                'brand' => 'Langkah Craft',
                'category' => 'Sepatu',
                'price' => 'Rp 689.000',
                'image' => null,
            ],
            [
                'name' => 'Woven Tote Terracotta',
                'brand' => 'Anyam Rasa',
                'category' => 'Aksesori',
                'price' => 'Rp 295.000',
                'image' => null,
            ],
        ];

        $processSteps = [
            ['num' => '01', 'title' => 'Kurasi Material', 'detail' => 'Menyeleksi serat tenun, katun, dan kulit lokal dengan jatuh kain yang stabil.'],
            ['num' => '02', 'title' => 'Potongan & Proporsi', 'detail' => 'Menyesuaikan siluet agar nyaman dipakai harian maupun tampil di lookbook.'],
            ['num' => '03', 'title' => 'Standar Produksi', 'detail' => 'Pemeriksaan jahitan, warna, dan konsistensi ukuran lintas batch UMKM.'],
            ['num' => '04', 'title' => 'Presentasi Katalog', 'detail' => 'Menyusun katalog ringan berbasis Blade tanpa beban query atau JS berlebih.'],
        ];

        $lookbooks = [
            [
                'code' => '01',
                'title' => 'Bandung Linen Capsule',
                'meta' => 'Baju & Aksesori • Siluet Santai',
                'note' => 'Katun bernapas dengan tone pasir hangat untuk mobilitas harian.',
                'image' => 'images/1a.avif',
            ],
            [
                'code' => '02',
                'title' => 'Terracotta Studio Edit',
                'meta' => 'Outer & Celana • Palet Hangat',
                'note' => 'Kombinasi potongan tegas dan aksen bronze khas arsip ASM.',
                'image' => null,
            ],
            [
                'code' => '03',
                'title' => 'Monochrome Craft Series',
                'meta' => 'Sepatu Kulit • Detail Jahitan',
                'note' => 'Fokus pada tekstur sol, finishing tepi, dan proporsi kaki.',
                'image' => null,
            ],
            [
                'code' => '04',
                'title' => 'Ekraf Archive 2026',
                'meta' => 'Koleksi Musiman • Pure Frontend',
                'note' => 'Kurasi edisi terbatas dari studio lokal terpilih.',
                'image' => null,
            ],
        ];
    @endphp

    <style>
        html { scroll-behavior: smooth; }

        .asm-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 0%;
            z-index: 60;
            background: linear-gradient(90deg, #9a632e, #f3d299, #c2884d);
            transition: width 80ms linear;
        }

        .asm-verity-bg {
            background-color: #0d0c0b;
            background-image:
                radial-gradient(circle at 78% 24%, rgba(194, 136, 77, 0.26), transparent 48%),
                radial-gradient(circle at 15% 82%, rgba(120, 72, 34, 0.18), transparent 55%),
                linear-gradient(to bottom, rgba(13, 12, 11, 0.25), #0d0c0b 95%);
        }

        .asm-hairline-grid {
            background-image:
                linear-gradient(to right, rgba(244, 239, 230, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(244, 239, 230, 0.045) 1px, transparent 1px);
            background-size: 72px 72px;
        }

        .asm-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .asm-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .asm-hero-enter {
            opacity: 0;
            transform: translateY(22px);
            animation: asmHeroIn 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes asmHeroIn {
            to { opacity: 1; transform: translateY(0); }
        }

        .asm-card-lift {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease, box-shadow 0.45s ease;
        }
        .asm-card-lift:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 45px -24px rgba(13, 12, 11, 0.45);
        }

        .asm-curtain {
            position: fixed;
            inset: 0;
            z-index: 9990;
            background: #0d0c0b;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .asm-curtain.is-leaving {
            opacity: 1;
            pointer-events: auto;
        }

        @media (prefers-reduced-motion: reduce) {
            .asm-reveal, .asm-hero-enter { opacity: 1 !important; transform: none !important; animation: none !important; }
            .asm-card-lift, .asm-curtain { transition: none !important; }
        }
    </style>

    <div id="asmProgress" class="asm-progress" aria-hidden="true"></div>
    <div id="asmCurtain" class="asm-curtain" aria-hidden="true"></div>

    {{-- 1. Hero Full-Bleed dengan Parallax Halus --}}
    <section class="asm-verity-bg relative overflow-hidden text-[#F4EFE6]">
        <img
            id="asmHeroParallax"
            src="{{ asset('images/1a.avif') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute -inset-y-12 inset-x-0 h-[125%] w-full scale-105 object-cover object-[68%_20%] opacity-40 grayscale contrast-110 will-change-transform"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0d0c0b]/95 via-[#0d0c0b]/68 to-[#0d0c0b]/20"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0d0c0b] via-transparent to-[#0d0c0b]/60"></div>
        <div class="asm-hairline-grid pointer-events-none absolute inset-0"></div>

        <div class="relative mx-auto flex min-h-[86vh] max-w-7xl flex-col justify-between px-6 py-14 lg:px-10">
            <div class="asm-hero-enter flex items-center justify-between border-b border-white/10 pb-5 text-xs uppercase tracking-[0.28em] text-amber-300/85">
                <span>ASMFashion • Ekraf</span>
                <span>INFORMIND FEST VOL. II</span>
            </div>

            <div class="max-w-3xl py-14">
                <p class="asm-hero-enter text-xs uppercase tracking-[0.32em] text-amber-300/85" style="animation-delay: 80ms;">
                    Editorial Showcase
                </p>
                <h1 class="asm-hero-enter font-display mt-4 text-5xl font-semibold leading-[1.02] tracking-tight sm:text-6xl lg:text-7xl" style="animation-delay: 160ms;">
                    Kurasi Fesyen Lokal dengan Presisi Editorial.
                </h1>
                <p class="asm-hero-enter mt-6 max-w-xl text-base leading-relaxed text-stone-300 sm:text-lg" style="animation-delay: 240ms;">
                    Busana, alas kaki, dan aksesori UMKM Indonesia dalam alur gelap-terang yang tenang, tajam, dan ringan berbasis Laravel Blade.
                </p>
                <div class="asm-hero-enter mt-8 flex flex-wrap gap-3" style="animation-delay: 320ms;">
                    <a
                        href="{{ url('/catalog') }}"
                        data-asm-nav
                        class="inline-flex items-center justify-center rounded-md bg-amber-200 px-6 py-3 text-sm font-semibold text-stone-950 transition hover:-translate-y-0.5 hover:bg-amber-300"
                    >
                        Jelajahi Katalog
                    </a>
                    <a
                        href="#proses"
                        class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/5 px-6 py-3 text-sm font-medium text-[#F4EFE6] backdrop-blur-sm transition hover:border-amber-300/60 hover:bg-white/10"
                    >
                        Our Process
                    </a>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-white/10 pt-5 text-xs uppercase tracking-[0.24em] text-stone-400">
                <span class="inline-flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                    Scroll to explore
                </span>
                <span class="tabular-nums text-amber-300/90">01 — 04</span>
            </div>
        </div>
    </section>

    {{-- 2. Strip 4 Kategori --}}
    <section id="kategori" class="border-b border-stone-200 bg-[#FAF9F6] py-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-10">
            <div class="asm-reveal flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.22em] text-amber-900">Kategori Utama</p>
                    <h2 class="font-display mt-1 text-3xl font-semibold text-stone-900">Pilihan Kurasi</h2>
                </div>
                <a href="{{ url('/catalog') }}" data-asm-nav class="text-sm font-medium text-stone-700 underline decoration-stone-300 underline-offset-4 transition hover:text-stone-950">
                    Lihat semua koleksi →
                </a>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $i => $category)
                    <a
                        href="{{ url('/catalog?category=' . $category['slug']) }}"
                        data-asm-nav
                        class="asm-reveal asm-card-lift group relative overflow-hidden rounded-xl border border-stone-200 bg-white p-6 hover:border-amber-900/45"
                        style="transition-delay: {{ $i * 70 }}ms;"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-medium tracking-[0.22em] text-amber-900/70">0{{ $i + 1 }}</span>
                            <span class="text-stone-400 transition duration-300 group-hover:translate-x-1.5 group-hover:text-amber-900">→</span>
                        </div>
                        <h3 class="font-display mt-4 text-2xl font-semibold text-stone-900">{{ $category['name'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $category['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Koleksi Unggulan --}}
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-10">
        <div class="asm-reveal flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-amber-900">Sorotan Musim Ini</p>
                <h2 class="font-display mt-1 text-3xl font-semibold text-stone-900">Koleksi Unggulan</h2>
            </div>
            <p class="text-sm text-stone-500">Tata letak kartu seragam 4:5</p>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach ($featuredProducts as $i => $item)
                <article
                    class="asm-reveal asm-card-lift group overflow-hidden rounded-xl border border-stone-200 bg-white"
                    style="transition-delay: {{ $i * 80 }}ms;"
                >
                    <div class="relative aspect-[4/5] overflow-hidden bg-stone-100">
                        @if (!empty($item['image']))
                            <img
                                src="{{ asset($item['image']) }}"
                                alt="{{ $item['name'] }}"
                                class="h-full w-full object-cover object-top transition duration-700 ease-out group-hover:scale-105"
                            >
                        @else
                            <div class="flex h-full flex-col justify-between bg-gradient-to-br from-stone-100 via-[#F4EFE6] to-stone-200 p-4">
                                <span class="text-xs text-stone-400">Foto produk 4:5</span>
                            </div>
                        @endif
                        <span class="absolute left-3 top-3 rounded bg-stone-900/85 px-2.5 py-1 text-[11px] font-medium uppercase tracking-wider text-[#FAF9F6] backdrop-blur-sm">
                            {{ $item['category'] }}
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-stone-500">{{ $item['brand'] }}</p>
                        <h3 class="font-display mt-0.5 text-lg font-medium text-stone-900 transition group-hover:text-amber-900">
                            {{ $item['name'] }}
                        </h3>
                        <p class="mt-2 text-sm font-semibold text-stone-900 tabular-nums">{{ $item['price'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 4. Our Process (Dark Editorial) --}}
    <section id="proses" class="relative overflow-hidden bg-[#0d0c0b] py-24 text-[#F4EFE6]">
        <div
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 70% 55% at 50% 35%, rgba(194, 136, 77, 0.18), transparent 72%);"
        ></div>
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-300/35 to-transparent"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-amber-300/35 to-transparent"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <div class="asm-reveal max-w-2xl">
                <p class="text-xs font-medium uppercase tracking-[0.25em] text-amber-300/90">Our Process</p>
                <h2 class="font-display mt-2 text-3xl font-semibold sm:text-4xl">
                    Dari Serat Lokal Menjadi Etalase yang Terukur.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-stone-300 sm:text-base">
                    Ritme presentasi gelap-terang yang memisahkan tahapan kerja agar mudah dipindai juri maupun pengunjung.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($processSteps as $i => $step)
                    <div
                        class="asm-reveal rounded-xl border border-amber-300/20 bg-[#141210]/90 p-6 transition duration-300 hover:-translate-y-1 hover:border-amber-300/50"
                        style="transition-delay: {{ $i * 80 }}ms;"
                    >
                        <span class="font-display text-sm tracking-[0.22em] text-amber-300">{{ $step['num'] }}</span>
                        <h3 class="font-display mt-3 text-xl font-medium text-[#F4EFE6]">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-300">{{ $step['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Interactive Lookbook Stage (Split Sticky Preview) --}}
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-10">
        <div class="asm-reveal flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-amber-900">Selected Edits</p>
                <h2 class="font-display mt-1 text-3xl font-semibold text-stone-900">Arsip Lookbook</h2>
            </div>
            <span class="text-xs uppercase tracking-[0.2em] text-stone-500">Hover atau klik untuk preview</span>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
            <div class="divide-y divide-stone-200 border-y border-stone-200 lg:col-span-7">
                @foreach ($lookbooks as $idx => $look)
                    <button
                        type="button"
                        data-look-index="{{ $idx }}"
                        class="asm-look-row group flex w-full flex-col justify-between gap-2 py-6 text-left transition sm:flex-row sm:items-center {{ $idx === 0 ? 'is-active' : '' }}"
                    >
                        <div class="flex items-baseline gap-5">
                            <span class="text-xs font-medium tracking-[0.2em] text-amber-900">{{ $look['code'] }}</span>
                            <span class="font-display text-2xl font-medium text-stone-900 transition group-hover:translate-x-1.5 group-hover:text-amber-900">
                                {{ $look['title'] }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-stone-500">
                            <span>{{ $look['meta'] }}</span>
                            <span class="text-stone-900 transition group-hover:translate-x-1">→</span>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="lg:sticky lg:top-24 lg:col-span-5">
                <div class="relative aspect-[4/5] overflow-hidden rounded-2xl border border-stone-200 bg-[#0d0c0b] text-[#F4EFE6]">
                    <img
                        id="asmLookImage"
                        src="{{ asset('images/1a.avif') }}"
                        alt="Preview Lookbook"
                        class="absolute inset-0 h-full w-full object-cover object-top opacity-55 transition duration-500"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0d0c0b] via-[#0d0c0b]/35 to-transparent"></div>
                    <div class="relative flex h-full flex-col justify-between p-7">
                        <div class="flex items-center justify-between text-xs uppercase tracking-[0.24em] text-amber-300">
                            <span id="asmLookCode">01</span>
                            <span>ASM Archive</span>
                        </div>
                        <div>
                            <h3 id="asmLookTitle" class="font-display text-3xl font-semibold">
                                {{ $lookbooks[0]['title'] }}
                            </h3>
                            <p id="asmLookNote" class="mt-2 text-sm leading-relaxed text-stone-300">
                                {{ $lookbooks[0]['note'] }}
                            </p>
                            <a
                                href="{{ url('/catalog') }}"
                                data-asm-nav
                                class="mt-5 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-amber-200 transition hover:text-amber-300"
                            >
                                Buka di Katalog <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Transisi NEXT dengan Curtain --}}
    <section class="mx-auto max-w-7xl px-6 pb-24 lg:px-10">
        <a
            href="{{ url('/catalog') }}"
            data-asm-nav
            class="asm-verity-bg group relative flex items-center justify-between overflow-hidden rounded-2xl border border-amber-300/25 px-8 py-12 text-[#FAF9F6] transition hover:border-amber-300/60"
        >
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.25em] text-amber-300/90">Next</p>
                <h2 class="font-display mt-1 text-3xl font-semibold sm:text-4xl">Katalog Lengkap</h2>
            </div>
            <span class="font-display text-4xl text-amber-300 transition duration-300 group-hover:translate-x-2.5">→</span>
        </a>
    </section>

    <script>
        (() => {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Scroll progress bar & hero parallax
            const progressEl = document.getElementById('asmProgress');
            const heroImg = document.getElementById('asmHeroParallax');
            const onScroll = () => {
                const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
                const pct = maxScroll > 0 ? (window.scrollY / maxScroll) * 100 : 0;
                if (progressEl) progressEl.style.width = pct + '%';

                if (!prefersReduced && heroImg && window.scrollY < window.innerHeight * 1.2) {
                    heroImg.style.transform = `translate3d(0, ${window.scrollY * 0.14}px, 0) scale(1.05)`;
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            // 2. Intersection reveal
            const reveals = document.querySelectorAll('.asm-reveal');
            if (prefersReduced || !('IntersectionObserver' in window)) {
                reveals.forEach(el => el.classList.add('is-visible'));
            } else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                reveals.forEach(el => io.observe(el));
            }

            // 3. Interactive Lookbook Stage
            const lookData = @json($lookbooks);
            const rows = document.querySelectorAll('.asm-look-row');
            const codeEl = document.getElementById('asmLookCode');
            const titleEl = document.getElementById('asmLookTitle');
            const noteEl = document.getElementById('asmLookNote');
            const imgEl = document.getElementById('asmLookImage');
            const defaultImg = "{{ asset('images/1a.avif') }}";

            const setLook = (index) => {
                const item = lookData[index];
                if (!item) return;
                rows.forEach((r, i) => r.classList.toggle('bg-amber-950/[0.04]', i === index));
                if (codeEl) codeEl.textContent = item.code;
                if (titleEl) titleEl.textContent = item.title;
                if (noteEl) noteEl.textContent = item.note;
                if (imgEl) {
                    imgEl.style.opacity = '0.2';
                    imgEl.src = item.image ? `{{ asset('') }}${item.image}` : defaultImg;
                    requestAnimationFrame(() => { imgEl.style.opacity = item.image ? '0.6' : '0.25'; });
                }
            };

            rows.forEach((row) => {
                const idx = Number(row.dataset.lookIndex);
                row.addEventListener('mouseenter', () => setLook(idx));
                row.addEventListener('click', () => setLook(idx));
            });

            // 4. Page transition curtain untuk link internal
            const curtain = document.getElementById('asmCurtain');
            document.querySelectorAll('a[data-asm-nav]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    if (prefersReduced || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                    const href = link.getAttribute('href');
                    if (!href || href.startsWith('#')) return;
                    e.preventDefault();
                    curtain?.classList.add('is-leaving');
                    setTimeout(() => { window.location.href = href; }, 220);
                });
            });
        })();
    </script>
@endsection