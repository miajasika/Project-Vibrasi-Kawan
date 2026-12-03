<?php

namespace App\Http\Requests\Klien;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UploadBuktiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role?->nama === 'klien';
    }

    public function rules(): array
    {
        return [
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ];
    }
}
