<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePsikologRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
            'no_sipp'      => ['required', 'string', 'max:50', 'unique:psikolog,no_sipp'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_aktif'     => ['nullable', 'boolean'],
        ];
    }
}
