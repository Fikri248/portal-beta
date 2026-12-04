@extends('layouts.app')

@section('title', 'Detail Register TAT | Portal TAT')

@section('content')
<x-page-header title="Detail Register TAT" description="Informasi lengkap Register TAT dan data narkotika terkait.">
    <x-slot:actions>
        <div class="flex flex-wrap items-center justify-end gap-2 sm:flex-nowrap">
            <a href="{{ route('tat-registers.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
            <a href="{{ route('tat-registers.edit', $tatRegister) }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-lg px-4 text-sm font-semibold text-white hover:opacity-90 transition" style="background-color: #0984E2; border-radius: 0.5rem; text-decoration: none;">Edit</a>
            <form method="POST" action="{{ route('tat-registers.destroy', $tatRegister) }}" class="inline" data-archive-form>
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit" data-archive-trigger disabled>Arsipkan</x-button>
            </form>
        </div>
    </x-slot:actions>
</x-page-header>

<div class="mb-6 flex flex-wrap items-center gap-3">
    <x-badge :status="$tatRegister->status->value" :label="$tatRegister->status?->label() ?? 'Belum diisi'" />
    <span class="text-sm text-slate-500">{{ $tatRegister->bnnk->name }}</span>
    <span class="text-sm text-slate-300">/</span>
    <span class="text-sm text-slate-500">No Register: {{ $tatRegister->no_register ?? 'Belum diisi' }}</span>
</div>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
    <x-card title="Data Pengajuan">
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach(['no' => 'NO', 'no_bln' => 'NO/BLN', 'asal_pengajuan' => 'Asal Pengajuan', 'tanggal_surat' => 'Tanggal Surat', 'tanggal_berkas_diterima' => 'Tanggal Berkas Diterima', 'tanggal_pelaksanaan' => 'Tanggal Pelaksanaan', 'no_surat_pengajuan' => 'No Surat Pengajuan', 'no_lkn_lp_li' => 'No LKN/LP/LI', 'tanggal_penangkapan' => 'Tanggal Penangkapan'] as $field => $label)
                <div>
                    <dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-slate-800">{{ str_contains($field, 'tanggal') ? ($tatRegister->$field?->translatedFormat('d M Y') ?? 'Belum diisi') : ($tatRegister->$field ?? 'Belum diisi') }}</dd>
                </div>
            @endforeach
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold text-slate-500">Pasal yang Disangkakan</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-800">{{ $tatRegister->pasal_yang_disangkakan ?? 'Belum diisi' }}</dd>
            </div>
        </dl>
    </x-card>

    <x-card title="Identitas Klien">
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach(['nama' => 'Nama', 'tempat_lahir' => 'Tempat Lahir', 'tanggal_lahir' => 'Tanggal Lahir', 'jenis_kelamin' => 'Jenis Kelamin', 'usia' => 'Usia', 'pendidikan' => 'Pendidikan', 'pekerjaan' => 'Pekerjaan', 'no_handphone' => 'No Handphone', 'nik' => 'NIK'] as $field => $label)
                <div>
                    <dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-slate-800">{{ $field === 'tanggal_lahir' ? ($tatRegister->$field?->translatedFormat('d M Y') ?? 'Belum diisi') : ($field === 'jenis_kelamin' ? ($tatRegister->$field?->label() ?? 'Belum diisi') : ($tatRegister->$field ?? 'Belum diisi')) }}</dd>
                </div>
            @endforeach
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold text-slate-500">Alamat KTP</dt>
                <dd class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $tatRegister->alamat_ktp ?? 'Belum diisi' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold text-slate-500">Alamat Domisili</dt>
                <dd class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $tatRegister->alamat_domisili ?? 'Belum diisi' }}</dd>
            </div>
        </dl>
    </x-card>
</div>

