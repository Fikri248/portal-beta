<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Register TAT</title>
    @if($preview ?? false)<meta name="viewport" content="width=device-width, initial-scale=1">@endif
    <style>
        @page { margin: 28px 24px; }
        body { color: #0f172a; font-family: DejaVu Sans, sans-serif; font-size: 8px; }
        h1 { font-size: 15px; margin: 0; text-align: center; }
        h2 { color: #475569; font-size: 10px; margin: 4px 0 12px; text-align: center; }
        .meta { border: 1px solid #cbd5e1; margin-bottom: 12px; padding: 7px; }
        .meta table { border: 0; margin: 0; }
        .meta td { border: 0; padding: 2px 6px 2px 0; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #e2e8f0; font-size: 7px; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 4px; vertical-align: top; }
        .narcotic div { margin-bottom: 2px; }
        .muted { color: #64748b; }
    </style>
    @if($preview ?? false)
        <style>
            * { box-sizing: border-box; }
            body { margin: 0; padding: 16px; background: #fff; color-scheme: light; font-family: Arial, sans-serif; font-size: 12px; line-height: 1.5; overflow-wrap: anywhere; }
            h1 { font-size: 18px; }
            h2 { font-size: 12px; }
            table { table-layout: fixed; }
            th { font-size: 11px; }
            th, td { padding: 8px; }
            @media (max-width: 700px) {
                body { padding: 12px; }
                .meta { padding: 8px; }
                .meta table, .meta tbody, .meta tr, .meta td { display: block; width: 100%; }
                .meta tr { margin-bottom: 6px; }
                .report-table, .report-table tbody, .report-table tr, .report-table td { display: block; width: 100%; }
                .report-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
                .report-table tr { border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 12px; padding: 8px 12px; }
                .report-table td { border: 0; padding: 6px 0; }
                .report-table td[data-label]::before { content: attr(data-label); display: block; color: #64748b; font-size: 11px; font-weight: bold; margin-bottom: 2px; }
            }
        </style>
    @endif
</head>
<body>
    <h1>LAPORAN REGISTER TAT</h1>
    <h2>BNNP JAWA TIMUR</h2>
    <div class="meta">
        <table>
            <tr><td><strong>Periode</strong></td><td>{{ $metadata['period'] }}</td><td><strong>Ruang BNNK</strong></td><td>{{ $metadata['bnnk'] }}</td></tr>
            <tr><td><strong>Rekomendasi</strong></td><td>{{ $metadata['recommendation'] }}</td><td><strong>Pelaksanaan</strong></td><td>{{ $metadata['execution'] }}</td></tr>
            <tr><td><strong>Narkotika</strong></td><td>{{ $metadata['narcotic_type'] }}</td><td><strong>Dibuat</strong></td><td>{{ $metadata['generated_at'] }}</td></tr>
            @if($metadata['search'] !== 'Belum diisi')
                <tr><td><strong>Pencarian</strong></td><td colspan="3">{{ $metadata['search'] }}</td></tr>
            @endif
        </table>
    </div>
    <table class="report-table">
        <thead>
            <tr>
                <th>No</th><th>No Register</th><th>Nama</th>
                @if($showBnnk)<th>BNNK</th>@endif
                <th>Tanggal Pelaksanaan</th><th>Narkotika</th><th>Rekomendasi</th><th>Pelaksanaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $index => $record)
                <tr>
                    <td data-label="No">{{ $index + 1 }}</td>
                    <td data-label="No Register">{{ $record->no_register ?? 'Belum diisi' }}</td>
                    <td data-label="Nama">{{ $record->nama ?? 'Belum diisi' }}</td>
                    @if($showBnnk)<td data-label="BNNK">{{ $record->bnnk?->name ?? 'Belum diisi' }}</td>@endif
                    <td data-label="Tanggal Pelaksanaan">{{ $record->tanggal_pelaksanaan?->format('d/m/Y') ?? 'Belum diisi' }}</td>
                    <td data-label="Narkotika" class="narcotic">
                        @if($record->narcotics->isEmpty())
                            <span class="muted">Belum diisi</span>
                        @else
                            @foreach($record->narcotics as $narcotic)
                                <div>{{ $narcotic->narcoticType?->name ?? 'Belum diisi' }}@if($narcotic->jumlah !== null) ({{ number_format((float) $narcotic->jumlah, 3, '.', '') }} {{ $narcotic->unit?->name ?? '' }})@endif</div>
                            @endforeach
                        @endif
                    </td>
                    <td data-label="Rekomendasi">{{ $record->rekomendasi_tat?->label() ?? 'Belum diisi' }}</td>
                    <td data-label="Pelaksanaan">{{ $record->pelaksanaan_rekomendasi?->label() ?? 'Belum diisi' }}</td>
                </tr>
            @empty
                <tr><td colspan="{{ $showBnnk ? 8 : 7 }}">Tidak ada data laporan sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
