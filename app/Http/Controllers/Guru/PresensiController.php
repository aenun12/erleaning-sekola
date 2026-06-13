<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        
        $jadwalGuru = Jadwal::where('guru_id', $guru->id)->get();
        $kelasIds = $jadwalGuru->pluck('kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->get();
        $kelas_id = $request->get('kelas_id', $kelasList->first()->id ?? null);

        $mapelIds = $kelas_id ? $jadwalGuru->where('kelas_id', $kelas_id)->pluck('mapel_id')->unique() : $jadwalGuru->pluck('mapel_id')->unique();
        $mapelList = MataPelajaran::whereIn('id', $mapelIds)->get();
        $mapel_id = $request->get('mapel_id', $mapelList->first()->id ?? null);
        
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d')); 
        
        $siswas = collect();
        $presensiHariIni = [];
        $validJadwal = false;

        if ($kelas_id && $mapel_id) {
            $validJadwal = Jadwal::where('guru_id', $guru->id)->where('kelas_id', $kelas_id)->where('mapel_id', $mapel_id)->exists();
            
            if ($validJadwal) {
                $siswas = Siswa::where('kelas_id', $kelas_id)->orderBy('nama')->get();
                $dataPresensi = Presensi::whereIn('siswa_id', $siswas->pluck('id'))
                                        ->where('mapel_id', $mapel_id)
                                        ->where('tanggal', $tanggal)
                                        ->get();
                
                foreach ($dataPresensi as $p) {
                    $presensiHariIni[$p->siswa_id] = $p;
                }
            }
        }

        return view('guru.presensi.index', compact('kelasList', 'mapelList', 'kelas_id', 'mapel_id', 'tanggal', 'siswas', 'presensiHariIni', 'validJadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id', // Harus mengirim mapel
            'presensi' => 'required|array',
        ]);

        foreach ($request->presensi as $siswa_id => $data) {
            Presensi::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'mapel_id' => $request->mapel_id,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Data presensi berhasil disimpan!');
    }
}