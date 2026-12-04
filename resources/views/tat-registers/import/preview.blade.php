@extends('layouts.app')

@section('title', 'Pratinjau Import | Portal TAT')

@section('content')
@php($rows = $payload['rows'] ?? [])
<x-page-header title="Pratinjau Import Excel" description="Semua baris lolos validasi. Periksa seluruh bagian A–G untuk setiap data sebelum menyimpan." />

<x-alert type="warning" class="mb-6">
    <p class="font-semibold">Konfirmasi diperlukan.</p>
    <p class="mt-1">Import akan menyimpan {{ count($rows) }} data sebagai Final untuk {{ $payload['bnnk_name'] }}. Jika ada satu baris yang gagal, seluruh data batal disimpan.</p>
</x-alert>

<x-card title="Ringkasan Import" description="Pratinjau ini hanya berlaku sementara dan hanya untuk akun Anda. Data belum disimpan sampai Anda menekan Konfirmasi Import.">
    <dl class="grid gap-4 text-sm sm:grid-cols-3">
        <div><dt class="text-slate-500">BNNK Tujuan</dt><dd class="mt-1 font-semibold text-slate-800">{{ $payload['bnnk_name'] }}</dd></div>
        <div><dt class="text-slate-500">Jumlah Data</dt><dd class="mt-1 font-semibold text-slate-800">{{ count($rows) }} baris</dd></div>
        <div><dt class="text-slate-500">Status</dt><dd class="mt-1"><x-badge status="final" label="Final" /></dd></div>
    </dl>
</x-card>

<div class="mt-6 space-y-4">
    <p class="text-sm text-slate-600">Buka setiap data untuk memeriksa detail lengkap bagian A–G. Untuk memperbaiki isian, batalkan pratinjau dan unggah ulang file yang sudah diperbaiki.</p>
    @foreach($rows as $row)
        <details class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs" @if($loop->first) open @endif>
            <summary class="cursor-pointer break-words px-4 py-4 text-sm font-semibold text-slate-900 focus-visible:outline-2 focus-visible:outline-bnn-500 sm:px-6">
                Baris Excel {{ $row['excel_row'] }} | {{ $row['register']['nama'] ?? 'Belum diisi' }}
                <span class="mt-1 block break-words font-normal text-slate-500">No Register: {{ $row['register']['no_register'] ?? 'Belum diisi' }}</span>
            </summary>
            @include('tat-registers.import.partials.record-preview', ['row' => $row])
        </details>
    @endforeach
</div>

<div class="sticky bottom-4 mt-6 flex flex-wrap items-center justify-end gap-3 rounded-xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
    <form method="POST" action="{{ route('tat-registers.import.cancel', $token) }}">@csrf<x-button type="submit" variant="secondary">Batal</x-button></form>
    <form method="POST" action="{{ route('tat-registers.import.confirm', $token) }}">@csrf<x-button type="submit">Konfirmasi Import</x-button></form>
</div>
@endsection
