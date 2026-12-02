<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\RecommendationExecution;
use App\Enums\TatRecommendation;
use App\Enums\TatRegisterStatus;
use App\Models\TatRegister;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class TatRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        $record = $this->route('tatRegister');

        return $record ? $this->user()->can('update', $record) : $this->user()->can('create', TatRegister::class);
    }

    protected function prepareForValidation(): void
    {
        $record = $this->route('tatRegister');
        $status = $this->input('status');
        if ($status === null) {
            $status = $record?->status?->value ?? TatRegisterStatus::Draft->value;
        }
        $this->merge(['status' => $status]);
        if ($this->exists('narcotics')) {
            $rows = $this->input('narcotics');
            if (is_array($rows)) {
                $rows = array_values(array_filter($rows, fn ($row) => is_array($row) && (
                    filled($row['narcotic_type_id'] ?? null) || filled($row['jumlah'] ?? null) || filled($row['unit_id'] ?? null)
                )));
                $this->merge(['narcotics' => $rows]);
            }
        }
    }

    public function rules(): array
    {
        $isFinal = $this->input('status') === TatRegisterStatus::Final->value;
        $required = $isFinal ? 'required' : 'nullable';

        // Match the controller's ownership fallback for updates and assigned users.
        $requiresBnnk = $this->user()?->isBnnp()
            && ! ($this->route('tatRegister')?->bnnk_id ?? $this->user()?->bnnk_id);

        return [
            'status' => ['required', Rule::enum(TatRegisterStatus::class)],
            'bnnk_id' => [$requiresBnnk ? 'required' : 'nullable', 'integer', 'exists:bnnks,id'],
            'no' => [$required, 'integer', 'min:1'],
            'no_bln' => ['nullable', 'integer', 'min:1'],
            'no_bln_month' => ['nullable', 'integer', 'between:1,12'],
            'no_bln_year' => ['nullable', 'integer', 'between:2000,2200'],
            'asal_pengajuan' => [$required, 'string', 'max:255'],
            'tanggal_surat' => [$required, 'date'],
            'tanggal_berkas_diterima' => [$required, 'date'],
            'tanggal_pelaksanaan' => [$required, 'date'],
            'no_surat_pengajuan' => [$required, 'string', 'max:255'],
            'no_lkn_lp_li' => [$required, 'string', 'max:255'],
            'tanggal_penangkapan' => [$required, 'date'],
            'no_register' => [$required, 'string', 'max:255', Rule::unique('tat_registers', 'no_register')->ignore($this->route('tatRegister'))],
            'nama' => [$required, 'string', 'max:255'],
            'alamat_ktp' => [$required, 'string'],
            'alamat_domisili' => [$required, 'string'],
            'tempat_lahir' => [$required, 'string', 'max:255'],
            'tanggal_lahir' => [$required, 'date', 'before_or_equal:today'],
            'jenis_kelamin' => [$required, Rule::enum(Gender::class)],
            'usia' => [$required, 'integer', 'min:0', 'max:150'],
            'pendidikan' => [$required, 'string', 'max:255'],
            'pekerjaan' => [$required, 'string', 'max:255'],
            'no_handphone' => [$required, 'string', 'max:50', 'regex:/\A\+?[0-9](?:[ -]?[0-9]){7,14}\z/'],
            'nik' => ['nullable', 'string', 'regex:/\A[0-9]{16}\z/'],
            'foto_klien' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'pasal_yang_disangkakan' => [$required, 'string'],
            'hasil_asesmen_hukum' => [$required, 'string'],
            'hasil_asesmen_medis' => [$required, 'string'],
            'rekomendasi_tat' => [$required, Rule::enum(TatRecommendation::class)],
            'pelaksanaan_rekomendasi' => [$required, Rule::enum(RecommendationExecution::class)],
            'hasil_rekom_tat' => [$required, 'string'],
            'keterangan' => ['nullable', 'string'],
            'narcotics' => ['nullable', 'array'],
            'narcotics.*.narcotic_type_id' => ['required', 'integer', 'exists:narcotic_types,id'],
            'narcotics.*.jumlah' => ['nullable', 'numeric', 'min:0'],
            'narcotics.*.unit_id' => ['nullable', 'integer', 'exists:units,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'status register',
            'bnnk_id' => 'BNNK',
            'no' => 'NO',
            'no_bln' => 'NO/BLN',
            'no_bln_month' => 'bulan NO/BLN',
            'no_bln_year' => 'tahun NO/BLN',
            'asal_pengajuan' => 'asal pengajuan',
            'tanggal_surat' => 'tanggal surat',
            'tanggal_berkas_diterima' => 'tanggal berkas diterima',
            'tanggal_pelaksanaan' => 'tanggal pelaksanaan',
            'no_surat_pengajuan' => 'nomor surat pengajuan',
            'no_lkn_lp_li' => 'nomor LKN/LP/LI',
            'tanggal_penangkapan' => 'tanggal penangkapan',
            'no_register' => 'NO REGISTER',
            'nama' => 'nama klien',
            'alamat_ktp' => 'alamat KTP',
            'alamat_domisili' => 'alamat domisili',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'jenis_kelamin' => 'jenis kelamin',
            'usia' => 'usia',
            'pendidikan' => 'pendidikan',
            'pekerjaan' => 'pekerjaan',
            'no_handphone' => 'nomor handphone',
            'nik' => 'NIK',
            'foto_klien' => 'foto klien',
            'pasal_yang_disangkakan' => 'PASAL YANG DISANGKAKAN',
            'hasil_asesmen_hukum' => 'hasil asesmen hukum',
            'hasil_asesmen_medis' => 'hasil asesmen medis',
            'rekomendasi_tat' => 'rekomendasi TAT',
            'pelaksanaan_rekomendasi' => 'pelaksanaan rekomendasi',
            'hasil_rekom_tat' => 'hasil rekomendasi TAT',
            'keterangan' => 'keterangan',
            'narcotics' => 'barang bukti narkotika',
            'narcotics.*.narcotic_type_id' => 'jenis narkotika',
            'narcotics.*.jumlah' => 'jumlah narkotika',
            'narcotics.*.unit_id' => 'satuan narkotika',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa bilangan bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'array' => ':Attribute harus berupa daftar.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            Enum::class => 'Pilihan :attribute tidak valid.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
            'unique' => ':Attribute sudah digunakan.',
            'min' => ['numeric' => ':Attribute minimal :min.'],
            'max' => [
                'numeric' => ':Attribute maksimal :max.',
                'string' => ':Attribute maksimal :max karakter.',
            ],
            'between' => ['numeric' => ':Attribute harus antara :min dan :max.'],
            'bnnk_id.required' => 'BNNK wajib dipilih.',
            'nik.regex' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'no_handphone.regex' => 'Nomor handphone harus terdiri dari 8–15 digit angka, boleh diawali + dan menggunakan spasi atau tanda hubung antarangka.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'foto_klien.uploaded' => 'Foto klien gagal diunggah.',
            'foto_klien.image' => 'Foto klien harus berupa gambar.',
            'foto_klien.mimes' => 'Foto klien harus berupa file JPG, JPEG, atau PNG.',
            'foto_klien.max' => 'Ukuran foto klien maksimal 5 MB.',
        ];
    }
}
