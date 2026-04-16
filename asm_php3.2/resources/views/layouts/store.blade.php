<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Shop')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js" defer></script>
    @endif
    <style>
        :root {
            --store-primary: #0f766e;
            --store-accent: #ea580c;
            --store-ink: #0f172a;
        }
        body {
            font-family: 'Be Vietnam Pro', system-ui, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.14), transparent 28%),
                radial-gradient(circle at top right, rgba(249, 115, 22, 0.12), transparent 24%),
                linear-gradient(180deg, #f8fafc 0%, #f1f5f9 46%, #ffffff 100%);
            color: var(--store-ink);
            min-height: 100vh;
        }
        [x-cloak] { display: none !important; }
        .store-page-shell { min-height: 100vh; display: flex; flex-direction: column; }
        .store-main { flex: 1; }
        .store-btn-primary,
        .store-ocean-btn,
        .store-ocean-icon-btn {
            background: linear-gradient(135deg, #0f766e 0%, #0891b2 100%);
            color: #fff !important;
            box-shadow: 0 14px 34px -18px rgba(8, 145, 178, 0.75);
        }
        .store-btn-primary,
        .store-ocean-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.875rem 1.4rem;
            border-radius: 1rem;
            font-weight: 700;
            transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
        }
        .store-btn-primary:hover,
        .store-ocean-btn:hover,
        .store-ocean-icon-btn:hover {
            transform: translateY(-2px);
            filter: saturate(1.08);
            box-shadow: 0 20px 40px -22px rgba(14, 116, 144, 0.85);
        }
        .store-ocean-icon-btn,
        .store-ghost-icon-btn,
        .store-icon-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.85rem;
            height: 2.85rem;
            border-radius: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }
        .store-ghost-icon-btn {
            background: #fff;
            color: #334155;
            border: 1px solid #dbeafe;
            box-shadow: 0 10px 30px -22px rgba(15, 23, 42, 0.45);
        }
        .store-ghost-icon-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            transform: translateY(-2px);
        }
        .store-icon-danger {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
        }
        .store-filter-card {
            border-radius: 1.75rem;
            border: 1px solid rgba(226, 232, 240, 0.9);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 50px -38px rgba(15, 23, 42, 0.45);
        }
        .store-card-hover {
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
            box-shadow: 0 14px 40px -34px rgba(15, 23, 42, 0.4);
        }
        .store-card-hover:hover {
            transform: translateY(-5px);
            border-color: rgba(45, 212, 191, 0.35);
            box-shadow: 0 30px 60px -36px rgba(8, 145, 178, 0.45);
        }
        .store-search-panel {
            border: 1px solid rgba(203, 213, 225, 0.8);
            background: linear-gradient(160deg, rgba(255,255,255,0.94), rgba(240,249,255,0.95));
        }
        .store-search-bar {
            display: grid;
            gap: 0.85rem;
            align-items: end;
        }
        @media (min-width: 1024px) {
            .store-search-bar {
                grid-template-columns: minmax(0, 2fr) minmax(14rem, 1fr) auto;
            }
        }
        .store-search-input-wrap {
            position: relative;
        }
        .store-search-ico {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .store-field {
            width: 100%;
            min-height: 3rem;
            border-radius: 1rem;
            border: 1px solid #cbd5e1;
            background: #fff;
            padding: 0.8rem 1rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .store-search-input-wrap .store-field {
            padding-left: 2.8rem;
        }
        .store-field:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.15);
        }
        .store-cart-row {
            display: grid;
            gap: 1rem;
            align-items: center;
        }
        @media (min-width: 640px) {
            .store-cart-row {
                grid-template-columns: 7rem minmax(0, 1fr) auto;
            }
        }
        .store-cart-thumb {
            width: 7rem;
            height: 7rem;
        }
        .store-cart-aside {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.85rem;
        }
        .store-qty-group {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 999px;
            padding: 0.45rem 0.75rem;
            background: #eff6ff;
            border: 1px solid #dbeafe;
        }
        .store-qty-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            background: #fff;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .store-summary-bar {
            position: relative;
            overflow: hidden;
        }
        .store-summary-bar::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.14), transparent);
            transform: translateX(-120%);
            animation: storeSweep 4.8s linear infinite;
        }
        .store-cta-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 1.25rem;
            border-radius: 1rem;
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(12px);
        }
        .store-shine {
            position: relative;
            overflow: hidden;
        }
        .store-shine::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.24), transparent);
            transform: translateX(-120%);
            animation: storeSweep 3.8s linear infinite;
        }
        @keyframes storeSweep {
            to { transform: translateX(120%); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="store-page-shell">
        @include('partials.store-navbar')
        <main class="store-main">
            @if(session('success'))
                <div class="container mx-auto px-4 lg:px-8 pt-6">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm font-medium shadow-sm">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="container mx-auto px-4 lg:px-8 pt-6">
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800 text-sm shadow-sm space-y-1">
                        @foreach ($errors->all() as $loi)
                            <p>{{ $loi }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
        @include('partials.store-footer')
    </div>
    @stack('scripts')
</body>
</html>
