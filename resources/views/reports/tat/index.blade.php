@extends('layouts.app')

@section('title', 'Laporan Register TAT | Portal TAT')

@section('content')
    @php($exportQuery = request()->except('page'))

    <x-page-header title="Laporan Register TAT" description="Rekap register berstatus Final menurut tanggal pelaksanaan. Draft dan data arsip tidak ikut dihitung.">
        <x-slot:actions>
            <div class="flex flex-wrap items-center justify-end gap-2 sm:flex-nowrap">
                <a href="{{ route('reports.tat.preview', [...$exportQuery, 'format' => 'excel']) }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-lg border border-emerald-200 bg-emerald-50 px-4 text-sm font-semibold text-emerald-700 hover:bg-emerald-100" style="text-decoration: none;">Ekspor Excel</a>
                <a href="{{ route('reports.tat.preview', [...$exportQuery, 'format' => 'pdf']) }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-lg px-4 text-sm font-semibold text-white transition hover:opacity-90" style="background-color: #0984E2; border-radius: 0.5rem; text-decoration: none;">Ekspor PDF</a>
            </div>
        </x-slot:actions>
    </x-page-header>

    <x-card title="Filter Laporan" description="Periode laporan dihitung dari tanggal pelaksanaan.">
        <form method="GET" action="{{ route('reports.tat.index') }}" class="space-y-5">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <x-form.input name="start_date" label="Tanggal Mulai" type="date" :value="$filters['start_date'] ?? ''" />
                <x-form.input name="end_date" label="Tanggal Selesai" type="date" :value="$filters['end_date'] ?? ''" />
                @if(auth()->user()->isBnnp())
                    <x-form.select name="bnnk_id" label="BNNK" :options="$bnnks->pluck('name', 'id')->all()" :value="$filters['bnnk_id'] ?? ''" placeholder="Semua BNNK" />
                @endif
                <x-form.select name="recommendation" label="Rekomendasi" :options="$recommendationOptions" :value="$filters['recommendation'] ?? ''" placeholder="Semua rekomendasi" />
                <x-form.select name="execution" label="Pelaksanaan" :options="$executionOptions" :value="$filters['execution'] ?? ''" placeholder="Semua pelaksanaan" />
                <x-form.select name="narcotic_type_id" label="Jenis Narkotika" :options="$narcoticTypes->pluck('name', 'id')->all()" :value="$filters['narcotic_type_id'] ?? ''" placeholder="Semua jenis narkotika" />
                <x-form.input name="search" label="Nama / No Register" :value="$filters['search'] ?? ''" placeholder="Ketik nama atau nomor register" />
            </div>
            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('reports.tat.index') }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50" style="text-decoration: none;">Reset</a>
                <x-button type="submit">Terapkan Filter</x-button>
            </div>
        </form>
    </x-card>

    @php($recommendationCards = [
        ['label' => 'Total Data', 'value' => $summary['total'], 'color' => '#0984E2'],
        ['label' => 'Rawat Jalan', 'value' => $summary['recommendations'][\App\Enums\TatRecommendation::RawatJalan->value], 'color' => '#16a34a'],
        ['label' => 'Rawat Inap', 'value' => $summary['recommendations'][\App\Enums\TatRecommendation::RawatInap->value], 'color' => '#0284c7'],
        ['label' => 'Rehab Lapas/Rutan', 'value' => $summary['recommendations'][\App\Enums\TatRecommendation::RehabLapasRutan->value], 'color' => '#d97706'],
        ['label' => 'Tidak Rehab', 'value' => $summary['recommendations'][\App\Enums\TatRecommendation::TidakRehab->value], 'color' => '#64748b'],
    ])
    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <dl class="kpi-strip">
            @foreach($recommendationCards as $card)
                <div class="kpi-cell">
                    <dt class="flex items-center justify-center gap-2 text-center text-sm font-medium text-slate-600">
                        <span class="inline-block h-2.5 w-2.5 shrink-0 rounded-sm" style="background-color: {{ $card['color'] }}; width: 10px; height: 10px; border-radius: 2px;"></span>
                        <span>{{ $card['label'] }}</span>
                    </dt>
                    <dd class="mt-2 text-center text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl" style="font-variant-numeric: tabular-nums; line-height: 1.1;">{{ number_format((int) $card['value'], 0, ',', '.') }}</dd>
                </div>
            @endforeach
        </dl>
        <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 bg-slate-50/70 px-5 py-3 text-xs text-slate-600">
            <span class="font-medium text-slate-500">Pelaksanaan Rekomendasi:</span>
            <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Dilaksanakan: {{ number_format((int) $summary['executions'][\App\Enums\RecommendationExecution::Dilaksanakan->value]) }}
            </span>
            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                Tidak Dilaksanakan: {{ number_format((int) $summary['executions'][\App\Enums\RecommendationExecution::TidakDilaksanakan->value]) }}
            </span>
        </div>
    </section>

    <div class="mt-6">
        @if($records->count())
            <x-table minWidth="1120px" :stickyFirst="true" :stickyLast="false" adaptive>
                <x-slot:colgroup>
                    <colgroup>
                        @if(auth()->user()->isBnnp())
                            <col style="width: 6.5%">
                            <col style="width: 10%">
                            <col style="width: 11.5%">
                            <col style="width: 10.5%">
                            <col style="width: 10.5%">
                            <col style="width: 15%">
                            <col style="width: 10%">
                            <col style="width: 13%">
                            <col style="width: 13%">
                        @else
                            <col style="width: 7%">
                            <col style="width: 12%">
                            <col style="width: 13%">
                            <col style="width: 11%">
                            <col style="width: 15.5%">
                            <col style="width: 11.5%">
                            <col style="width: 13%">
                            <col style="width: 17%">
                        @endif
                    </colgroup>
                </x-slot:colgroup>
                <x-slot:head>
                    <tr>
                        <th class="table-head whitespace-nowrap px-5 py-3 text-center font-semibold text-slate-600">No. BLN</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">No Register</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Nama</th>
                        @if(auth()->user()->isBnnp())
                            <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">BNNK</th>
                        @endif
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Tanggal Pelaksanaan</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Jenis Narkotika</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Rekomendasi</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Pelaksanaan</th>
                        <th class="table-head px-5 py-3 text-center font-semibold text-slate-600">Hasil Rekom TAT</th>
                    </tr>
                </x-slot:head>
                @foreach($records as $record)
                    <tr class="align-top hover:bg-slate-50">
                        <td class="table-cell whitespace-nowrap px-5 py-4 text-center text-slate-600">{{ $record->no_bln ?? 'Belum diisi' }}</td>
                        <td class="table-cell whitespace-nowrap px-5 py-4 font-semibold text-slate-800"><a href="{{ route('tat-registers.show', $record) }}" class="hover:underline">{{ $record->no_register ?? 'Belum diisi' }}</a></td>
                        <td class="table-cell px-5 py-4 text-slate-700">
                            <span class="font-medium text-slate-900">{{ $record->nama ?? 'Belum diisi' }}</span>
                            <div class="table-sub mt-0.5 font-mono text-slate-400">{{ $record->nik ?? 'NIK belum tersedia' }}</div>
                        </td>
                        @if(auth()->user()->isBnnp())
                            <td class="table-cell whitespace-nowrap px-5 py-4 text-slate-600">{{ $record->bnnk->name }}</td>
                        @endif
                        <td class="table-cell whitespace-nowrap px-5 py-4 text-slate-600">{{ $record->tanggal_pelaksanaan?->translatedFormat('d M Y') ?? 'Belum diisi' }}</td>
                        <td class="table-cell px-5 py-4 text-slate-600">
                            @if($record->narcotics->isEmpty())
                                <span class="text-slate-400">Belum diisi</span>
                            @else
                                <div class="space-y-1">
                                    @foreach($record->narcotics as $narcotic)
                                        <div>
                                            <div>{{ $narcotic->narcoticType?->name ?? 'Belum diisi' }}</div>
                                            @if($narcotic->jumlah !== null)
                                                <div class="table-sub mt-0.5 text-slate-400">({{ number_format((float) $narcotic->jumlah, 3, '.', '') }} {{ $narcotic->unit?->name ?? '' }})</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="table-cell px-5 py-4 text-slate-600">{{ $record->rekomendasi_tat?->label() ?? 'Belum diisi' }}</td>
                        <td class="table-cell px-5 py-4 text-slate-600">{{ $record->pelaksanaan_rekomendasi?->label() ?? 'Belum diisi' }}</td>
                        <td class="table-cell px-5 py-4 leading-relaxed text-slate-600">{{ $record->hasil_rekom_tat ?? 'Belum diisi' }}</td>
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
            <x-empty-state title="Tidak ada data laporan" description="Tidak ditemukan data Register TAT sesuai filter yang dipilih." />
        @endif
    </div>
@endsection