<div class="mt-6">
    <x-card title="Data Narkotika / Barang Bukti">
        @if($tatRegister->narcotics->count())
            <x-table minWidth="0" :stickyLast="false">
                <x-slot:head>
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500">Jenis</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500">Jumlah</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500">Satuan</th>
                    </tr>
                </x-slot:head>
                @foreach($tatRegister->narcotics as $item)
                    <tr>
                        <td class="px-5 py-4 text-sm text-slate-800">{{ $item->narcoticType->name }}</td>
                        <td class="px-5 py-4 text-sm text-slate-600">{{ $item->jumlah ?? 'Belum diisi' }}</td>
                        <td class="px-5 py-4 text-sm text-slate-600">{{ $item->unit?->name ?? 'Belum diisi' }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="Tidak ada barang bukti fisik" description="Register ini tidak memiliki entri narkotika." />
        @endif
    </x-card>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
    <x-card title="Hasil Asesmen">
        <dl class="space-y-5">
            <div><dt class="text-xs font-semibold text-slate-500">Hasil Asesmen Hukum</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $tatRegister->hasil_asesmen_hukum ?? 'Belum diisi' }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Hasil Asesmen Medis</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $tatRegister->hasil_asesmen_medis ?? 'Belum diisi' }}</dd></div>
        </dl>
    </x-card>
    <x-card title="Rekomendasi & Tindak Lanjut">
        <dl class="space-y-5">
            <div><dt class="text-xs font-semibold text-slate-500">Rekomendasi TAT</dt><dd class="mt-1 text-sm text-slate-700">{{ $tatRegister->rekomendasi_tat?->label() ?? 'Belum diisi' }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Pelaksanaan</dt><dd class="mt-1 text-sm text-slate-700">{{ $tatRegister->pelaksanaan_rekomendasi?->label() ?? 'Belum diisi' }}</dd></div>
            <div><dt class="text-xs font-semibold text-slate-500">Hasil Rekomendasi TAT</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $tatRegister->hasil_rekom_tat ?? 'Belum diisi' }}</dd></div>
        </dl>
    </x-card>
</div>

<div class="mt-6">
    <x-card title="Foto & Keterangan">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold text-slate-500">Foto Klien</dt>
                <dd class="mt-1">
                    @if($photoAvailable)
                        <a href="{{ route('tat-registers.photo', $tatRegister) }}" class="inline-block" aria-label="Buka foto klien">
                            <img src="{{ route('tat-registers.photo', $tatRegister) }}" alt="Foto klien {{ $tatRegister->nama ?? '' }}" class="max-h-72 max-w-full rounded-xl border border-slate-200 bg-slate-50 object-contain" />
                        </a>
                    @else
                        <span class="text-sm text-slate-500">Belum ada foto</span>
                    @endif
                </dd>
            </div>
            <div><dt class="text-xs font-semibold text-slate-500">Keterangan</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $tatRegister->keterangan ?? 'Belum diisi' }}</dd></div>
        </dl>
    </x-card>
</div>
<noscript><p class="mt-4 text-sm text-red-600">Aktifkan JavaScript untuk mengonfirmasi pengarsipan data.</p></noscript>
<dialog data-archive-dialog aria-labelledby="archive-title" aria-describedby="archive-description" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-6 text-slate-800 shadow-xl backdrop:bg-slate-900/50">
    <h2 id="archive-title" class="text-lg font-bold text-slate-900">Arsipkan Data TAT?</h2>
    <p id="archive-description" class="mt-2 text-sm leading-relaxed text-slate-600">Data ini akan dipindahkan dari daftar register aktif ke Arsip Data. Data tidak dihapus permanen dan dapat dipulihkan kembali sesuai kewenangan.</p>
    <dl class="mt-4 space-y-3 rounded-lg bg-slate-50 p-4 text-sm">
        <div><dt class="text-slate-500">Nama Klien</dt><dd class="mt-1 break-words font-semibold">{{ $tatRegister->nama ?? 'Belum diisi' }}</dd></div>
        <div><dt class="text-slate-500">No Register</dt><dd class="mt-1 break-words font-semibold">{{ $tatRegister->no_register ?? 'Belum diisi' }}</dd></div>
    </dl>
    <div class="mt-6 flex flex-wrap justify-end gap-3">
        <button type="button" data-archive-cancel autofocus class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
        <button type="button" data-archive-confirm class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 disabled:opacity-50">Ya, Arsipkan Data</button>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('[data-archive-form]');
        const dialog = document.querySelector('[data-archive-dialog]');
        if (!form || !dialog || typeof dialog.showModal !== 'function') return;
        const confirm = dialog.querySelector('[data-archive-confirm]');
        let submitting = false;

        form.addEventListener('submit', event => {
            event.preventDefault();
            if (!submitting) dialog.showModal();
        });
        form.querySelector('[data-archive-trigger]').disabled = false;
        dialog.querySelector('[data-archive-cancel]').addEventListener('click', () => dialog.close());
        confirm.addEventListener('click', () => {
            if (!dialog.open || submitting) return;
            submitting = true;
            confirm.disabled = true;
            confirm.textContent = 'Mengarsipkan…';
            HTMLFormElement.prototype.submit.call(form);
        });
    });
</script>
@endpush
