<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ASMFashion' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-display { font-family: 'Fraunces', Georgia, serif; }
        .font-sans-ui { font-family: 'Inter', system-ui, sans-serif; }

        :root {
            --asm-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        .asm-preloader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0d0c0b;
            will-change: opacity, visibility;
            animation: asmCurtainOut 0.65s var(--asm-ease) 2.25s forwards;
        }

        .asm-logo-svg {
            width: min(96vw, 760px);
            height: auto;
            overflow: visible;
        }

        .asm-arc-top,
        .asm-arc-bottom {
            font-family: 'Cinzel', Georgia, serif;
            font-size: 33px;
            font-weight: 500;
            letter-spacing: 0.24em;
            fill: #c2884d;
        }

        .asm-letter {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 146px;
            font-weight: 700;
            fill: #f6f4ef;
        }

        /* Tahap 1: A + MIN 1 */
        .asm-stage-1 {
            opacity: 0;
            will-change: opacity, transform;
            animation: asmPremiereBounce 0.72s var(--asm-ease) 0.08s forwards;
        }

        /* Tahap 2: S */
        .asm-stage-2 {
            opacity: 0;
            will-change: opacity, transform;
            animation: asmPremiereBounce 0.72s var(--asm-ease) 0.36s forwards;
        }

        /* Tahap 3: M */
        .asm-stage-3 {
            opacity: 0;
            will-change: opacity, transform;
            animation: asmPremiereBounce 0.72s var(--asm-ease) 0.64s forwards;
        }

        /* FAS & HION di textPath: fade + stagger halus tanpa memutus sambungan */
        .asm-tspan-2 {
            opacity: 0;
            animation: asmFadeIn 0.35s var(--asm-ease) 0.36s forwards;
        }

        .asm-tspan-3 {
            opacity: 0;
            animation: asmFadeIn 0.35s var(--asm-ease) 0.64s forwards;
        }

        @keyframes asmPremiereBounce {
            0%   { opacity: 0; transform: translate3d(0, 68px, 0); }
            22%  { opacity: 1; }
            48%  { opacity: 1; transform: translate3d(0, -24px, 0); }
            74%  { opacity: 1; transform: translate3d(0, 10px, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        @keyframes asmFadeIn {
            0%   { opacity: 0; }
            100% { opacity: 1; }
        }

        @keyframes asmCurtainOut {
            0%   { opacity: 1; visibility: visible; }
            100% { opacity: 0; visibility: hidden; pointer-events: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .asm-preloader,
            .asm-stage-1,
            .asm-stage-2,
            .asm-stage-3,
            .asm-tspan-2,
            .asm-tspan-3 {
                animation: none !important;
                opacity: 0 !important;
                visibility: hidden !important;
                pointer-events: none !important;
            }
        }
    </style>
</head>
<body class="font-sans-ui bg-[#FAF9F6] text-stone-900 antialiased">
    <div class="asm-preloader" aria-hidden="true">
        <svg class="asm-logo-svg" viewBox="0 0 800 400" role="presentation">
            <defs>
                {{-- Lengkungan atas tepat di atas huruf A (x=278) --}}
                <path id="asmTopCurve" d="M 188,124 A 104,54 0 0,1 368,124" fill="none" />
                {{-- Lengkungan bawah penuh agar FAS + HION nyambung rapat --}}
                <path id="asmBottomCurve" d="M 205,274 A 255,96 0 0,0 595,274" fill="none" />
            </defs>

            {{-- Tahap 1: MIN 1 tepat di atas A --}}
            <g class="asm-stage-1">
                <text class="asm-arc-top">
                    <textPath href="#asmTopCurve" startOffset="50%" text-anchor="middle">MIN 1</textPath>
                </text>
                <text x="278" y="232" text-anchor="middle" class="asm-letter">A</text>
            </g>

            {{-- Tahap 2: S --}}
            <g class="asm-stage-2">
                <text x="400" y="232" text-anchor="middle" class="asm-letter">S</text>
            </g>

            {{-- Tahap 3: M --}}
            <g class="asm-stage-3">
                <text x="526" y="232" text-anchor="middle" class="asm-letter">M</text>
            </g>

            {{-- FAS + HION menyatu tanpa spasi --}}
            <text class="asm-arc-bottom">
                <textPath href="#asmBottomCurve" startOffset="50%" text-anchor="middle">
                    <tspan class="asm-tspan-2">FAS</tspan><tspan class="asm-tspan-3">HION</tspan>
                </textPath>
            </text>
        </svg>
    </div>

    <x-navbar />

    <main class="min-h-screen">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>