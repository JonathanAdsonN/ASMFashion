<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ASMFashion' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-display { font-family: 'Fraunces', Georgia, serif; }
        .font-sans-ui { font-family: 'Inter', system-ui, sans-serif; }

        .asm-preloader {
            animation: asmCurtainOut 0.6s cubic-bezier(0.22, 1, 0.36, 1) 1.05s forwards;
        }
        .asm-mark {
            opacity: 0;
            letter-spacing: 0.45em;
            animation: asmMarkReveal 1.05s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .asm-line {
            transform: scaleX(0);
            animation: asmLineExpand 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s forwards;
        }

        @keyframes asmMarkReveal {
            0%   { opacity: 0; letter-spacing: 0.45em; transform: translateY(6px); }
            65%  { opacity: 1; letter-spacing: 0.28em; transform: translateY(0); }
            100% { opacity: 1; letter-spacing: 0.26em; transform: translateY(0); }
        }
        @keyframes asmLineExpand {
            0%   { transform: scaleX(0); opacity: 0; }
            100% { transform: scaleX(1); opacity: 1; }
        }
        @keyframes asmCurtainOut {
            0%   { opacity: 1; visibility: visible; }
            100% { opacity: 0; visibility: hidden; pointer-events: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .asm-preloader, .asm-mark, .asm-line {
                animation: none !important;
                opacity: 0 !important;
                visibility: hidden !important;
                pointer-events: none !important;
            }
        }
    </style>
</head>
<body class="font-sans-ui bg-[#FAF9F6] text-stone-900 antialiased">
    <div class="asm-preloader fixed inset-0 z-50 flex flex-col items-center justify-center bg-[#141210] text-[#F5F2EB]" aria-hidden="true">
        <span class="font-display asm-mark text-4xl sm:text-5xl font-medium">ASM</span>
        <span class="asm-line mt-3 h-px w-24 bg-amber-200/70"></span>
    </div>

    <x-navbar />

    <main class="min-h-screen">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>