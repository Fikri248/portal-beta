@extends('layouts.app')

@section('title', 'Detail Log Audit | Portal TAT')

@section('content')
<x-page-header title="Detail Log Audit" description="Rincian teknis dan perubahan data dari satu aktivitas." />

<div class="mb-5 flex items-center justify-between gap-3">
    <a href="{{ route('audit-logs.index') }}" class="inline-flex h-10 items-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali ke Log Audit</a>
</div>

<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <x-card title="Ringkasan Aktivitas">
            <dl class="grid gap-5 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold text-slate-500">Waktu</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ \App\Support\ApplicationDateTime::format($auditLog->created_at, 'd/m/Y H:i:s') }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">Aktivitas</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $auditLog->actionLabel() }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">Pelaku</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $auditLog->user?->name ?? 'System' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">Email</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->user?->email ?? 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">Role</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->user?->role?->label() ?? 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">BNNK</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->bnnk?->name ?? 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">Entitas</dt><dd class="mt-1 text-sm text-slate-700">{{ match($auditLog->entity_type) { 'TatRegister' => 'Register TAT', 'User' => 'User', default => $auditLog->entity_type ?? 'Belum diisi' } }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">ID Referensi</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->entity_id ?? 'Belum diisi' }}</dd></div>
                @if($auditLog->description)<div class="sm:col-span-2"><dt class="text-xs font-semibold text-slate-500">Catatan</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->description }}</dd></div>@endif
            </dl>
        </x-card>

        <x-card title="Perubahan" description="Hanya kolom data yang berubah yang ditampilkan.">
            @if($changes)
                <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Tabel perubahan (geser horizontal untuk melihat seluruh kolom)">
                    <table class="responsive-table w-full divide-y divide-slate-200" style="--table-min-width: 560px">
                        <thead><tr><th class="px-3 py-3 text-left text-xs font-semibold text-slate-600">Kolom</th><th class="px-3 py-3 text-left text-xs font-semibold text-slate-600">Sebelum</th><th class="px-3 py-3 text-left text-xs font-semibold text-slate-600">Sesudah</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($changes as $change)
                                <tr><td class="px-3 py-3 text-sm font-semibold text-slate-800">{{ $change['label'] }}</td><td class="px-3 py-3 text-sm text-slate-600">{{ $change['old'] }}</td><td class="px-3 py-3 text-sm text-slate-800">{{ $change['new'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-slate-500">Tidak ada perubahan data pada aktivitas ini.</p>
            @endif
        </x-card>
    </div>

    <div class="space-y-6">
        <x-card title="Metadata Teknis">
            @if($metadata)
                <dl class="space-y-4">
                    @foreach($metadata as $item)
                        <div><dt class="text-xs font-semibold text-slate-500">{{ $item['label'] }}</dt><dd class="mt-1 break-words text-sm text-slate-700">{{ $item['value'] }}</dd></div>
                    @endforeach
                </dl>
            @else
                <p class="text-sm text-slate-500">Tidak ada metadata tambahan.</p>
            @endif
        </x-card>

        <x-card title="Konteks Permintaan">
            <dl class="space-y-4">
                <div><dt class="text-xs font-semibold text-slate-500">Alamat IP</dt><dd class="mt-1 text-sm text-slate-700">{{ $auditLog->ip_address ?? 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-500">User-Agent</dt><dd class="mt-1 break-words text-sm text-slate-700">{{ $auditLog->user_agent ?? 'Belum diisi' }}</dd></div>
            </dl>
        </x-card>
    </div>
</div>
@endsection
