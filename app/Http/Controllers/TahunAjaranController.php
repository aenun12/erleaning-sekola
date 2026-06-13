<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Tambahkan ini untuk menggunakan Rule validasi

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjaranList = TahunAjaran::latest()->get();
        return view('admin.tahun_ajaran.index', compact('tahunAjaranList'));
    }

    public function store(Request $request)
    {
        // Validasi agar kombinasi tahun_ajaran dan semester tidak boleh sama/duplikat
        $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tahun_ajarans')->where(function ($query) use ($request) {
                    return $query->where('semester', $request->semester);
                })
            ],
            'semester' => 'required|in:ganjil,genap',
        ], [
            // Pesan error kustom jika data duplikat ditemukan
            'tahun_ajaran.unique' => "Data Tahun Ajaran {$request->tahun_ajaran} untuk Semester {$request->semester} sudah terdaftar di sistem.",
        ]);

        TahunAjaran::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'is_aktif' => false,
        ]);

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('toast', ['type' => 'success', 'message' => 'Tahun ajaran baru berhasil ditambahkan.']);
    }

    public function aktifkan($id)
    {
        // Nonaktifkan semua tahun ajaran terlebih dahulu
        TahunAjaran::where('is_aktif', true)->update(['is_aktif' => false]);

        // Aktifkan tahun ajaran pilihan
        $tahunAjaran = TahunAjaran::findOrFail($id);
        $tahunAjaran->update(['is_aktif' => true]);

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('toast', ['type' => 'success', 'message' => "Tahun ajaran {$tahunAjaran->tahun_ajaran} ({$tahunAjaran->semester}) berhasil diaktifkan."]);
    }

    public function destroy($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        if ($tahunAjaran->is_aktif) {
            return redirect()->route('admin.tahun-ajaran.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal menghapus! Tahun ajaran ini sedang aktif.']);
        }

        $tahunAjaran->delete();

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('toast', ['type' => 'success', 'message' => 'Tahun ajaran berhasil dihapus.']);
    }
}