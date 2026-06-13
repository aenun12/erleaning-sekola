<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Cek apakah ada tahun ajaran aktif
        $hasActiveTahunAjaran = TahunAjaran::where('is_aktif', true)->exists();
        
        $mapelList = MataPelajaran::when($search, function ($query, $search) {
            $query->where('nama_mapel', 'like', "%{$search}%")
                  ->orWhere('kode_mapel', 'like', "%{$search}%");
        })->latest()->get();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.mapel.partials.table-body', compact('mapelList'))->render(),
                'count' => $mapelList->count(),
            ]);
        }

        return view('admin.mapel.index', compact('mapelList', 'search', 'hasActiveTahunAjaran'));
    }

    public function store(Request $request)
    {
        // Validasi Tahun Ajaran Aktif dari sisi Backend
        if (!TahunAjaran::where('is_aktif', true)->exists()) {
            return redirect()->route('admin.mapel.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal! Anda harus mengatur dan mengaktifkan Tahun Ajaran terlebih dahulu.']);
        }

        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran ini sudah digunakan.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 100 karakter.',
        ]);

        MataPelajaran::create($request->only('kode_mapel', 'nama_mapel'));

        return redirect()->route('admin.mapel.index')
            ->with('toast', ['type' => 'success', 'message' => 'Mata Pelajaran berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        // Validasi Tahun Ajaran Aktif dari sisi Backend
        if (!TahunAjaran::where('is_aktif', true)->exists()) {
            return redirect()->route('admin.mapel.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal! Tahun ajaran aktif belum diatur.']);
        }

        $mapel = MataPelajaran::findOrFail($id);

        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:100',
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran ini sudah digunakan.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 100 karakter.',
        ]);

        $mapel->update($request->only('kode_mapel', 'nama_mapel'));

        return redirect()->route('admin.mapel.index')
            ->with('toast', ['type' => 'success', 'message' => 'Mata Pelajaran berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        MataPelajaran::findOrFail($id)->delete();

        return redirect()->route('admin.mapel.index')
            ->with('toast', ['type' => 'success', 'message' => 'Mata Pelajaran berhasil dihapus.']);
    }
}