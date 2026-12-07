<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\Validator;
use App\Models\JadwalPraktik;

class StoreSlotRequest extends FormRequest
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
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i', 'before:23:00'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $bentrok = JadwalPraktik::where('psikolog_id', Auth::user()->psikolog->psikolog_id)
                ->whereDate('tanggal', $this->tanggal)
                ->where('jam_mulai', '<', $this->jam_selesai)
                ->where('jam_selesai', '>', $this->jam_mulai)
                ->when($this->route('jadwal'), fn ($q, $j) => $q->where('jadwal_id', '!=', $j->jadwal_id))
                ->exists();
            if ($bentrok) {
                $validator->errors()->add('jam_mulai', 'Jam bertabrakan dengan slot lain pada tanggal itu.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_mulai.before' => 'Jam mulai paling lambat 22:59 agar sesi 60 menit selesai sebelum tengah malam.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}
