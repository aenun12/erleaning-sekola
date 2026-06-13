<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\Jadwal;
use App\Models\MataPelajaran;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();

        // Cari Mapel apa saja yang dipelajari siswa ini berdasarkan jadwal di kelasnya
        $jadwalSiswa = Jadwal::with('mapel')->where('kelas_id', $siswa->kelas_id)->get();
        $mapelList = $jadwalSiswa->pluck('mapel')->unique('id');

        // Filter Dropdown
        $mapel_id = $request->get('mapel_id', $mapelList->first()->id ?? null);
        
        $presensis = collect();
        $hadir = 0; $izin = 0; $sakit = 0; $alfa = 0; $totalPertemuan = 0; $persentase = 0;
        
        if ($mapel_id) {
            $presensis = Presensi::where('siswa_id', $siswa->id)
                ->where('mapel_id', $mapel_id)
                ->orderBy('tanggal', 'desc')
                ->get();

            $totalPertemuan = $presensis->count();
            $hadir = $presensis->where('status', 'hadir')->count();
            $izin = $presensis->where('status', 'izin')->count();
            $sakit = $presensis->where('status', 'sakit')->count();
            $alfa = $presensis->where('status', 'alfa')->count();

            $persentase = $totalPertemuan > 0 ? round(($hadir / $totalPertemuan) * 100, 1) : 0;
        }

        return view('siswa.presensi.index', compact(
            'mapelList', 'mapel_id', 
            'presensis', 'hadir', 'izin', 'sakit', 'alfa', 'totalPertemuan', 'persentase'
        ));
    }
}