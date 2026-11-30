@extends('layouts.app')
@section('title', 'Arsip Register TAT — Portal TAT BNNP Jawa Timur')
@section('content')

{{-- Header Halaman --}}
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div class="min-w-0 flex-1">
        <p class="text-xs font-medium text-slate-500">
            {{ auth()->user()->bnnk?->name ?? 'BNNP Jawa Timur' }}
        </p>
        <h1 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Arsip Data Register TAT
        </h1>
        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-500">
            Data yang telah diarsipkan tetap tersimpan aman di pangkalan data dan dapat dipulihkan sewaktu-waktu sesuai kewenangan.
        </p>
    </div>
    <div class="flex shrink-0 flex-wrap items-center justify-end gap-2.5 self-end sm:ml-auto sm:self-auto sm:flex-nowrap">
        <a href="{{ route('tat-registers.index') }}"
           class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50"
           style="border: 1px solid #cbd5e1; border-radius: 0.5rem; text-decoration: none;">
            Kembali ke Register Aktif
        </a>
    </div>
</div>

{{-- Sub-Navigasi Tab Kategori Berkas --}}
<div class="mb-5 border-b border-slate-200" style="border-bottom: 1px solid #e2e8f0;">
    <nav class="register-tabs" aria-label="Kategori Berkas">
        <a href="{{ route('tat-registers.index') }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            <span>Berkas Final (Sah)</span>
        </a>
        <a href="{{ route('tat-registers.drafts') }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>Draft Belum Lengkap</span>
        </a>
        <a href="{{ route('tat-registers.archive') }}"
           aria-current="page"
           style="color: #1e293b; border-bottom-color: #64748b;">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/></svg>
            <span>Arsip Data</span>
        </a>
    </nav>
</div>

@if($records->count())
    <x-table minWidth="1120px" :stickyFirst="true" :stickyLast="false" adaptive>
        <x-slot:colgroup>
            <colgroup>
                <col style="width: 20%">
                <col style="width: 26%">
                <col style="width: 20%">
                <col style="width: 16%">
                <col style="width: 18%">
            </colgroup>
        </x-slot:colgroup>
        <x-slot:head>
            <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">No Register</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Nama & NIK Klien</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Satuan Kerja BNNK</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Waktu Diarsipkan</th>
                <th class="table-head px-5 py-3 text-center text-xs font-semibold text-slate-600">Tindakan</th>
            </tr>
        </x-slot:head>

        @foreach($records as $record)
            <tr class="align-top transition-colors hover:bg-slate-50" style="border-bottom: 1px solid #f1f5f9;">
                <td class="table-cell whitespace-nowrap px-5 py-4 font-bold text-slate-900" style="color: #0f172a;">
                    {{ $record->no_register ?? '—' }}
                </td>
                <td class="table-cell px-5 py-4 text-slate-800">
                    <span class="text-sm font-bold text-slate-900">{{ $record->nama ?? 'Belum diisi' }}</span>
                    <div class="mt-0.5 font-mono text-xs text-slate-500">{{ $record->nik ?? 'NIK belum tersedia' }}</div>
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                    <span class="font-medium">{{ $record->bnnk->name }}</span>
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-center text-sm text-slate-600">
                    {{ \App\Support\ApplicationDateTime::format($record->deleted_at, 'd M Y H:i') }}
                </td>
                <td class="table-cell whitespace-nowrap px-5 py-4 text-center">
                    <form method="POST" action="{{ route('tat-registers.restore', $record->id) }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            Pulihkan Data
                        </button>
                    </form>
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
    <x-empty-state title="Arsip Data Masih Kosong" description="Belum ada berkas Register TAT yang diarsipkan di pangkalan data." />
@endif
@endsection
