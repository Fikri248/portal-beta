<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal TAT | BNNP Jawa Timur')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif; }

        /* Ringkasan angka dashboard: satu panel, kolom dipisah garis tipis */
        .kpi-strip { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); margin: 0; }
        .kpi-cell { padding: 1.25rem 1.5rem; border-top: 1px solid #f1f5f9; }
        .kpi-cell:nth-child(-n+2) { border-top: 0; }
        .kpi-cell:nth-child(2n) { border-left: 1px solid #f1f5f9; }
        .kpi-cell:last-child { grid-column: span 2; border-left: 0; }
        .kpi-cell dd { margin: 0; }
        @media (min-width: 1024px) {
            .kpi-strip { grid-template-columns: repeat(5, minmax(0, 1fr)); }
            .kpi-cell, .kpi-cell:nth-child(-n+2) { border-top: 0; border-left: 1px solid #f1f5f9; }
            .kpi-cell:first-child { border-left: 0; }
            .kpi-cell:last-child { grid-column: auto; border-left: 1px solid #f1f5f9; }
        }

        /* Pintasan: garis pemisah antar item, bukan kartu terpisah */
        .shortcut-grid > a { border-top: 1px solid #f1f5f9; }
        .shortcut-grid > a:first-child { border-top: 0; }
        @media (min-width: 640px) {
            .shortcut-grid > a:nth-child(2) { border-top: 0; }
            .shortcut-grid > a:nth-child(2n) { border-left: 1px solid #f1f5f9; }
        }
        @media (min-width: 1280px) {
            .shortcut-grid > a { border-top: 0 !important; border-left: 1px solid #f1f5f9; }
            .shortcut-grid > a:first-child { border-left: 0; }
        }

        /* Tab kategori register */
        .register-tabs { display: flex; gap: 1.75rem; overflow-x: auto; }
        .register-tabs a { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 0.125rem; margin-bottom: -1px; border-bottom: 2px solid transparent; white-space: nowrap; text-decoration: none; font-size: 0.875rem; font-weight: 600; color: #64748b; }
        .register-tabs a:hover { color: #1e293b; border-bottom-color: #cbd5e1; }
        .register-tabs a[aria-current="page"] { color: #0670C2; border-bottom-color: #0984E2; }

        /* Scrollbar Halus untuk Navigasi Sidebar */
        #app-sidebar nav::-webkit-scrollbar {
            width: 4px;
        }
        #app-sidebar nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }
    </style>
</head>
<body class="min-h-full bg-slate-100 text-slate-800 antialiased">
    @auth
        <x-sidebar />
        <div class="min-h-screen lg:pl-72">
            <x-topbar />
            <main class="py-5">
                <x-container>
                    @if (session('success'))<x-alert dismissible type="success" class="mb-6 shadow-sm border border-emerald-200">{{ session('success') }}</x-alert>@endif
                    @if (session('error'))<x-alert dismissible type="error" class="mb-6 shadow-sm border border-rose-200">{{ session('error') }}</x-alert>@endif
                    @if (session('warning'))<x-alert dismissible type="warning" class="mb-6 shadow-sm border border-amber-200">{{ session('warning') }}</x-alert>@endif
                    @if ($errors->any())
                        <x-alert type="error" class="mb-6 shadow-sm border border-rose-200"><p class="font-semibold text-rose-900">Periksa kembali data yang dimasukkan.</p><ul class="mt-2 list-disc space-y-1 pl-5 text-rose-800 text-sm">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>
                    @endif
                    @yield('content')
                </x-container>
            </main>
        </div>
    @else
        @yield('content')
    @endauth
@stack('scripts')
</body>
</html>
