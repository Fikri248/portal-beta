@extends('layouts.app')
@section('title', ($pageTitle ?? 'Register TAT').' | Portal TAT BNNP Jawa Timur')
@section('content')

{{-- Header Halaman --}}
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div class="min-w-0 flex-1">
        <p class="text-xs font-medium text-slate-500">
            {{ auth()->user()->bnnk?->name ?? 'BNNP Jawa Timur' }}
        </p>
        <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            {{ $pageTitle ?? 'Data Register TAT' }}
        </h1>
        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-500">
            {{ $pageDescription ?? 'Daftar berkas Tim Asesmen Terpadu berstatus Final dan telah sah dilaporkan.' }}
        </p>
    </div>
    <div class="flex shrink-0 flex-wrap items-center justify-end gap-2.5 self-end sm:ml-auto sm:self-auto sm:flex-nowrap">
        <a href="{{ route('tat-registers.search') }}"
           class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50"
           style="border: 1px solid #cbd5e1; border-radius: 0.5rem; text-decoration: none;">
            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="6.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4.5 4.5"/></svg>
            Cari Riwayat TAT
        </a>
        <a href="{{ route('tat-registers.create') }}"
           class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg px-4 text-sm font-semibold text-white shadow-xs transition hover:opacity-90"
           style="background-color: #0984E2; border-radius: 0.5rem; text-decoration: none;">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5v14"/></svg>
            Registrasi Baru
        </a>
    </div>
</div>

{{-- Sub-Navigasi Tab Kategori Berkas --}}
<div class="mb-5 border-b border-slate-200" style="border-bottom: 1px solid #e2e8f0;">
    <nav class="register-tabs" aria-label="Kategori Berkas">
        <a href="{{ route('tat-registers.index') }}"
           @if(request()->routeIs('tat-registers.index')) aria-current="page" @endif>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            <span>Berkas Final (Sah)</span>
        </a>
        <a href="{{ route('tat-registers.drafts') }}"
           @if(request()->routeIs('tat-registers.drafts')) aria-current="page" style="color: #b45309; border-bottom-color: #f59e0b;" @endif>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>Draft Belum Lengkap</span>
        </a>
        <a href="{{ route('tat-registers.archive') }}"
           @if(request()->routeIs('tat-registers.archive')) aria-current="page" @endif>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/></svg>
            <span>Arsip Data</span>
        </a>
    </nav>
</div>

@if($records->count())
    <x-table minWidth="1120px" :stickyFirst="true" :stickyLast="false" adaptive>
        <x-slot:colgroup>
            <colgroup>
                <col style="width: 18%">
                <col style="width: 21%">
                <col style="width: 18%">
                <col style="width: 13%">
                <col style="width: 12%">
                <col style="width: 18%">
            </colgroup>
        </x-slot:colgroup>
        <x-slot:head>
            <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">No Register</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Nama & NIK Klien</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Satuan Kerja BNNK</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Tanggal Pelaksanaan</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Status</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Tindakan</th>
            </tr>
        </x-slot:head>

        @foreach($records as $record)
            <tr class="align-top transition-colors hover:bg-slate-50" style="border-bottom: 1px solid #f1f5f9;">
                <td class="table-cell whitespace-nowrap px-5 py-4 font-bold text-slate-900" style="color: #0f172a;">
                    {{ $record->no_register ?? 'Belum diisi' }}
                    @if($record->no_bln)
                        <div class="mt-0.5 text-xs font-medium text-slate-400">BLN: {{ $record->no_bln }}</div>
                    @endif
                </td>
                <td class="table-cell px-5 py-4 text-slate-800">
                    <span class="text-sm font-bold text-slate-900">{{ $record->nama ?? 'Belum diisi' }}</span>
                    <div class="mt-0.5 font-mono text-xs text-slate-500">{{ $record->nik ?? 'NIK belum tersedia' }}</div>
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                    <span class="font-medium">{{ $record->bnnk->name }}</span>
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-center text-sm text-slate-600">
                    {{ $record->tanggal_pelaksanaan?->translatedFormat('d M Y') ?? 'Belum diisi' }}
                </td>
                <td class="table-cell px-5 py-4 text-center">
                    <x-badge :status="$record->status->value" :label="$record->status?->label() ?? 'Belum diisi'" />
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-center">
                    <div class="flex flex-wrap items-center justify-center gap-1.5">
                        <x-table.action :href="route('tat-registers.show', $record)">Detail</x-table.action>
                        <x-table.action :href="route('tat-registers.edit', $record)">Edit</x-table.action>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <x-pagination-per-page :value="$perPage ?? 25" />
        <div class="table-pagination-links ml-auto flex max-w-full items-center justify-end">
            {{ $records->links() }}
        </div>
    </div>
@else
    <x-empty-state title="Belum Ada Register TAT" description="Belum ada data berkas yang tercatat pada kategori ini.">
        <x-slot:action>
            <a href="{{ route('tat-registers.create') }}"
               class="inline-flex h-10 items-center justify-center gap-2 rounded-lg px-4 text-sm font-semibold text-white shadow-xs transition hover:opacity-90"
               style="background-color: #0984E2; border-radius: 0.5rem; text-decoration: none;">
                Tambah Registrasi Baru
            </a>
        </x-slot:action>
    </x-empty-state>
@endif

@endsection
