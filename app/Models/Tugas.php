<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id', 'kelas_id', 'mapel_id', 'judul', 'deskripsi', 'file_path', 'batas_waktu'
    ];

    // Cast kolom batas_waktu menjadi instance Carbon (Datetime)
    protected $casts = [
        'batas_waktu' => 'datetime',
    ];

    public function guru() { return $this->belongsTo(Guru::class); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function mapel() { return $this->belongsTo(MataPelajaran::class); }
    
    // Relasi ke pengumpulan tugas (tabel yang sudah Anda buat sebelumnya)
    public function pengumpulan() { return $this->hasMany(PengumpulanTugas::class, 'tugas_id'); }
}