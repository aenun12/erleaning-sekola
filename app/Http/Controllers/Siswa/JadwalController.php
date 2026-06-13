<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    /**
     * Menampilkan jadwal pelajaran sesuai kelas siswa yang login.
     */
    public function index()
    {
        // 1. Ambil data siswa yang sedang login beserta informasi kelasnya
        $siswa = Auth::user()->siswa;

        if (!$siswa || !$siswa->kelas_id) {
            return redirect()->back()->with('error', 'Data kelas Anda belum diatur oleh Administrator.');
        }

        // 2. Tarik data jadwal berdasarkan kelas_id milik siswa tersebut
        $jadwals = Jadwal::with(['mapel', 'guru.user'])
            ->where('kelas_id', $siswa->kelas_id)
            ->get()
            // PERBAIKAN: Normalisasi format hari agar selalu diawali huruf kapital (Senin, Selasa, dst)
            ->groupBy(function ($jadwal) {
                return ucfirst(strtolower($jadwal->hari));
            });

        // 3. Ambil nama kelas untuk informasi di halaman dashboard siswa
        $namaKelas = $siswa->kelas->nama_kelas ?? 'Kelas Tidak Diketahui';

        return view('siswa.jadwal.index', compact('jadwals', 'namaKelas'));
    }
}