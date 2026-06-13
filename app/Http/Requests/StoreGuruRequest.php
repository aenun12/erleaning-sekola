<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nip'      => ['required', 'string', 'max:20', 'unique:gurus,nip', 'regex:/^[0-9]+$/'],
            'nama'     => ['required', 'string', 'max:255', 'regex:/^[\pL\s\.\,\-]+$/u'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username', 'regex:/^[a-zA-Z0-9_]+$/'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required'      => 'NIP wajib diisi.',
            'nip.max'           => 'NIP maksimal 20 karakter.',
            'nip.unique'        => 'NIP sudah terdaftar.',
            'nip.regex'         => 'NIP hanya boleh berisi angka.',
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'nama.max'          => 'Nama maksimal 255 karakter.',
            'nama.regex'        => 'Nama hanya boleh berisi huruf, spasi, dan tanda baca umum.',
            'username.required' => 'Username wajib diisi.',
            'username.max'      => 'Username maksimal 50 karakter.',
            'username.unique'   => 'Username sudah digunakan.',
            'username.regex'    => 'Username hanya boleh berisi huruf, angka, dan underscore.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
        ];
    }
}
