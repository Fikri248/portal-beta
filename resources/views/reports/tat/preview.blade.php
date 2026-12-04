@extends('layouts.app')

@section('title', 'Preview Ekspor '.($format === 'excel' ? 'Excel' : 'PDF').' | Portal TAT')

@section('content')
    @php($formatLabel = $format === 'excel' ? 'Excel' : 'PDF')
    <x-page-header :title="'Preview Ekspor '.$formatLabel" description="Periksa isi laporan sebelum mengunduh. Hanya data Final aktif sesuai filter dan hak akses Anda yang disertakan." />

    <x-alert type="info" class="mb-6">
        File belum diunduh. Preview mencakup seluruh {{ number_format($total, 0, ',', '.') }} data hasil filter, bukan hanya halaman tabel sebelumnya.
    </x-alert>

    <x-card title="Filter Ekspor" description="Filter yang digunakan sama dengan laporan yang Anda buka.">
        <dl class="grid min-w-0 gap-4 text-sm sm:grid-cols-2 xl:grid-cols-3">
            @foreach(['period' => 'Periode Pelaksanaan', 'bnnk' => 'BNNK', 'recommendation' => 'Rekomendasi', 'execution' => 'Pelaksanaan', 'narcotic_type' => 'Jenis Narkotika', 'search' => 'Nama / No Register'] as $key => $label)
                <div class="min-w-0"><dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt><dd class="mt-1 break-words text-slate-800">{{ $metadata[$key] }}</dd></div>
            @endforeach
        </dl>
    </x-card>

    <section class="mt-6 min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs" aria-labelledby="export-content-title">
        <div class="border-b border-slate-200 p-4 sm:p-6">
            <h2 id="export-content-title" class="text-base font-semibold text-slate-900">Isi Laporan {{ $formatLabel }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                @if($format === 'excel')
                    Semua {{ count($headers) }} kolom ditampilkan sebagai detail per data tanpa geser ke samping. Nilai dan urutannya sama dengan file Excel. File unduhan tetap berbentuk tabel.
                @else
                    Isi menyesuaikan lebar layar tanpa geser ke samping. Pada layar kecil, data ditampilkan sebagai kartu. File unduhan tetap menggunakan tabel A4 landscape.
                @endif
            </p>
        </div>
        @if($format === 'excel')
            <div class="min-w-0 space-y-4 bg-slate-50 p-4 sm:p-6" role="region" aria-label="Preview isi Excel responsif">
                @forelse($rows as $row)
                    <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 sm:p-5" aria-labelledby="excel-record-{{ $loop->iteration }}">
                        <h3 id="excel-record-{{ $loop->iteration }}" class="mb-4 font-semibold text-slate-900">Data {{ $loop->iteration }}</h3>
                        <dl class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach($headers as $index => $header)
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold text-slate-500" style="overflow-wrap: anywhere;">{{ $header }}</dt>
                                    <dd class="mt-1 whitespace-pre-wrap text-sm text-slate-800" style="overflow-wrap: anywhere;">{{ $row[$index] ?? 'Belum diisi' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </article>
                @empty
                    <p class="py-4 text-sm text-slate-600">Tidak ada data laporan sesuai filter.</p>
                @endforelse
            </div>
        @else
            <div class="min-w-0 bg-slate-100 p-3" role="region" aria-label="Preview isi PDF responsif">
                <iframe title="Preview isi laporan PDF" sandbox srcdoc="{{ $pdfHtml }}" class="block h-[65vh] min-h-96 w-full min-w-0 border-0 bg-white"></iframe>
            </div>
        @endif
    </section>

    <div class="sticky bottom-4 mt-6 flex flex-wrap items-center justify-end gap-3 rounded-xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
        <a href="{{ route('reports.tat.index', $filters) }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali ke Laporan</a>
        <a href="{{ route('reports.tat.export.'.$format, $filters) }}" class="inline-flex h-10 items-center justify-center rounded-lg bg-bnn-600 px-4 text-sm font-semibold text-white hover:bg-bnn-700">Unduh {{ $formatLabel }}</a>
    </div>
@endsection
