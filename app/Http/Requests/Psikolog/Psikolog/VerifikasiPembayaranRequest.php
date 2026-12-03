<?php

namespace App\Http\Requests\Psikolog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VerifikasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role?->nama === 'psikolog';
    }

    public function rules(): array
    {
        return [
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
            'alasan_penolakan' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'aksi.required' => 'Pilih keputusan verifikasi terlebih dahulu.',
            'aksi.in' => 'Keputusan verifikasi tidak valid.',
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi jika pembayaran ditolak.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ];
    }
}
