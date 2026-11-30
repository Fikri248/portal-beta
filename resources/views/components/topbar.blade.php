@php
    $accountUser = auth()->user();
    $accountLabel = $accountUser->isBnnk()
        ? ($accountUser->bnnk?->name ?? $accountUser->name)
        : $accountUser->name;
    $todayDate = now()->translatedFormat('l, d F Y');
@endphp
<header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" data-sidebar-open class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-400 lg:hidden" aria-label="Buka navigasi" aria-controls="app-sidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="hidden min-w-0 sm:flex sm:items-center sm:gap-2 text-xs font-semibold text-slate-500">
            <span class="inline-block h-2 w-2 rounded-full" style="background-color: #0984E2;"></span>
            <span class="text-slate-700 font-bold">BNNP Jawa Timur</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Sistem Informasi Register TAT</span>
        </div>
    </div>
    <div class="relative flex items-center gap-2.5 sm:gap-3">
        <div class="hidden md:flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600">
            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            <span>{{ $todayDate }}</span>
        </div>

        {{-- Tombol Akun Pengguna --}}
        <button type="button" data-account-toggle class="flex min-w-0 items-center gap-2.5 rounded-xl border border-slate-200 bg-white p-2 pr-3 shadow-xs hover:border-slate-300 transition focus:outline-none focus:ring-2 focus:ring-slate-400" aria-label="Buka menu akun" aria-expanded="false" aria-controls="account-menu">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-bnn-50 ring-1 ring-slate-200">
                <img src="{{ asset('images/logo-bnn.png') }}" alt="Logo BNN" class="h-9 w-9 object-cover">
            </span>
            <div class="hidden min-w-0 max-w-[14rem] text-left sm:block">
                <p class="truncate text-xs font-bold leading-tight text-slate-900">{{ $accountLabel }}</p>
                <p class="mt-0.5 truncate text-[10px] font-semibold text-bnn-700" style="color: #065b9c;">{{ $accountUser->role->label() }}</p>
            </div>
            <span class="shrink-0 text-slate-400">
                <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.51a.75.75 0 0 1-1.08 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
            </span>
        </button>
        <div id="account-menu" data-account-menu class="absolute right-0 top-16 hidden w-72 rounded-xl border border-slate-200 bg-white p-2 shadow-xl ring-1 ring-black/5 z-50">
            <div class="border-b border-slate-100 px-3.5 py-3">
                <p class="truncate text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                <div class="mt-2.5 flex items-center gap-2">
                    <x-badge status="active" :label="auth()->user()->role->label()" />
                    @if(auth()->user()->isBnnk())
                        <span class="truncate text-[11px] font-medium text-slate-500">{{ auth()->user()->bnnk?->name ?? 'BNNK belum terhubung' }}</span>
                    @endif
                </div>
            </div>
            <div class="border-b border-slate-100 py-1.5">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Profil Akun
                </a>
                <a href="{{ route('password.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Ganti Password
                </a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                    <svg class="h-4 w-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </div>
</header>
