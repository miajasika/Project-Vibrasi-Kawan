<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\KategoriMasalah;
use Override;

class KategoriMasalahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $this->merge(['nama' => trim((string) $this->input('nama'))]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $kategori = $this->route('kategori');
        return [
            'nama'=> ['required', 'string', 'max:30',
                function (string $attribute, mixed $value, \Closure $fail) use ($kategori) {
                    $sudahAda = KategoriMasalah::query()
                    ->whereRaw('LOWER(nama) =?', [mb_strtolower((string) $value)])
                    ->when($kategori, fn ($q) => $q->where('kategori_id', '!=', $kategori->kategori_id))
                    ->exists();

                    if($sudahAda) {
                        $fail('Nama kategori sudah ada');
                    }
                },
            ],
            'is_aktif' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array {
        return [
            'nama.required' => 'Nama Kategori wajib diisi',
            'nama.max' => 'Nama kategori maksimal 30 karakter',
            'is_aktif.boolean' => 'Status tidak valid',
        ];
    }
}
