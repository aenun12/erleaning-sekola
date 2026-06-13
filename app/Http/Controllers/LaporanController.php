<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas', 'asc')->get();
        $tahunAjaranList = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        $dataLaporan = null;
        $selectedKelasId = null;
        $namaKelasLabel = null;
        $selectedTA = null;

        // Jika filter diisi
        if ($request->has('kelas_id') && $request->has('tahun_ajaran_id')) {
            $selectedKelasId = $request->kelas_id;
            $selectedTA = TahunAjaran::findOrFail($request->tahun_ajaran_id);
            
            $query = DB::table('siswas')
                ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->leftJoin('pengumpulan_tugas', 'siswas.id', '=', 'pengumpulan_tugas.siswa_id')
                ->leftJoin('nilais', 'pengumpulan_tugas.id', '=', 'nilais.pengumpulan_id')
                ->leftJoin('presensis', 'siswas.id', '=', 'presensis.siswa_id')
                ->select(
                    'siswas.nis',
                    'siswas.nama',
                    'kelas.nama_kelas',
                    DB::raw('COALESCE(AVG(nilais.nilai), 0) as rata_nilai'),
                    DB::raw('COUNT(DISTINCT CASE WHEN presensis.status = "hadir" THEN presensis.id END) as total_hadir')
                )
                ->groupBy('siswas.id', 'siswas.nis', 'siswas.nama', 'kelas.nama_kelas');

            // Cek apakah milih "Semua Kelas" atau kelas spesifik
            if ($selectedKelasId !== 'semua') {
                $query->where('siswas.kelas_id', $selectedKelasId);
                $namaKelasLabel = Kelas::findOrFail($selectedKelasId)->nama_kelas;
            } else {
                $namaKelasLabel = 'Semua Kelas';
            }

            // Urutkan berdasarkan nama kelas, lalu nama siswa
            $dataLaporan = $query->orderBy('kelas.nama_kelas', 'asc')
                                 ->orderBy('siswas.nama', 'asc')
                                 ->get();
        }

        return view('admin.laporan.index', compact('kelasList', 'tahunAjaranList', 'dataLaporan', 'selectedKelasId', 'namaKelasLabel', 'selectedTA'));
    }

    public function unduhExcel(Request $request)
    {
        // Validasi tidak pakai 'exists:kelas,id' lagi karena value bisa 'semua'
        $request->validate([
            'kelas_id' => 'required',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $selectedKelasId = $request->kelas_id;
        $ta = TahunAjaran::findOrFail($request->tahun_ajaran_id);
        
        $query = DB::table('siswas')
            ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->leftJoin('pengumpulan_tugas', 'siswas.id', '=', 'pengumpulan_tugas.siswa_id')
            ->leftJoin('nilais', 'pengumpulan_tugas.id', '=', 'nilais.pengumpulan_id')
            ->leftJoin('presensis', 'siswas.id', '=', 'presensis.siswa_id')
            ->select(
                'siswas.nis',
                'siswas.nama',
                'kelas.nama_kelas',
                DB::raw('COALESCE(AVG(nilais.nilai), 0) as rata_nilai'),
                DB::raw('COUNT(DISTINCT CASE WHEN presensis.status = "hadir" THEN presensis.id END) as total_hadir')
            )
            ->groupBy('siswas.id', 'siswas.nis', 'siswas.nama', 'kelas.nama_kelas');

        if ($selectedKelasId !== 'semua') {
            $query->where('siswas.kelas_id', $selectedKelasId);
            $namaKelasLabel = Kelas::findOrFail($selectedKelasId)->nama_kelas;
        } else {
            $namaKelasLabel = 'Semua Kelas';
        }

        $dataLaporan = $query->orderBy('kelas.nama_kelas', 'asc')->orderBy('siswas.nama', 'asc')->get();

        $fileName = 'Laporan_Akademik_' . str_replace(' ', '_', $namaKelasLabel) . '_' . date('Ymd') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($dataLaporan, $namaKelasLabel, $ta) {
            $file = fopen('php://output', 'w');
            
            // Kop Dokumen Excel
            fputcsv($file, ['REKAPITULASI HASIL BELAJAR & PRESENSI SISWA']);
            fputcsv($file, ['SMK MATHLA\'UL ANWAR']);
            fputcsv($file, ['']);
            fputcsv($file, ['Tahun Ajaran', $ta->tahun_ajaran]);
            fputcsv($file, ['Semester', ucfirst($ta->semester)]);
            fputcsv($file, ['Kelas', $namaKelasLabel]);
            fputcsv($file, ['Tanggal Unduh', date('d-m-Y H:i')]);
            fputcsv($file, ['']);
            
            // Header Tabel
            fputcsv($file, ['No', 'NIS', 'Nama Lengkap Siswa', 'Kelas', 'Total Kehadiran (Hadir)', 'Rata-Rata Nilai', 'Keterangan Akademik']);

            foreach ($dataLaporan as $index => $row) {
                $keterangan = $row->rata_nilai >= 75 ? 'TUNTAS' : 'BELUM TUNTAS';
                fputcsv($file, [
                    $index + 1,
                    $row->nis,
                    $row->nama,
                    $row->nama_kelas,
                    $row->total_hadir . ' Hari',
                    number_format($row->rata_nilai, 2),
                    $keterangan
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function cetakPdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $selectedKelasId = $request->kelas_id;
        $ta = TahunAjaran::findOrFail($request->tahun_ajaran_id);
        
        $query = DB::table('siswas')
            ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->leftJoin('pengumpulan_tugas', 'siswas.id', '=', 'pengumpulan_tugas.siswa_id')
            ->leftJoin('nilais', 'pengumpulan_tugas.id', '=', 'nilais.pengumpulan_id')
            ->leftJoin('presensis', 'siswas.id', '=', 'presensis.siswa_id')
            ->select(
                'siswas.nis',
                'siswas.nama',
                'kelas.nama_kelas',
                DB::raw('COALESCE(AVG(nilais.nilai), 0) as rata_nilai'),
                DB::raw('COUNT(DISTINCT CASE WHEN presensis.status = "hadir" THEN presensis.id END) as total_hadir')
            )
            ->groupBy('siswas.id', 'siswas.nis', 'siswas.nama', 'kelas.nama_kelas');

        if ($selectedKelasId !== 'semua') {
            $query->where('siswas.kelas_id', $selectedKelasId);
            $namaKelasLabel = Kelas::findOrFail($selectedKelasId)->nama_kelas;
        } else {
            $namaKelasLabel = 'Semua Kelas';
        }

        $dataLaporan = $query->orderBy('kelas.nama_kelas', 'asc')->orderBy('siswas.nama', 'asc')->get();

        return view('admin.laporan.print', compact('namaKelasLabel', 'ta', 'dataLaporan'));
    }
}