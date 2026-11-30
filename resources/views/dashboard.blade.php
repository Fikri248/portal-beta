@extends('layouts.app')
@section('title', 'Dashboard — Portal TAT BNNP Jawa Timur')
@section('content')
@php
    $kpi = $charts['kpi'];
    $unitName = $user->bnnk?->name ?? 'BNNP Jawa Timur';
@endphp

{{-- Kop halaman: identitas unit kerja dan tindakan utama --}}
<div class="mb-6 overflow-hidden rounded-xl"
     style="background-color: #0c1a30; border-bottom: 4px solid #fccf00; border-radius: 0.75rem; color: #ffffff;">
    <div class="flex flex-col gap-6 p-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo-bnn.png') }}" alt="Logo BNN" class="h-14 w-14 shrink-0 rounded-full object-cover"
                 style="width: 3.5rem; height: 3.5rem; border-radius: 9999px; box-shadow: 0 0 0 3px rgba(252, 207, 0, 0.35);">
            <div class="min-w-0">
                <p class="text-sm text-slate-300" style="color: #cbd5e1;">
                    {{ $unitName }}, masuk sebagai {{ $user->role->label() }}
                </p>
                <h1 class="mt-1 text-xl font-bold text-white sm:text-2xl" style="font-weight: 700; line-height: 1.3;">
                    Register Tim Asesmen Terpadu
                </h1>
                <p class="mt-1.5 max-w-2xl text-sm text-slate-300" style="color: #cbd5e1; line-height: 1.6;">
                    {{ $user->isBnnp()
                        ? 'Rekap register TAT dari 18 BNNK kabupaten/kota se-Jawa Timur.'
                        : 'Pencatatan dan pelaporan register TAT unit kerja Anda.' }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('tat-registers.create') }}"
               class="inline-flex h-10 items-center gap-2 rounded-lg px-4 text-sm font-semibold transition hover:opacity-90"
               style="background-color: #fccf00; color: #0c1a30; border-radius: 0.5rem; text-decoration: none;">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5v14"/></svg>
                Registrasi Baru
            </a>
            <a href="{{ route('reports.tat.index') }}"
               class="inline-flex h-10 items-center gap-2 rounded-lg px-4 text-sm font-semibold text-white transition hover:bg-white/10"
               style="border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 0.5rem; text-decoration: none;">
                Lihat Laporan
            </a>
        </div>
    </div>
</div>

{{-- Ringkasan angka: satu panel, kolom dipisah garis --}}
<section class="mb-6 rounded-xl border border-slate-200 bg-white" style="border: 1px solid #e2e8f0; border-radius: 0.75rem; background: #ffffff;">
    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-slate-100 px-6 py-4" style="border-bottom: 1px solid #f1f5f9;">
        <h2 class="text-base font-semibold text-slate-900">Ringkasan register</h2>
        <p class="text-sm text-slate-500">Per {{ now()->translatedFormat('d F Y') }}</p>
    </div>
    <dl class="kpi-strip">
        @php
            $cells = [
                ['label' => 'Total register', 'value' => $kpi[0]['value'], 'note' => 'Final dan draft yang masih aktif', 'tick' => '#0c1a30', 'href' => route('tat-registers.index')],
                ['label' => 'Final', 'value' => $kpi[1]['value'], 'note' => 'Sudah lengkap, masuk laporan', 'tick' => '#0984E2', 'href' => route('tat-registers.index')],
                ['label' => 'Draft', 'value' => $kpi[2]['value'], 'note' => 'Masih perlu dilengkapi', 'tick' => '#eda100', 'href' => route('tat-registers.drafts')],
                ['label' => 'Arsip', 'value' => $kpi[3]['value'], 'note' => 'Disimpan, tidak dihitung', 'tick' => '#94a3b8', 'href' => route('tat-registers.archive')],
                ['label' => 'Bulan ini', 'value' => $kpi[4]['value'], 'note' => 'Pelaksanaan '.$kpi[4]['hint'], 'tick' => '#1baf7a', 'href' => null],
            ];
        @endphp
        @foreach($cells as $cell)
            <div class="kpi-cell">
                <dt class="flex items-center gap-2 text-sm font-medium text-slate-600">
                    <span class="inline-block h-2.5 w-2.5 rounded-sm" style="background-color: {{ $cell['tick'] }}; width: 10px; height: 10px; border-radius: 2px;"></span>
                    {{ $cell['label'] }}
                </dt>
                <dd class="mt-2 text-3xl font-bold text-slate-900" style="font-weight: 700; font-variant-numeric: tabular-nums; line-height: 1.1;">
                    {{ number_format($cell['value'], 0, ',', '.') }}
                </dd>
                <dd class="mt-2 text-sm text-slate-500" style="line-height: 1.45;">
                    @if($cell['href'])
                        <a href="{{ $cell['href'] }}" class="hover:text-slate-800 hover:underline" style="text-decoration: none; color: inherit;">{{ $cell['note'] }}</a>
                    @else
                        {{ $cell['note'] }}
                    @endif
                </dd>
            </div>
        @endforeach
    </dl>
</section>

