<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jadwal_id' => ['required', 'integer', 'exists:jadwal_praktik,jadwal_id'],
            'mode'      => ['required', 'in:online,offline'],
            'lokasi'    => ['nullable', 'required_if:mode,offline', 'string', 'max:255'],
            'catatan_klien' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Pilih salah satu slot jadwal terlebih dahulu.',
            'jadwal_id.exists' => 'Slot jadwal yang dipilih tidak ditemukan.',
            'mode.required' => 'Pilih mode sesi (online atau offline).',
            'mode.in' => 'Mode sesi yang dipilih tidak valid.',
            'lokasi.required_if' => 'Lokasi wajib diisi untuk sesi offline.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'catatan_klien.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
