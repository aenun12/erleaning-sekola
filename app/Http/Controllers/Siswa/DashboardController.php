<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Tugas;
use App\Models\Nilai;
use App\Models\MataPelajaran;
use App\Models\PengumpulanTugas;

class DashboardController extends Controller
{
    private $w_c1 = 0.7; // 70% Nilai Akademik
    private $w_c2 = 0.3; // 30% Kedisiplinan

    public function index()
    {
        $user = Auth::user();
        $siswa = Siswa::with('kelas')->where('user_id', $user->id)->firstOrFail();
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');
        
        $jadwalHariIni = Jadwal::with(['mapel', 'guru'])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('hari', $hariIni)
            ->orderBy('periode_start', 'asc')
            ->get();

        $mapelIdsDiJadwal = Jadwal::where('kelas_id', $siswa->kelas_id)
                                ->pluck('mapel_id')
                                ->unique(); 
        
        $totalMapel = $mapelIdsDiJadwal->count();
        
        $tugasBelumSelesai = Tugas::where('kelas_id', $siswa->kelas_id)
            ->whereDoesntHave('pengumpulan', function($query) use ($siswa) {
                $query->where('siswa_id', $siswa->id);
            })
            ->count();
        
        $rataRataKeseluruhan = Nilai::whereHas('pengumpulan', function($query) use ($siswa) {
            $query->where('siswa_id', $siswa->id);
        })->avg('nilai');
        
        $rataRataNilai = $rataRataKeseluruhan ? round($rataRataKeseluruhan, 1) : 0;

        $mapelsForChart = MataPelajaran::whereIn('id', $mapelIdsDiJadwal)->get();
        $chartLabels = [];
        $chartData = [];

        foreach ($mapelsForChart as $mapel) {
            $chartLabels[] = $mapel->nama_mapel; 
            
            $avgMapel = Nilai::whereHas('pengumpulan', function($query) use ($siswa, $mapel) {
                $query->where('siswa_id', $siswa->id)
                      ->whereHas('tugas', function($q) use ($mapel) {
                          $q->where('mapel_id', $mapel->id);
                      });
            })->avg('nilai');
            
            $chartData[] = $avgMapel ? round($avgMapel, 1) : 0;
        }

        if (empty($chartLabels)) {
            $chartLabels = ['Belum Ada Jadwal'];
            $chartData = [0];
        }

        // =====================================================================
        // FITUR BARU: Hitung Ranking Kumulatif Kelas (SPK SAW)
        // =====================================================================
        $rankingSiswa = 0;
        $totalSiswaDiKelas = 0;
        
        if ($mapelIdsDiJadwal->isNotEmpty()) {
            $hasilRanking = $this->calculateSAWKelas($siswa->kelas_id, $mapelIdsDiJadwal->toArray());
            $totalSiswaDiKelas = count($hasilRanking);
            
            // Cari posisi rank siswa yang sedang login
            foreach ($hasilRanking as $rank) {
                if ($rank['siswa_id'] == $siswa->id) {
                    $rankingSiswa = $rank['rank'];
                    break;
                }
            }
        }

        return view('siswa.dashboard', compact(
            'siswa', 
            'jadwalHariIni', 
            'hariIni',
            'totalMapel',
            'tugasBelumSelesai',
            'rataRataNilai',
            'chartLabels',
            'chartData',
            'rankingSiswa',
            'totalSiswaDiKelas'
        ));
    }

    /**
     * Menghitung Peringkat Keseluruhan Siswa di Kelas (Semua Mapel Aktif)
     */
    private function calculateSAWKelas($kelas_id, $mapel_ids)
    {
        $allSiswas = Siswa::where('kelas_id', $kelas_id)->get();
        $totalTugasSemuaMapel = Tugas::where('kelas_id', $kelas_id)->whereIn('mapel_id', $mapel_ids)->count();

        if ($totalTugasSemuaMapel == 0 || $allSiswas->isEmpty()) return [];

        $matrix = []; $max_c1 = 0; $max_c2 = 0;

        foreach ($allSiswas as $s) {
            // C1 Kumulatif (Rata-rata semua nilai tugas yang ada di jadwalnya)
            $avgNilai = Nilai::whereHas('pengumpulan', function($q) use ($s, $mapel_ids) {
                $q->where('siswa_id', $s->id)->whereHas('tugas', function($q2) use ($mapel_ids) {
                      $q2->whereIn('mapel_id', $mapel_ids);
                });
            })->avg('nilai') ?? 0;

            // C2 Kumulatif (Persentase Kumpul Tepat Waktu dari semua mapel)
            $tepatWaktu = PengumpulanTugas::where('siswa_id', $s->id)
                ->whereHas('tugas', function($q) use ($mapel_ids) { $q->whereIn('mapel_id', $mapel_ids); })
                ->get()->filter(function($p) { return $p->created_at <= $p->tugas->batas_waktu; })->count();

            $persentaseDisiplin = ($tepatWaktu / $totalTugasSemuaMapel) * 100;

            $matrix[$s->id] = ['siswa_id' => $s->id, 'c1' => floatval($avgNilai), 'c2' => floatval($persentaseDisiplin)];
            if ($matrix[$s->id]['c1'] > $max_c1) $max_c1 = $matrix[$s->id]['c1'];
            if ($matrix[$s->id]['c2'] > $max_c2) $max_c2 = $matrix[$s->id]['c2'];
        }

        $max_c1 = $max_c1 == 0 ? 1 : $max_c1; $max_c2 = $max_c2 == 0 ? 1 : $max_c2;
        $hasilAkhir = [];

        foreach ($matrix as $id => $data) {
            $norm_c1 = $data['c1'] / $max_c1;
            $norm_c2 = $data['c2'] / $max_c2;
            $skor_akhir = (($norm_c1 * $this->w_c1) + ($norm_c2 * $this->w_c2)) * 100;

            $hasilAkhir[] = ['siswa_id' => $data['siswa_id'], 'skor_akhir' => round($skor_akhir, 2)];
        }

        usort($hasilAkhir, function($a, $b) { return $b['skor_akhir'] <=> $a['skor_akhir']; });
        
        $rank = 1; 
        foreach ($hasilAkhir as $key => $val) { 
            $hasilAkhir[$key]['rank'] = $rank++; 
        }
        
        return $hasilAkhir;
    }
}