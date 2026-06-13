<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mapel', // Tambahkan ini
        'nama_mapel',
        'deskripsi',  // Boleh ditambahkan sekalian
    ];

    public function materi()
    {
        return $this->hasMany(Materi::class, 'mapel_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'mapel_id');
    }
}