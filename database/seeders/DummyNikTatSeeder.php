<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\RecommendationExecution;
use App\Enums\TatRecommendation;
use App\Models\Bnnk;
use App\Models\NarcoticType;
use App\Models\TatRegister;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DummyNikTatSeeder extends Seeder
{
    /**
     * Data master profil dummy dengan NIK 16 digit realistis wilayah Jawa Timur (prefix 35xx).
     * Format NIK:
     * - 3578xx: Surabaya
     * - 3573xx: Kota Malang
     * - 3515xx: Sidoarjo
     * - 3525xx: Gresik
     * - 3571xx: Kota Kediri
     * - 3504xx: Tulungagung
     * - 3506xx: Kediri
     * - 3518xx: Nganjuk
     * - 3526xx: Bangkalan / Madura
     * - 3576xx: Mojokerto
     * - 3507xx: Kab. Malang
     * - 3529xx: Sumenep
     */
    public function run(): void
    {
        $types = NarcoticType::query()->where('is_active', true)->orderBy('id')->get()->values();
        $units = Unit::query()->where('is_active', true)->orderBy('id')->get()->values();

        if ($types->isEmpty() || $units->isEmpty()) {
            $this->command?->warn('Tipe narkotika atau satuan belum tersedia. Silakan jalankan NarcoticTypeSeeder dan UnitSeeder terlebih dahulu.');
            return;
        }

        $bnnkSurabaya = Bnnk::where('name', 'like', '%Surabaya%')->first() ?? Bnnk::first();
        $bnnkMalang = Bnnk::where('name', 'like', '%Kota Malang%')->first() ?? $bnnkSurabaya;
        $bnnkSidoarjo = Bnnk::where('name', 'like', '%Sidoarjo%')->first() ?? $bnnkSurabaya;
        $bnnkGresik = Bnnk::where('name', 'like', '%Gresik%')->first() ?? $bnnkSurabaya;
        $bnnkKediri = Bnnk::where('name', 'like', '%Kota Kediri%')->first() ?? $bnnkSurabaya;
        $bnnkTulungagung = Bnnk::where('name', 'like', '%Tulungagung%')->first() ?? $bnnkSurabaya;
        $bnnkMojokerto = Bnnk::where('name', 'like', '%Mojokerto%')->first() ?? $bnnkSurabaya;
        $bnnkBanyuwangi = Bnnk::where('name', 'like', '%Banyuwangi%')->first() ?? $bnnkSurabaya;

        // Bersihkan data dummy spesifik seeder ini sebelumnya agar idempotent
        TatRegister::withTrashed()
            ->where(function ($q) {
                $q->where('no_register', 'like', 'TAT/DUMMY/%')
                  ->orWhere('keterangan', 'like', '%Data dummy NIK terverifikasi%');
            })
            ->get()
            ->each(fn (TatRegister $r) => $r->forceDelete());

        $shabu = $types->firstWhere('name', 'Shabu') ?? $types->first();
        $ganja = $types->firstWhere('name', 'Ganja') ?? $types->skip(1)->first() ?? $types->first();
        $ekstasi = $types->firstWhere('name', 'Ekstasi') ?? $types->first();
        $gram = $units->firstWhere('name', 'Gram') ?? $units->first();
        $butir = $units->firstWhere('name', 'Butir') ?? $units->first();

        $clientProfiles = [
            // 1. Kasus Residivis / Pernah asesmen sebelumnya (Multi-entry NIK sama untuk uji riwayat)
            [
                'bnnk' => $bnnkSurabaya,
                'nik' => '3578011504920001',
                'nama' => 'Bambang Tri Atmojo',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1992-04-15',
                'jenis_kelamin' => Gender::L,
                'usia' => 34,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Karyawan Swasta',
                'no_handphone' => '081234567801',
                'alamat_ktp' => 'Jl. Gubeng Kertajaya IX No. 24, Gubeng, Surabaya',
                'alamat_domisili' => 'Jl. Manyar Sabrangan No. 12, Mulyorejo, Surabaya',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polrestabes Surabaya',
                'no_register' => 'TAT/DUMMY/SBY/001/2026',
                'no_bln' => 101,
                'tanggal_pelaksanaan' => '2026-03-10',
                'rekomendasi' => TatRecommendation::RawatInap,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Balai Rehabilitasi BNN Baddoka (Rujukan Inap)',
                'narcotics' => [[$shabu->id, '0.450', $gram->id]],
            ],
            [
                'bnnk' => $bnnkSidoarjo,
                'nik' => '3578011504920001', // NIK sama -> Menunjukkan riwayat 2x asesmen
                'nama' => 'Bambang Tri Atmojo',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1992-04-15',
                'jenis_kelamin' => Gender::L,
                'usia' => 34,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Wiraswasta',
                'no_handphone' => '081234567801',
                'alamat_ktp' => 'Jl. Gubeng Kertajaya IX No. 24, Gubeng, Surabaya',
                'alamat_domisili' => 'Perum Pondok Jati Blok AK-15, Taman, Sidoarjo',
                'pasal' => 'Pasal 112 ayat (1) jo Pasal 127 ayat (1) UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polresta Sidoarjo',
                'no_register' => 'TAT/DUMMY/SDA/002/2026',
                'no_bln' => 102,
                'tanggal_pelaksanaan' => '2026-08-18',
                'rekomendasi' => TatRecommendation::RawatInap,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'LRKM LRPPN BI Surabaya',
                'narcotics' => [[$shabu->id, '0.620', $gram->id], [$ekstasi->id, '2.000', $butir->id]],
            ],

            // 2. Klien Perempuan - Rawat Jalan
            [
                'bnnk' => $bnnkSurabaya,
                'nik' => '3578055208960003',
                'nama' => 'Dewi Anggraeni Putri',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1996-08-12', // Wanita: tgl + 40 = 52
                'jenis_kelamin' => Gender::P,
                'usia' => 30,
                'pendidikan' => 'S1 Manajemen',
                'pekerjaan' => 'Staf Akuntansi',
                'no_handphone' => '081398765402',
                'alamat_ktp' => 'Jl. Rungkut Asri Timur IV No. 8, Gunung Anyar, Surabaya',
                'alamat_domisili' => 'Jl. Rungkut Asri Timur IV No. 8, Gunung Anyar, Surabaya',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Penyidik BNNK Surabaya',
                'no_register' => 'TAT/DUMMY/SBY/003/2026',
                'no_bln' => 103,
                'tanggal_pelaksanaan' => '2026-05-14',
                'rekomendasi' => TatRecommendation::RawatJalan,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Klinik Pratama BNNK Surabaya',
                'narcotics' => [[$shabu->id, '0.210', $gram->id]],
            ],

            // 3. Klien Kota Malang - Ganja - Rawat Jalan
            [
                'bnnk' => $bnnkMalang,
                'nik' => '3573021005990002',
                'nama' => 'Rizky Maulana Firmansyah',
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '1999-05-10',
                'jenis_kelamin' => Gender::L,
                'usia' => 27,
                'pendidikan' => 'D3 Teknik Informatika',
                'pekerjaan' => 'Desainer Grafis',
                'no_handphone' => '085712348890',
                'alamat_ktp' => 'Jl. Soekarno Hatta No. 45, Lowokwaru, Malang',
                'alamat_domisili' => 'Jl. Sigura-gura Barat Kav. 3, Sukun, Malang',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polresta Malang Kota',
                'no_register' => 'TAT/DUMMY/MLG/004/2026',
                'no_bln' => 104,
                'tanggal_pelaksanaan' => '2026-06-22',
                'rekomendasi' => TatRecommendation::RawatJalan,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Klinik Pratama BNN Kota Malang',
                'narcotics' => [[$ganja->id, '1.450', $gram->id]],
            ],

            // 4. Klien Sidoarjo - Rekomendasi Tidak Rehab (Pengedar / Bandar)
            [
                'bnnk' => $bnnkSidoarjo,
                'nik' => '3515082103880005',
                'nama' => 'Hendra Setiawan',
                'tempat_lahir' => 'Sidoarjo',
                'tanggal_lahir' => '1988-03-21',
                'jenis_kelamin' => Gender::L,
                'usia' => 38,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Wiraswasta / Pedagang',
                'no_handphone' => '082133445566',
                'alamat_ktp' => 'Desa Waru RT 04 RW 02, Kec. Waru, Kab. Sidoarjo',
                'alamat_domisili' => 'Desa Tropodo RT 01 RW 03, Waru, Sidoarjo',
                'pasal' => 'Pasal 114 ayat (1) sub Pasal 112 ayat (1) UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polresta Sidoarjo',
                'no_register' => 'TAT/DUMMY/SDA/005/2026',
                'no_bln' => 105,
                'tanggal_pelaksanaan' => '2026-07-05',
                'rekomendasi' => TatRecommendation::TidakRehab,
                'pelaksanaan' => RecommendationExecution::TidakDilaksanakan,
                'lembaga' => 'Tidak direkomendasikan rehabilitasi, proses hukum lanjut (diduga terlibat jaringan peredaran gelap).',
                'narcotics' => [[$shabu->id, '4.850', $gram->id], [$ekstasi->id, '5.000', $butir->id]],
            ],

            // 5. Klien Gresik - Rekomendasi Rehab Lapas / Rutan
            [
                'bnnk' => $bnnkGresik,
                'nik' => '3525041407950004',
                'nama' => 'Ahmad Fauzi Rahman',
                'tempat_lahir' => 'Gresik',
                'tanggal_lahir' => '1995-07-14',
                'jenis_kelamin' => Gender::L,
                'usia' => 31,
                'pendidikan' => 'SMK',
                'pekerjaan' => 'Operator Pabrik',
                'no_handphone' => '087855667788',
                'alamat_ktp' => 'Jl. Veteran No. 112, Kebomas, Gresik',
                'alamat_domisili' => 'Desa Dahanrejo, Kebomas, Gresik',
                'pasal' => 'Pasal 111 ayat (1) UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polres Gresik',
                'no_register' => 'TAT/DUMMY/GSK/006/2026',
                'no_bln' => 106,
                'tanggal_pelaksanaan' => '2026-07-19',
                'rekomendasi' => TatRecommendation::RehabLapasRutan,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Lapas Klas IIB Mojokerto (Blok Rehabilitasi)',
                'narcotics' => [[$ganja->id, '2.100', $gram->id]],
            ],

            // 6. Klien Kediri - Rawat Inap
            [
                'bnnk' => $bnnkKediri,
                'nik' => '3571012809930007',
                'nama' => 'Bayu Wicaksono',
                'tempat_lahir' => 'Kediri',
                'tanggal_lahir' => '1993-09-28',
                'jenis_kelamin' => Gender::L,
                'usia' => 33,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Sopir Ekspedisi',
                'no_handphone' => '081252119933',
                'alamat_ktp' => 'Kel. Bandar Kidul RT 02 RW 04, Mojoroto, Kota Kediri',
                'alamat_domisili' => 'Kel. Bandar Kidul RT 02 RW 04, Mojoroto, Kota Kediri',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polres Kediri Kota',
                'no_register' => 'TAT/DUMMY/KDR/007/2026',
                'no_bln' => 107,
                'tanggal_pelaksanaan' => '2026-08-02',
                'rekomendasi' => TatRecommendation::RawatInap,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'LRKM Merpati Putih Kediri',
                'narcotics' => [[$shabu->id, '0.350', $gram->id]],
            ],

            // 7. Klien Perempuan Tulungagung - Rawat Jalan
            [
                'bnnk' => $bnnkTulungagung,
                'nik' => '3504064511980002',
                'nama' => 'Siti Nurhaliza Rahayu',
                'tempat_lahir' => 'Tulungagung',
                'tanggal_lahir' => '1998-11-05', // Wanita: 05 + 40 = 45
                'jenis_kelamin' => Gender::P,
                'usia' => 28,
                'pendidikan' => 'D3 Keperawatan',
                'pekerjaan' => 'Pramuniaga',
                'no_handphone' => '085877889900',
                'alamat_ktp' => 'Desa Boro RT 03 RW 01, Kec. Kedungwaru, Kab. Tulungagung',
                'alamat_domisili' => 'Desa Boro, Kedungwaru, Tulungagung',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polres Tulungagung',
                'no_register' => 'TAT/DUMMY/TLG/008/2026',
                'no_bln' => 108,
                'tanggal_pelaksanaan' => '2026-08-11',
                'rekomendasi' => TatRecommendation::RawatJalan,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Klinik Pratama BNNK Tulungagung',
                'narcotics' => [[$shabu->id, '0.180', $gram->id]],
            ],

            // 8. Klien Mojokerto - Usia Muda / Pelajar
            [
                'bnnk' => $bnnkMojokerto,
                'nik' => '3576021801040001',
                'nama' => 'Dimas Arya Pratama',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '2004-01-18',
                'jenis_kelamin' => Gender::L,
                'usia' => 22,
                'pendidikan' => 'SMK',
                'pekerjaan' => 'Belum / Tidak Bekerja',
                'no_handphone' => '089677881122',
                'alamat_ktp' => 'Jl. Pahlawan No. 56, Kranggan, Kota Mojokerto',
                'alamat_domisili' => 'Jl. Pahlawan No. 56, Kranggan, Kota Mojokerto',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polres Mojokerto Kota',
                'no_register' => 'TAT/DUMMY/MJK/009/2026',
                'no_bln' => 109,
                'tanggal_pelaksanaan' => '2026-08-25',
                'rekomendasi' => TatRecommendation::RawatJalan,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'Klinik Pratama BNN Kota Mojokerto',
                'narcotics' => [[$ganja->id, '0.900', $gram->id]],
            ],

            // 9. Klien Banyuwangi - Rawat Inap
            [
                'bnnk' => $bnnkBanyuwangi,
                'nik' => '3510010306900006',
                'nama' => 'Eko Prasetyo Utomo',
                'tempat_lahir' => 'Banyuwangi',
                'tanggal_lahir' => '1990-06-03',
                'jenis_kelamin' => Gender::L,
                'usia' => 36,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Nelayan / Swasta',
                'no_handphone' => '082244556677',
                'alamat_ktp' => 'Kel. Mandar RT 01 RW 02, Kec. Banyuwangi, Kab. Banyuwangi',
                'alamat_domisili' => 'Kel. Mandar RT 01 RW 02, Banyuwangi',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Satresnarkoba Polresta Banyuwangi',
                'no_register' => 'TAT/DUMMY/BWI/010/2026',
                'no_bln' => 110,
                'tanggal_pelaksanaan' => '2026-09-02',
                'rekomendasi' => TatRecommendation::RawatInap,
                'pelaksanaan' => RecommendationExecution::Dilaksanakan,
                'lembaga' => 'LRKM Sebaya Lancar Banyuwangi',
                'narcotics' => [[$shabu->id, '0.520', $gram->id]],
            ],

            // 10. Klien Surabaya - Kasus Draft Belum Lengkap (untuk pengujian kelengkapan NIK)
            [
                'bnnk' => $bnnkSurabaya,
                'nik' => '3578022412940008',
                'nama' => 'Ferry Kurniawan',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1994-12-24',
                'jenis_kelamin' => Gender::L,
                'usia' => 32,
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Wiraswasta',
                'no_handphone' => '081333444555',
                'alamat_ktp' => 'Jl. Simo Sidomulyo No. 19, Sawahan, Surabaya',
                'alamat_domisili' => 'Jl. Simo Sidomulyo No. 19, Sawahan, Surabaya',
                'pasal' => 'Pasal 127 ayat (1) huruf a UU RI No. 35 Tahun 2009',
                'asal_pengajuan' => 'Polsek Tegalsari Surabaya',
                'no_register' => null, // Draft
                'no_bln' => null,
                'tanggal_pelaksanaan' => '2026-09-15',
                'rekomendasi' => null,
                'pelaksanaan' => null,
                'lembaga' => null,
                'status' => 'draft',
                'narcotics' => [[$shabu->id, '0.300', $gram->id]],
            ],
        ];

        foreach ($clientProfiles as $idx => $p) {
            $isDraft = ($p['status'] ?? 'final') === 'draft';
            $regNumber = $p['no_register'];

            $register = TatRegister::create([
                'bnnk_id' => $p['bnnk']->id,
                'status' => $isDraft ? 'draft' : 'final',
                'no' => 9000 + $idx + 1,
                'no_bln' => $p['no_bln'],
                'no_bln_month' => $p['no_bln'] ? 9 : null,
                'no_bln_year' => $p['no_bln'] ? 2026 : null,
                'asal_pengajuan' => $p['asal_pengajuan'],
                'tanggal_surat' => '2026-08-20',
                'tanggal_berkas_diterima' => '2026-08-22',
                'tanggal_pelaksanaan' => $p['tanggal_pelaksanaan'],
                'no_surat_pengajuan' => sprintf('B/%03d/VIII/RES.4.2/2026/SATRESNARKOBA', $idx + 1),
                'no_lkn_lp_li' => sprintf('LP/A/%02d/VIII/2026/SPKT', $idx + 1),
                'tanggal_penangkapan' => '2026-08-19',
                'no_register' => $regNumber,
                'nama' => $p['nama'],
                'nik' => $p['nik'],
                'alamat_ktp' => $p['alamat_ktp'],
                'alamat_domisili' => $p['alamat_domisili'],
                'tempat_lahir' => $p['tempat_lahir'],
                'tanggal_lahir' => $p['tanggal_lahir'],
                'jenis_kelamin' => $p['jenis_kelamin'],
                'usia' => $p['usia'],
                'pendidikan' => $p['pendidikan'],
                'pekerjaan' => $p['pekerjaan'],
                'no_handphone' => $p['no_handphone'],
                'pasal_yang_disangkakan' => $p['pasal'],
                'hasil_asesmen_hukum' => 'Berdasarkan hasil analisis fakta penangkapan dan barang bukti yang ditemukan, tersangka memenuhi kualifikasi sebagai pecandu/korban penyalahgunaan narkotika dan bukan merupakan jaringan peredaran gelap narkotika.',
                'hasil_asesmen_medis' => 'Berdasarkan anamnesa dan pemeriksaan fisik medis, klien tergolong ketergantungan narkotika zat stimulan (ATS) derajat sedang hingga berat yang memerlukan intervensi pemulihan medis komprehensif.',
                'rekomendasi_tat' => $p['rekomendasi'],
                'pelaksanaan_rekomendasi' => $p['pelaksanaan'],
                'hasil_rekom_tat' => $p['lembaga'],
                'keterangan' => 'Data dummy NIK terverifikasi untuk pengujian sistem pencarian riwayat dan pelaporan.',
            ]);

            foreach ($p['narcotics'] as [$typeId, $qty, $unitId]) {
                $register->narcotics()->create([
                    'narcotic_type_id' => $typeId,
                    'jumlah' => $qty,
                    'unit_id' => $unitId,
                ]);
            }
        }
    }
}
