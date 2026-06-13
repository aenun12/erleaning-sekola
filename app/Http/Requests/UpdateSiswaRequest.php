<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('id');
        $siswa   = \App\Models\Siswa::findOrFail($siswaId);

        return [
            'nis'      => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', 'unique:siswas,nis,' . $siswa->id],
            'nama'     => ['required', 'string', 'max:255', 'regex:/^[\pL\s\.\,\-]+$/u'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username,' . $siswa->user_id],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required'      => 'NIS wajib diisi.',
            'nis.max'           => 'NIS maksimal 20 karakter.',
            'nis.unique'        => 'NIS sudah terdaftar oleh siswa lain.',
            'nis.regex'         => 'NIS hanya boleh berisi angka.',
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'nama.max'          => 'Nama maksimal 255 karakter.',
            'nama.regex'        => 'Nama hanya boleh berisi huruf, spasi, dan tanda baca umum.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists'   => 'Kelas yang dipilih tidak valid.',
            'username.required' => 'Username wajib diisi.',
            'username.max'      => 'Username maksimal 50 karakter.',
            'username.unique'   => 'Username sudah digunakan oleh akun lain.',
            'username.regex'    => 'Username hanya boleh berisi huruf, angka, dan underscore.',
            'password.min'      => 'Password baru minimal 8 karakter.',
        ];
    }
}
