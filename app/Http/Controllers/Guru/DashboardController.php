<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->first();

        $totalKelas = 0;
        $totalSiswa = 0;
        $kelasList = collect();
        $jadwalMengajar = collect();
        $muridPrestasi = null;

        if ($guru) {
            // 1. Mengambil ID kelas unik yang diajar oleh guru ini
            $kelasIds = Jadwal::where('guru_id', $guru->id)->pluck('kelas_id')->unique();
            $totalKelas = $kelasIds->count();
            
            // 2. Menghitung total siswa di bawah bimbingan kelas guru
            $totalSiswa = Siswa::whereIn('kelas_id', $kelasIds)->count();
            $kelasList = Kelas::whereIn('id', $kelasIds)->get();

            // 3. Mengambil Jadwal Mengajar Lengkap dengan Relasi Mapel & Kelas
            $jadwalMengajar = Jadwal::with(['kelas', 'mapel'])
                ->where('guru_id', $guru->id)
                ->get();

            // 4. Mencari Murid dengan Nilai Tertinggi di kelas yang diampu
            // Relasi nilai ada di tabel `nilais` yang terhubung lewat `pengumpulan_tugas`
            $muridPrestasi = Siswa::whereIn('kelas_id', $kelasIds)
                ->with(['kelas'])
                ->select('siswas.*')
                // Menggunakan subquery (selectRaw) agar aman dari Strict Mode MySQL dan mencari kolom `nilai`
                ->selectRaw('(
                    SELECT COALESCE(MAX(nilais.nilai), 0) 
                    FROM nilais 
                    INNER JOIN pengumpulan_tugas ON nilais.pengumpulan_id = pengumpulan_tugas.id 
                    WHERE pengumpulan_tugas.siswa_id = siswas.id
                ) as skor_tertinggi')
                ->orderByDesc('skor_tertinggi')
                ->first();
        }

        return view('guru.dashboard', compact(
            'totalKelas', 
            'totalSiswa', 
            'kelasList', 
            'jadwalMengajar', 
            'muridPrestasi', 
            'guru'
        ));
    }
}