<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-800 transition-transform duration-200 lg:translate-x-0 shadow-xl"
       style="background-color: #0c1a30; color: #ffffff;">
    {{-- Header Logo --}}
    <div class="flex h-20 items-center justify-between border-b px-5 shrink-0"
         style="border-color: rgba(255, 255, 255, 0.08);">
        <x-app-logo dark />
        <button type="button" data-sidebar-close class="rounded-lg p-2 text-slate-400 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-bnn-400 lg:hidden" aria-label="Tutup navigasi">
            <span aria-hidden="true" class="text-xl leading-none">&times;</span>
        </button>
    </div>

    {{-- Nav Links --}}
    <nav class="flex-1 space-y-5 overflow-y-auto px-4 py-4" aria-label="Navigasi utama">
        <div class="space-y-1">
            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h7V3H3v10Zm11 8h7V3h-7v18ZM3 21h7v-4H3v4Z"/></svg></x-slot:icon>
                Dashboard
            </x-sidebar-link>
        </div>

        <div>
            <p class="mb-2 px-3 text-xs font-semibold text-slate-400">Pengelolaan Register TAT</p>
            <div class="space-y-1">
                @if(auth()->user()->isBnnk())
                    <x-sidebar-link :href="route('tat-registers.import.index')" :active="request()->routeIs('tat-registers.import.*')">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/></svg></x-slot:icon>
                        Import Data Excel
                    </x-sidebar-link>
                @endif
                <x-sidebar-link :href="route('tat-registers.index')" :active="request()->routeIs('tat-registers.index','tat-registers.show','tat-registers.edit','tat-registers.create')">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Zm0 0V21m0 0h16"/></svg></x-slot:icon>
                    Data Register TAT
                </x-sidebar-link>
                <x-sidebar-link :href="route('tat-registers.drafts')" :active="request()->routeIs('tat-registers.drafts')">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9"/></svg></x-slot:icon>
                    Draft Belum Lengkap
                </x-sidebar-link>
                <x-sidebar-link :href="route('tat-registers.archive')" :active="request()->routeIs('tat-registers.archive')">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/></svg></x-slot:icon>
                    Arsip Data
                </x-sidebar-link>
                <x-sidebar-link :href="route('tat-registers.search')" :active="request()->routeIs('tat-registers.search')">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><circle cx="11" cy="11" r="6.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4.5 4.5"/></svg></x-slot:icon>
                    Pencarian Riwayat TAT
                </x-sidebar-link>
                <x-sidebar-link :href="route('reports.tat.index')" :active="request()->routeIs('reports.tat.*')">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-5m4 5V8m4 8V3"/></svg></x-slot:icon>
                    Laporan Rekapitulasi
                </x-sidebar-link>
            </div>
        </div>

        @if(auth()->user()->isBnnp())
            <div>
                <p class="mb-2 px-3 text-xs font-semibold text-slate-400">Administrasi & Audit</p>
                <div class="space-y-1">
                    <x-sidebar-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0"/></svg></x-slot:icon>
                        Kelola Akun Pengguna
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('audit-logs.index')" :active="request()->routeIs('audit-logs.*')">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Zm0 0V21m4-12h8m-8 4h5"/></svg></x-slot:icon>
                        Log Audit Keamanan
                    </x-sidebar-link>
                </div>
            </div>
        @endif
    </nav>
</aside>
<div id="sidebar-backdrop" data-sidebar-close class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>
