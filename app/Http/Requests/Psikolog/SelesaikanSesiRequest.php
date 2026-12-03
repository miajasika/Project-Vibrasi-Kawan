<?php

namespace App\Http\Requests\Psikolog;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class SelesaikanSesiRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'durasi_menit' => ['required', 'integer', 'min:15', 'max:300'],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'durasi_menit.required' => 'Durasi konseling wajib diisi.',
            'durasi_menit.integer' => 'Durasi konseling harus berupa angka bulat (menit).',
            'durasi_menit.min' => 'Durasi konseling minimal 15 menit.',
            'durasi_menit.max' => 'Durasi konseling maksimal 300 menit.',

        ];
    }
}
