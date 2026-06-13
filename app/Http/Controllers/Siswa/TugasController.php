<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;

class TugasController extends Controller
{
    // Menampilkan daftar tugas untuk kelas siswa
    public function index()
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();

        // Ambil tugas berdasarkan kelas siswa, beserta relasi mapel dan status pengumpulan
        $tugas = Tugas::with(['mapel', 'pengumpulan' => function($query) use ($siswa) {
                $query->where('siswa_id', $siswa->id);
            }])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('batas_waktu', 'desc')
            ->get();

        return view('siswa.tugas.index', compact('tugas'));
    }

    // Menampilkan detail tugas dan form upload
    public function show($id)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
        
        $tugas = Tugas::with('mapel')->findOrFail($id);

        // Pastikan tugas ini benar-benar untuk kelas siswa tersebut
        if ($tugas->kelas_id != $siswa->kelas_id) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }

        // Cek apakah siswa sudah mengumpulkan tugas ini
        $pengumpulan = PengumpulanTugas::with('nilai')
            ->where('tugas_id', $id)
            ->where('siswa_id', $siswa->id)
            ->first();

        return view('siswa.tugas.show', compact('tugas', 'pengumpulan'));
    }

    // Memproses unggahan tugas siswa
    public function store(Request $request, $id)
    {
        $request->validate([
            'file_tugas' => 'required|mimes:pdf,doc,docx,zip,rar,png,jpg|max:5120',
        ]);

        $siswa = Siswa::where('user_id', Auth::id())->firstOrFail();
        $tugas = Tugas::findOrFail($id);

        if (now()->startOfDay() > \Carbon\Carbon::parse($tugas->batas_waktu)->endOfDay()) {
            return back()->with('error', 'Gagal: Batas waktu pengumpulan tugas telah berakhir.');
        }

        if ($request->hasFile('file_tugas')) {
            $file = $request->file('file_tugas');
            $filename = time() . '_' . $siswa->nis . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            
            // Simpan ke storage/app/public/pengumpulan dan ambil path-nya
            $filePath = $file->storeAs('pengumpulan', $filename, 'public');
            
            // KUNCI PERBAIKAN: Gunakan 'file_path' sesuai Model PengumpulanTugas
            PengumpulanTugas::create([
                'tugas_id' => $tugas->id,
                'siswa_id' => $siswa->id,
                'file_path' => $filePath, 
            ]);

            return redirect()->route('siswa.tugas.show', $id)->with('success', 'Tugas berhasil dikumpulkan!');
        }

        return back()->with('error', 'Terjadi kesalahan saat mengunggah file.');
    }
}