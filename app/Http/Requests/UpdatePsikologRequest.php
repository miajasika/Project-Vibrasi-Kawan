<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePsikologRequest extends FormRequest
{
    public function rules(): array
    {
        $psikolog = $this->route('psikolog');

        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($psikolog->user_id, 'user_id'),
            ],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'password'     => ['nullable', 'string', 'min:8', 'confirmed'],
            'no_sipp'      => [
                'required',
                'string',
                'max:50',
                Rule::unique('psikolog', 'no_sipp')->ignore($psikolog->psikolog_id, 'psikolog_id'),
            ],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_aktif'     => ['nullable', 'boolean'],
        ];
    }
}
