<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil ID guru dari route parameter
        $guruId  = $this->route('id');
        $guru    = \App\Models\Guru::findOrFail($guruId);

        return [
            'nip'      => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', 'unique:gurus,nip,' . $guru->id],
            'nama'     => ['required', 'string', 'max:255', 'regex:/^[\pL\s\.\,\-]+$/u'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username,' . $guru->user_id],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required'      => 'NIP wajib diisi.',
            'nip.max'           => 'NIP maksimal 20 karakter.',
            'nip.unique'        => 'NIP sudah terdaftar oleh guru lain.',
            'nip.regex'         => 'NIP hanya boleh berisi angka.',
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'nama.max'          => 'Nama maksimal 255 karakter.',
            'nama.regex'        => 'Nama hanya boleh berisi huruf, spasi, dan tanda baca umum.',
            'username.required' => 'Username wajib diisi.',
            'username.max'      => 'Username maksimal 50 karakter.',
            'username.unique'   => 'Username sudah digunakan oleh akun lain.',
            'username.regex'    => 'Username hanya boleh berisi huruf, angka, dan underscore.',
            'password.min'      => 'Password baru minimal 8 karakter.',
        ];
    }
}
