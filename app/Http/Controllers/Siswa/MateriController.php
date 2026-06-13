<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi;

class MateriController extends Controller
{
   public function index()
    {
        // Ambil data siswa yang sedang login
        $siswa = Auth::user()->siswa;
        
        // Jika data profile siswa belum ada/terhubung, kembalikan ke dashboard dengan pesan error
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data profil siswa Anda belum lengkap.');
        }

        // Ambil semua materi yang ditujukan untuk kelas siswa tersebut
        $materis = Materi::with(['guru', 'mapel'])
            ->where('kelas_id', $siswa->kelas_id)
            ->latest()
            ->get();

        return view('siswa.materi.index', compact('materis'));
    }

    public function show($id)
    {
        $siswa = Auth::user()->siswa;
        
        // Pastikan materi yang dibuka hanya untuk kelasnya
        $materi = Materi::with(['guru', 'mapel'])
            ->where('kelas_id', $siswa->kelas_id)
            ->findOrFail($id);

        return view('siswa.materi.show', compact('materi'));
    }
}