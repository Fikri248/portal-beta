@php
    $register = $row['register'];
    $sections = [
        'A. Data Pengajuan' => [
            'bnnk_name' => 'BNNK Pemilik Data', 'no' => 'No. Urut', 'no_bln' => 'NO/BLN',
            'asal_pengajuan' => 'Asal Pengajuan', 'tanggal_surat' => 'Tanggal Surat',
            'tanggal_berkas_diterima' => 'Tanggal Berkas Diterima', 'tanggal_pelaksanaan' => 'Tanggal Pelaksanaan',
            'no_surat_pengajuan' => 'No Surat Pengajuan', 'no_lkn_lp_li' => 'No LKN/LP/LI',
            'pasal_yang_disangkakan' => 'Pasal yang Disangkakan', 'tanggal_penangkapan' => 'Tanggal Penangkapan',
            'no_register' => 'No Register',
        ],
        'B. Identitas Klien' => [
            'nama' => 'Nama', 'tempat_lahir' => 'Tempat Lahir', 'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin', 'usia' => 'Usia', 'pendidikan' => 'Pendidikan',
            'pekerjaan' => 'Pekerjaan', 'no_handphone' => 'No Handphone', 'nik' => 'NIK',
            'alamat_ktp' => 'Alamat KTP', 'alamat_domisili' => 'Alamat Domisili',
        ],
        'C. Data Narkotika / Barang Bukti' => [],
        'D. Hasil Asesmen' => ['hasil_asesmen_hukum' => 'Hasil Asesmen Hukum', 'hasil_asesmen_medis' => 'Hasil Asesmen Medis'],
        'E. Rekomendasi TAT' => ['rekomendasi_tat' => 'Rekomendasi TAT', 'hasil_rekom_tat' => 'Hasil Rekomendasi TAT'],
        'F. Pelaksanaan / Tindak Lanjut' => ['pelaksanaan_rekomendasi' => 'Pelaksanaan Rekomendasi'],
        'G. Foto & Keterangan' => ['foto_klien' => 'Foto Klien', 'keterangan' => 'Keterangan'],
    ];
    $enums = [
        'jenis_kelamin' => \App\Enums\Gender::class,
        'rekomendasi_tat' => \App\Enums\TatRecommendation::class,
        'pelaksanaan_rekomendasi' => \App\Enums\RecommendationExecution::class,
    ];
@endphp
<div class="space-y-4 border-t border-slate-200 p-4 sm:p-6">
    @foreach($sections as $title => $fields)
        <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <h3 class="mb-4 text-base font-semibold text-slate-900">{{ $title }}</h3>
            @if($fields)
                <dl class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach($fields as $field => $label)
                        @php
                            $value = $register[$field] ?? null;
                            if ($field === 'bnnk_name') {
                                $value = $payload['bnnk_name'];
                            } elseif ($field === 'foto_klien') {
                                $value = 'Foto tidak diimpor melalui file Excel.';
                            } elseif (isset($enums[$field]) && $value !== null && $value !== '') {
                                $value = $value instanceof \BackedEnum ? $value->label() : $enums[$field]::tryFrom($value)?->label();
                            } elseif (str_starts_with($field, 'tanggal_') && filled($value)) {
                                $value = \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('d F Y');
                            }
                        @endphp
                        <div class="min-w-0">
                            <dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt>
                            <dd class="mt-1 whitespace-pre-wrap break-words text-sm text-slate-800">{{ $value === null || $value === '' ? 'Belum diisi' : $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <div class="space-y-3">
                    @forelse($row['narcotics'] as $narcotic)
                        <dl class="grid grid-cols-1 gap-4 rounded-lg bg-slate-50 p-4 sm:grid-cols-3">
                            @foreach(['type_name' => 'Jenis Narkotika', 'jumlah' => 'Jumlah / Berat', 'unit_name' => 'Satuan'] as $field => $label)
                                <div class="min-w-0"><dt class="text-xs font-semibold text-slate-500">{{ $label }}</dt><dd class="mt-1 break-words text-sm text-slate-800">{{ $narcotic[$field] ?? 'Belum diisi' }}</dd></div>
                            @endforeach
                        </dl>
                    @empty
                        <p class="text-sm text-slate-600">Tidak ada entri narkotika.</p>
                    @endforelse
                </div>
            @endif
        </section>
    @endforeach
</div>
