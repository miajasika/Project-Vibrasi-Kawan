<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\JadwalPraktik;
use Illuminate\Contracts\Validation\Validator;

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
            'lokasi' => ['nullable', 'string', 'max:255'],
            'catatan_klien' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($v) {
            if ($this->mode !== 'offline' || $v->errors()->isNotEmpty()) {
                return;
            }

            $jadwal = JadwalPraktik::find($this->jadwal_id);

            if ($jadwal && $jadwal->tanggal->isWeekend() && ! filled($this->lokasi)) {
                $v->errors()->add('lokasi', 'Untuk sesi tatap muka di akhir pekan, tuliskan usulan lokasi pertemuan.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Pilih salah satu slot jadwal terlebih dahulu.',
            'jadwal_id.exists' => 'Slot jadwal yang dipilih tidak ditemukan.',
            'mode.required' => 'Pilih mode sesi (online atau offline).',
            'mode.in' => 'Mode sesi yang dipilih tidak valid.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'catatan_klien.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
