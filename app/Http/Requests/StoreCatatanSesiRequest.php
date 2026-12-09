<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class StoreCatatanSesiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_PSIKOLOG) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['catatan_teks' => trim((string) $this->input('catatan_teks'))]);
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rekam = $this->route('rekam');
        $sudahDipakai = $rekam
        ? $rekam->kategoriMasalah()->pluck('kategori_masalah.kategori_id')->all()
        : [];
        return [
            'catatan_teks' => ['required', 'string', 'max:5000'],
            'is_berisiko' => ['nullable', 'boolean'],
            'status_rekam' => ['required', Rule::in(['draft', 'final'])],
            'kategori_id' => ['required', 'array', 'min:1'],
            'kategori_id.*' => [
                'integer',
                'distinct',
                Rule::exists('kategori_masalah', 'kategori_id')->where(function ($query) use ($sudahDipakai) {
                    $query->where(function ($q) use ($sudahDipakai) {
                        $q->where('is_aktif', true);
                        if (!empty($sudahDipakai)) {
                            $q->orWhereIn('kategori_id', $sudahDipakai);
                        }
                    });
                }),
            ],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'hapus_lampiran' => ['nullable', 'boolean'],
            'kategori_id.*' => ['integer', 'distinct', Rule::exists('kategori_masalah', 'kategori_id')->where('is_aktif', true),],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }
    public function messages(): array{
        return [
            'catatan_teks.required' => 'Catatan sesi wajib diisi',
            'catatan_teks.max'       => 'Catatan sesi maksimal 5000 karakter.',
            'status_rekam.required'  => 'Status catatan wajib dipilih.',
            'status_rekam.in'        => 'Status catatan harus draft atau final.',
            'kategori_id.required'   => 'Pilih minimal satu kategori masalah.',
            'kategori_id.min'        => 'Pilih minimal satu kategori masalah.',
            'kategori_id.*.exists'   => 'Kategori yang dipilih tidak valid atau sudah nonaktif.',
            'kategori_id.*.distinct' => 'Kategori tidak boleh dipilih dua kali.',
            'lampiran.mimes'         => 'Lampiran harus berformat PDF, JPG, atau PNG.',
            'lampiran.max'           => 'Ukuran lampiran maksimal 2 MB.',
        ];
    }
}
