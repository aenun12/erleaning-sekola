<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    // Definisikan nama tabel secara eksplisit karena namanya mengandung dua kata
    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'siswa_id',
        'tugas_id',
        'file_path',
        'keterangan',
    ];

    /**
     * Relasi ke tabel Siswa (Siapa yang mengumpulkan)
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke tabel Tugas (Tugas apa yang dikumpulkan)
     */
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    /**
     * Relasi ke tabel Nilai (Nilai yang diberikan guru untuk pengumpulan ini)
     * Menggunakan foreign key 'pengumpulan_id' sesuai dengan migration nilai Anda
     */
    public function nilai()
    {
        return $this->hasOne(Nilai::class, 'pengumpulan_id');
    }
}