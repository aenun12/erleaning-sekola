<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // Daftarkan kolom yang diizinkan untuk diisi
    protected $fillable = [
        'user_id',
        'nip',
        'nama',
    ];

    // Relasi ke tabel Users
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}