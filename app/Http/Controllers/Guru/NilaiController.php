<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Tugas;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\Jadwal; // <-- WAJIB DITAMBAHKAN

class NilaiController extends Controller
{
    private $w_c1 = 0.7; // 70% Nilai Akademik
    private $w_c2 = 0.3; // 30% Kedisiplinan

    public function index(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->firstOrFail();

        // 1. Tarik HANYA jadwal yang ditugaskan kepada Guru yang sedang login
        $jadwalGuru = Jadwal::where('guru_id', $guru->id)->get();

        // 2. Filter Dropdown: Hanya tampilkan Kelas dan Mapel sesuai jadwal
        $kelasIds = $jadwalGuru->pluck('kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->get();

        $kelas_id = $request->get('kelas_id', $kelasList->first()->id ?? null);

        // Mapel juga menyesuaikan (Jika kelas dipilih, tampilkan mapel khusus di kelas itu)
        $mapelIds = $kelas_id 
            ? $jadwalGuru->where('kelas_id', $kelas_id)->pluck('mapel_id')->unique()
            : $jadwalGuru->pluck('mapel_id')->unique();
            
        $mapelList = MataPelajaran::whereIn('id', $mapelIds)->get();
        $mapel_id = $request->get('mapel_id', $mapelList->first()->id ?? null);

        $rankingData = [];
        $validJadwal = false;

        if ($kelas_id && $mapel_id) {
            // 3. Keamanan Tambahan: Verifikasi apakah kombinasi Kelas & Mapel benar-benar valid di jadwal guru ini
            $validJadwal = Jadwal::where('guru_id', $guru->id)
                                 ->where('kelas_id', $kelas_id)
                                 ->where('mapel_id', $mapel_id)
                                 ->exists();

            if ($validJadwal) {
                $rankingData = $this->calculateSAWForClass($kelas_id, $mapel_id);
            }
        }

        return view('guru.nilai.index', compact('kelasList', 'mapelList', 'kelas_id', 'mapel_id', 'rankingData', 'validJadwal'));
    }

    public function rekap(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->firstOrFail();

        $jadwalGuru = Jadwal::where('guru_id', $guru->id)->get();

        $kelasIds = $jadwalGuru->pluck('kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->get();

        $kelas_id = $request->get('kelas_id');
        
        $mapelIds = $kelas_id 
            ? $jadwalGuru->where('kelas_id', $kelas_id)->pluck('mapel_id')->unique()
            : $jadwalGuru->pluck('mapel_id')->unique();
            
        $mapelList = MataPelajaran::whereIn('id', $mapelIds)->get();
        $mapel_id = $request->get('mapel_id');
        
        $siswas = [];
        $tugas_list = [];
        $matriks_nilai = [];
        $validJadwal = false;

        if ($kelas_id && $mapel_id) {
            $validJadwal = Jadwal::where('guru_id', $guru->id)
                                 ->where('kelas_id', $kelas_id)
                                 ->where('mapel_id', $mapel_id)
                                 ->exists();

            if ($validJadwal) {
                $siswas = Siswa::with('user')->where('kelas_id', $kelas_id)->get();
                $tugas_list = Tugas::where('kelas_id', $kelas_id)->where('mapel_id', $mapel_id)->get();

                foreach ($siswas as $siswa) {
                    foreach ($tugas_list as $tugas) {
                        $pengumpulan = PengumpulanTugas::where('siswa_id', $siswa->id)
                                        ->where('tugas_id', $tugas->id)->first();
                        
                        if ($pengumpulan) {
                            $nilai = Nilai::where('pengumpulan_id', $pengumpulan->id)->first();
                            $matriks_nilai[$siswa->id][$tugas->id] = $nilai ? $nilai->nilai : '';
                        } else {
                            $matriks_nilai[$siswa->id][$tugas->id] = '';
                        }
                    }
                }
            }
        }

        return view('guru.nilai.rekap', compact('kelasList', 'mapelList', 'kelas_id', 'mapel_id', 'siswas', 'tugas_list', 'matriks_nilai', 'validJadwal'));
    }

    public function storeManual(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->firstOrFail();

        $kelas_id = $request->input('kelas_id');
        $mapel_id = $request->input('mapel_id');
        
        // Proteksi Lapis Terakhir (Backend): Mencegah aksi simpan jika guru mengakali inspect element
        $validJadwal = Jadwal::where('guru_id', $guru->id)
                             ->where('kelas_id', $kelas_id)
                             ->where('mapel_id', $mapel_id)
                             ->exists();

        if (!$validJadwal) {
            return redirect()->back()->with('error', 'Akses Ditolak! Anda tidak memiliki otoritas jadwal untuk menilai kelas ini.');
        }

        $nilais = $request->input('nilai'); 

        if (!$nilais) {
            return redirect()->back()->with('error', 'Tidak ada data nilai yang diproses.');
        }

        foreach ($nilais as $siswa_id => $tugas_data) {
            foreach ($tugas_data as $tugas_id => $skor) {
                if ($skor !== null && $skor !== '') {
                    $pengumpulan = PengumpulanTugas::firstOrCreate(
                        ['siswa_id' => $siswa_id, 'tugas_id' => $tugas_id],
                        ['file_tugas' => '-', 'catatan' => 'Diinput manual oleh Guru']
                    );

                    Nilai::updateOrCreate(
                        ['pengumpulan_id' => $pengumpulan->id],
                        ['nilai' => $skor, 'komentar_guru' => 'Dinilai dari buku rekap']
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Seluruh matriks nilai berhasil disimpan ke database!');
    }

    private function calculateSAWForClass($kelas_id, $mapel_id)
    {
        // (Isi fungsi ini tetap persis sama seperti kodingan sebelumnya, tidak ada yang diubah)
        $allSiswas = Siswa::with('user')->where('kelas_id', $kelas_id)->get();
        $totalTugasMapel = Tugas::where('kelas_id', $kelas_id)->where('mapel_id', $mapel_id)->count();

        if ($totalTugasMapel == 0 || $allSiswas->isEmpty()) return [];

        $matrix = []; $max_c1 = 0; $max_c2 = 0;

        foreach ($allSiswas as $s) {
            $avgNilai = Nilai::whereHas('pengumpulan', function($q) use ($s, $mapel_id) {
                $q->where('siswa_id', $s->id)->whereHas('tugas', function($q2) use ($mapel_id) {
                      $q2->where('mapel_id', $mapel_id);
                });
            })->avg('nilai') ?? 0;

            $tepatWaktu = PengumpulanTugas::where('siswa_id', $s->id)
                ->whereHas('tugas', function($q) use ($mapel_id) { $q->where('mapel_id', $mapel_id); })
                ->get()->filter(function($p) { return $p->created_at <= $p->tugas->batas_waktu; })->count();

            $persentaseDisiplin = ($tepatWaktu / $totalTugasMapel) * 100;

            $matrix[$s->id] = ['siswa' => $s, 'c1' => floatval($avgNilai), 'c2' => floatval($persentaseDisiplin)];
            if ($matrix[$s->id]['c1'] > $max_c1) $max_c1 = $matrix[$s->id]['c1'];
            if ($matrix[$s->id]['c2'] > $max_c2) $max_c2 = $matrix[$s->id]['c2'];
        }

        $max_c1 = $max_c1 == 0 ? 1 : $max_c1; $max_c2 = $max_c2 == 0 ? 1 : $max_c2;
        $hasilAkhir = [];

        foreach ($matrix as $id => $data) {
            $norm_c1 = $data['c1'] / $max_c1;
            $norm_c2 = $data['c2'] / $max_c2;
            $skor_akhir = (($norm_c1 * $this->w_c1) + ($norm_c2 * $this->w_c2)) * 100;

            $hasilAkhir[] = ['siswa' => $data['siswa'], 'c1_asli' => round($data['c1'], 1), 'c2_asli' => round($data['c2'], 1), 'skor_akhir' => round($skor_akhir, 2)];
        }

        usort($hasilAkhir, function($a, $b) { return $b['skor_akhir'] <=> $a['skor_akhir']; });
        $rank = 1; foreach ($hasilAkhir as $key => $val) { $hasilAkhir[$key]['rank'] = $rank++; }
        return $hasilAkhir;
    }
}