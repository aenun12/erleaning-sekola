<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Materi;
use App\Models\Guru;
use App\Models\Jadwal;

class MateriController extends Controller
{
    public function index()
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        
        // Ambil materi yang diupload oleh guru ini, beserta relasi kelas & mapel
        $materis = Materi::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->latest()
            ->get();

        return view('guru.materi.index', compact('materis'));
    }

    public function create()
    {
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        
        // Ambil jadwal mengajar guru ini agar dropdown hanya menampilkan kelas & mapel miliknya
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->get()
            ->unique(function ($item) {
                return $item->kelas_id . '-' . $item->mapel_id;
            });

        return view('guru.materi.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_info' => 'required', // Format: kelas_id|mapel_id
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,zip|max:10240', // Maks 10MB
        ]);

        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        
        // Pecah jadwal_info menjadi kelas_id dan mapel_id
        list($kelas_id, $mapel_id) = explode('|', $request->jadwal_info);

        // Upload File
        $filePath = null;
        if ($request->hasFile('file_materi')) {
            $file = $request->file('file_materi');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('materi_files', $fileName, 'public');
        }

        // Simpan ke database
        Materi::create([
            'guru_id' => $guru->id,
            'kelas_id' => $kelas_id,
            'mapel_id' => $mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
        ]);

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diunggah!');
    }

    public function destroy(Materi $materi)
    {
        // Pastikan hanya guru yang bersangkutan yang bisa menghapus
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($materi->guru_id !== $guru->id) {
            abort(403);
        }

        // Hapus file fisik jika ada
        if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil dihapus!');
    }

    public function show(Materi $materi)
    {
        // Pastikan materi ini milik guru yang sedang login
        $guru = \App\Models\Guru::where('user_id', \Illuminate\Support\Facades\Auth::id())->firstOrFail();
        if ($materi->guru_id !== $guru->id) {
            abort(403, 'Akses Ditolak.');
        }

        // Muat relasi kelas dan mapel agar datanya bisa ditampilkan
        $materi->load(['kelas', 'mapel']);

        return view('guru.materi.show', compact('materi'));
    }

    public function edit(Materi $materi)
    {
        // Pastikan hanya guru yang bersangkutan yang bisa mengedit
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($materi->guru_id !== $guru->id) {
            abort(403, 'Akses Ditolak.');
        }

        // Ambil jadwal untuk dropdown
        $jadwals = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->get()
            ->unique(function ($item) {
                return $item->kelas_id . '-' . $item->mapel_id;
            });

        return view('guru.materi.edit', compact('materi', 'jadwals'));
    }

    public function update(Request $request, Materi $materi)
    {
        // Pengecekan otorisasi
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        if ($materi->guru_id !== $guru->id) {
            abort(403, 'Akses Ditolak.');
        }

        $request->validate([
            'jadwal_info' => 'required',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            // File dibuat nullable karena guru mungkin hanya ingin mengubah judul/deskripsi
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip|max:10240', 
        ]);

        list($kelas_id, $mapel_id) = explode('|', $request->jadwal_info);

        // Data yang pasti diupdate
        $data = [
            'kelas_id' => $kelas_id,
            'mapel_id' => $mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika guru mengupload file baru
        if ($request->hasFile('file_materi')) {
            // Hapus file lama dari storage (jika ada)
            if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
                Storage::disk('public')->delete($materi->file_path);
            }

            // Simpan file baru
            $file = $request->file('file_materi');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $data['file_path'] = $file->storeAs('materi_files', $fileName, 'public');
        }

        $materi->update($data);

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diperbarui!');
    }
}