{{-- Pintasan kerja --}}
<nav class="mb-8 grid grid-cols-1 overflow-hidden rounded-xl border border-slate-200 bg-white sm:grid-cols-2 xl:grid-cols-4 shortcut-grid"
     style="border: 1px solid #e2e8f0; border-radius: 0.75rem; background: #ffffff;" aria-label="Pintasan">
    @php
        $shortcuts = [
            ['href' => route('tat-registers.search'), 'title' => 'Cari riwayat NIK', 'desc' => 'Cek apakah klien pernah diasesmen', 'icon' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>'],
            ['href' => route('tat-registers.drafts'), 'title' => 'Lengkapi draft', 'desc' => number_format($kpi[2]['value'], 0, ',', '.').' register belum final', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
            ['href' => route('reports.tat.index'), 'title' => 'Laporan rekapitulasi', 'desc' => 'Unduh dalam format Excel atau PDF', 'icon' => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>'],
        ];
        $shortcuts[] = $user->isBnnp()
            ? ['href' => route('audit-logs.index'), 'title' => 'Log audit', 'desc' => 'Riwayat aktivitas seluruh akun', 'icon' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M8 9h8M8 13h5"/>']
            : ['href' => route('tat-registers.import.index'), 'title' => 'Import dari Excel', 'desc' => 'Unggah banyak register sekaligus', 'icon' => '<path d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/>'];
    @endphp
    @foreach($shortcuts as $item)
        <a href="{{ $item['href'] }}" class="group flex items-start gap-3 px-5 py-4 transition hover:bg-slate-50" style="text-decoration: none;">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400 group-hover:text-bnn-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-slate-900">{{ $item['title'] }}</span>
                <span class="mt-0.5 block text-sm text-slate-500">{{ $item['desc'] }}</span>
            </span>
        </a>
    @endforeach
</nav>

{{-- Grafik --}}
<div class="mb-4">
    <h2 class="text-lg font-semibold text-slate-900">Statistik hasil asesmen</h2>
    <p class="mt-1 text-sm text-slate-500">Dihitung dari register aktif (Final dan Draft). Register yang diarsipkan hanya muncul di grafik status.</p>
</div>
</div>

{{-- Charts Section --}}
<div class="grid grid-cols-1 gap-6 xl:grid-cols-2 mb-6">
    <x-dashboard-chart
        id="chart-monthly"
        title="Pelaksanaan per bulan"
        description="Jumlah register Final dan Draft, enam bulan terakhir."
        type="bar"
        :labels="$charts['monthly']['labels']"
        :datasets="[
            ['label' => 'Final', 'data' => $charts['monthly']['final'], 'backgroundColor' => '#0984E2'],
            ['label' => 'Draft', 'data' => $charts['monthly']['draft'], 'backgroundColor' => '#f59e0b'],
        ]"
    />
    <x-dashboard-chart
        id="chart-status"
        title="Status register"
        description="Perbandingan register Final, Draft, dan Arsip."
        type="doughnut"
        :labels="$charts['status']['labels']"
        :datasets="[['data' => $charts['status']['values'], 'backgroundColor' => $charts['status']['colors']]]"
    />
</div>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-2 mb-6">
    <x-dashboard-chart
        id="chart-recommendation"
        title="Rekomendasi TAT"
        description="Rawat jalan, rawat inap, rehabilitasi di lapas/rutan, atau tidak direhabilitasi."
        type="bar"
        :labels="$charts['recommendation']['labels']"
        :datasets="[['label' => 'Jumlah Klien', 'data' => $charts['recommendation']['values'], 'backgroundColor' => $charts['recommendation']['colors']]]"
    />
    <x-dashboard-chart
        id="chart-execution"
        title="Pelaksanaan rekomendasi"
        description="Rekomendasi yang sudah dan belum dilaksanakan."
        type="doughnut"
        :labels="$charts['execution']['labels']"
        :datasets="[['data' => $charts['execution']['values'], 'backgroundColor' => $charts['execution']['colors']]]"
    />
</div>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-2 mb-6">
    <x-dashboard-chart
        id="chart-gender"
        title="Jenis kelamin klien"
        description="Klien laki-laki dan perempuan yang sudah diasesmen."
        type="doughnut"
        :labels="$charts['gender']['labels']"
        :datasets="[['data' => $charts['gender']['values'], 'backgroundColor' => $charts['gender']['colors']]]"
    />
    <x-dashboard-chart
        id="chart-narcotics"
        title="Lima jenis narkotika terbanyak"
        description="{{ $user->isBnnp() ? 'Jenis yang paling sering tercatat di seluruh Jawa Timur.' : 'Jenis yang paling sering tercatat di unit kerja Anda.' }}"
        type="bar"
        :labels="$charts['topNarcotics']['labels']"
        :datasets="[['label' => 'Jumlah register', 'data' => $charts['topNarcotics']['values'], 'backgroundColor' => '#0670C2']]"
    />
</div>

@if($user->isBnnp())
    <div class="mb-6">
        <x-dashboard-chart
            id="chart-per-bnnk"
            title="Register per BNNK"
            description="Jumlah register Final dan Draft dari tiap BNNK kabupaten/kota."
            type="bar"
            height="h-96"
            :labels="$charts['perBnnk']['labels']"
            :datasets="[
                ['label' => 'Final', 'data' => $charts['perBnnk']['final'], 'backgroundColor' => '#0984E2'],
                ['label' => 'Draft', 'data' => $charts['perBnnk']['draft'], 'backgroundColor' => '#f59e0b'],
            ]"
        />
    </div>
@endif

@endsection
