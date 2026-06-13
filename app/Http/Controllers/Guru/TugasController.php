<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Tugas;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use App\Models\Siswa;

class TugasController extends Controller
{
    public function index()
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        
        // Ambil tugas beserta jumlah siswa yang sudah mengumpulkan
        $tugas = Tugas::with(['kelas', 'mapel'])
            ->withCount('pengumpulan') // Menghitung total pengumpulan otomatis
            ->where('guru_id', $guru->id)
            ->latest()
            ->get();

        return view('guru.tugas.index', compact('tugas'));
    }

    public function create()
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        $jadwals = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get()->unique(function ($item) {
            return $item->kelas_id . '-' . $item->mapel_id;
        });

        return view('guru.tugas.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_info' => 'required',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'batas_waktu' => 'required|date|after:now', // Validasi: batas waktu harus di masa depan
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,zip|max:10240',
        ]);

        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        list($kelas_id, $mapel_id) = explode('|', $request->jadwal_info);

        $filePath = null;
        if ($request->hasFile('file_tugas')) {
            $file = $request->file('file_tugas');
            $filePath = $file->storeAs('tugas_files', time() . '_' . $file->getClientOriginalName(), 'public');
        }

        Tugas::create([
            'guru_id' => $guru->id,
            'kelas_id' => $kelas_id,
            'mapel_id' => $mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'batas_waktu' => $request->batas_waktu,
            'file_path' => $filePath,
        ]);

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dibuat dan dibagikan ke siswa!');
    }

    public function destroy(Tugas $tuga) // Laravel mengenali singular "tugas" sebagai "tuga" secara default route resource, jadi kita biarkan argumennya $tuga
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($tuga->guru_id !== $guru->id) abort(403);

        if ($tuga->file_path && Storage::disk('public')->exists($tuga->file_path)) {
            Storage::disk('public')->delete($tuga->file_path);
        }
        $tuga->delete();

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dihapus!');
    }

    public function show(Tugas $tuga) // Ingat, paramaternya $tuga karena singular resource laravel
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($tuga->guru_id !== $guru->id) abort(403);

        $tuga->load(['kelas', 'mapel']);

        // Ambil daftar seluruh siswa di kelas tersebut
        $siswas = Siswa::where('kelas_id', $tuga->kelas_id)->orderBy('nama', 'asc')->get();

        // Ambil semua data pengumpulan untuk tugas ini, beserta nilai jika sudah dinilai
        $pengumpulans = PengumpulanTugas::with('nilai')
            ->where('tugas_id', $tuga->id)
            ->get()
            ->keyBy('siswa_id'); // Jadikan siswa_id sebagai key array agar mudah dicari

        return view('guru.tugas.show', compact('tuga', 'siswas', 'pengumpulans'));
    }

    public function nilai(Request $request, Tugas $tuga)
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($tuga->guru_id !== $guru->id) abort(403);

        $request->validate([
            'pengumpulan_id' => 'required|exists:pengumpulan_tugas,id',
            // KUNCI PERBAIKAN: Ubah 'angka' menjadi 'nilai'
            'nilai' => 'required|numeric|min:0|max:100', 
        ]);

        // Simpan hanya data yang ada di $fillable Model Nilai.php
        Nilai::updateOrCreate(
            [
                'pengumpulan_id' => $request->pengumpulan_id,
            ],
            [
                'nilai' => $request->nilai, // Menggunakan 'nilai', bukan 'angka'
            ]
        );

        return back()->with('success', 'Nilai berhasil disimpan!');
    }

    public function edit(Tugas $tuga)
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($tuga->guru_id !== $guru->id) abort(403);

        // Ambil jadwal untuk dropdown pilihan
        $jadwals = Jadwal::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get()->unique(function ($item) {
            return $item->kelas_id . '-' . $item->mapel_id;
        });

        return view('guru.tugas.edit', compact('tuga', 'jadwals'));
    }

    public function update(Request $request, Tugas $tuga)
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($tuga->guru_id !== $guru->id) abort(403);

        $request->validate([
            'jadwal_info' => 'required',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'batas_waktu' => 'required|date',
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,zip|max:10240',
        ]);

        list($kelas_id, $mapel_id) = explode('|', $request->jadwal_info);

        // Update File Jika Ada yang Baru Diupload
        if ($request->hasFile('file_tugas')) {
            // Hapus file lama jika ada
            if ($tuga->file_path && Storage::disk('public')->exists($tuga->file_path)) {
                Storage::disk('public')->delete($tuga->file_path);
            }
            $file = $request->file('file_tugas');
            $tuga->file_path = $file->storeAs('tugas_files', time() . '_' . $file->getClientOriginalName(), 'public');
        }

        // Simpan perubahan ke Database
        $tuga->update([
            'kelas_id' => $kelas_id,
            'mapel_id' => $mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'batas_waktu' => $request->batas_waktu,
        ]);

        return redirect()->route('guru.tugas.index')->with('success', 'Perubahan tugas berhasil disimpan!');
    }
}