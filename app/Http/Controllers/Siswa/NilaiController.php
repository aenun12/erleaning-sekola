<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use App\Models\MataPelajaran;
use App\Models\Jadwal;

class NilaiController extends Controller
{
    // Bobot Kriteria SAW
    private $w_c1 = 0.7; // 70% Nilai Akademik
    private $w_c2 = 0.3; // 30% Kedisiplinan

    // Menampilkan Daftar Mata Pelajaran & Nilai Akhir
    public function index()
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
        $kelas_id = $siswa->kelas_id;

        // Ambil semua mapel yang memiliki tugas di kelas ini
        $mapelIds = Tugas::where('kelas_id', $kelas_id)->pluck('mapel_id')->unique();
        $mapels = MataPelajaran::whereIn('id', $mapelIds)->get();

        $rekapMapel = [];

        foreach ($mapels as $mapel) {
            // Hitung SAW untuk mapel ini
            $sawResult = $this->calculateSAW($siswa, $mapel);

            // Ambil jadwal untuk mencari guru pengajar
            $jadwal = Jadwal::with('guru')
                ->where('kelas_id', $kelas_id)
                ->where('mapel_id', $mapel->id)
                ->first();

            // PERBAIKAN: Mengambil nama dari tabel Guru (guru->nama), BUKAN User (user->name)
            // Menggunakan Null Safe Operator (?->) agar tidak error jika jadwal kosong
            $namaGuru = $jadwal?->guru?->nama ?? 'Guru Belum Diatur';
            $kodeMapel = $mapel->kode_mapel ?? 'MP' . str_pad($mapel->id, 3, '0', STR_PAD_LEFT);
            
            $rekapMapel[] = [
                'id' => $mapel->id,
                'nama_mapel' => $mapel->nama_mapel,
                'kode_mapel' => $kodeMapel,   
                'nama_guru'  => $namaGuru,    
                'skor_akhir' => $sawResult ? $sawResult['skor_akhir'] : 0,
                'rank' => $sawResult ? $sawResult['rank'] : '-',
            ];
        }

        return view('siswa.nilai.index', compact('rekapMapel'));
    }

    // Menampilkan Detail Perhitungan SAW & Riwayat Tugas per Mapel
    public function show($mapel_id)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
        $mapel = MataPelajaran::findOrFail($mapel_id);

        $sawDetail = $this->calculateSAW($siswa, $mapel);
        
        // Ambil detail riwayat tugas untuk mapel ini
        $pengumpulans = PengumpulanTugas::with(['nilai', 'tugas'])
            ->where('siswa_id', $siswa->id)
            ->whereHas('tugas', function($q) use ($mapel_id) {
                $q->where('mapel_id', $mapel_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.nilai.show', compact('sawDetail', 'pengumpulans', 'mapel'));
    }

    // Fungsi Private untuk Menghitung SAW
    private function calculateSAW($siswa, $mapel)
    {
        $kelas_id = $siswa->kelas_id;
        $allSiswas = Siswa::where('kelas_id', $kelas_id)->get();
        $totalTugasMapel = Tugas::where('kelas_id', $kelas_id)->where('mapel_id', $mapel->id)->count();

        if ($totalTugasMapel == 0) return null;

        $matrix = [];
        $max_c1 = 0;
        $max_c2 = 0;

        foreach ($allSiswas as $s) {
            // Kriteria 1 (C1): Rata-rata Nilai Tugas
            $avgNilai = Nilai::whereHas('pengumpulan', function($q) use ($s, $mapel) {
                $q->where('siswa_id', $s->id)
                  ->whereHas('tugas', function($q2) use ($mapel) {
                      $q2->where('mapel_id', $mapel->id);
                  });
            })->avg('nilai') ?? 0;

            // Kriteria 2 (C2): Kedisiplinan Waktu (Persentase)
            $tepatWaktu = PengumpulanTugas::where('siswa_id', $s->id)
                ->whereHas('tugas', function($q) use ($mapel) {
                    $q->where('mapel_id', $mapel->id);
                })->get()->filter(function($pengumpulan) {
                    return $pengumpulan->created_at <= Carbon::parse($pengumpulan->tugas->batas_waktu)->endOfDay();
                })->count();

            $persentaseDisiplin = $totalTugasMapel > 0 ? ($tepatWaktu / $totalTugasMapel) * 100 : 0;

            $matrix[$s->id] = [
                'c1' => floatval($avgNilai),
                'c2' => floatval($persentaseDisiplin)
            ];

            if ($matrix[$s->id]['c1'] > $max_c1) $max_c1 = $matrix[$s->id]['c1'];
            if ($matrix[$s->id]['c2'] > $max_c2) $max_c2 = $matrix[$s->id]['c2'];
        }

        $max_c1 = $max_c1 == 0 ? 1 : $max_c1;
        $max_c2 = $max_c2 == 0 ? 1 : $max_c2;

        $my_c1 = $matrix[$siswa->id]['c1'];
        $my_c2 = $matrix[$siswa->id]['c2'];

        $norm_c1 = $my_c1 / $max_c1;
        $norm_c2 = $my_c2 / $max_c2;

        $nilai_v = ($norm_c1 * $this->w_c1) + ($norm_c2 * $this->w_c2);
        $skor_akhir = $nilai_v * 100;

        // Ranking Kelas
        $semua_v = [];
        foreach ($allSiswas as $s) {
            $n_c1 = $matrix[$s->id]['c1'] / $max_c1;
            $n_c2 = $matrix[$s->id]['c2'] / $max_c2;
            $semua_v[$s->id] = ($n_c1 * $this->w_c1) + ($n_c2 * $this->w_c2);
        }
        arsort($semua_v);
        $rank = array_search($siswa->id, array_keys($semua_v)) + 1;

        return [
            'c1_nilai' => round($my_c1, 1),
            'c2_nilai' => round($my_c2, 1),
            'max_c1' => round($max_c1, 1),
            'max_c2' => round($max_c2, 1),
            'norm_c1' => round($norm_c1, 2),
            'norm_c2' => round($norm_c2, 2),
            'hasil_v' => round($nilai_v, 3),
            'skor_akhir' => round($skor_akhir, 1),
            'rank' => $rank,
            'total_siswa' => $allSiswas->count(),
            'w_c1' => $this->w_c1,
            'w_c2' => $this->w_c2,
        ];
    }
}