<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    // Sesuaikan dengan file migration terbaru Anda
    protected $fillable = [
        'pengumpulan_id',
        'nilai',
        'catatan'
    ];

    /**
     * Relasi balik ke tabel Pengumpulan Tugas
     */
    public function pengumpulan()
    {
        return $this->belongsTo(PengumpulanTugas::class, 'pengumpulan_id');
    }
}