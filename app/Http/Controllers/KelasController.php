<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $kelasList = Kelas::when($search, function ($query, $search) {
            $query->where('nama_kelas', 'like', "%{$search}%");
        })->withCount('siswa')->latest()->get();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.kelas.partials.table-body', compact('kelasList'))->render(),
                'count' => $kelasList->count(),
            ]);
        }

        return view('admin.kelas.index', compact('kelasList', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah ada di sistem.',
        ]);

        Kelas::create($request->only('nama_kelas'));

        return redirect()->route('admin.kelas.index')
            ->with('toast', ['type' => 'success', 'message' => 'Data kelas berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $kelas->id,
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah ada di sistem.',
        ]);

        $kelas->update($request->only('nama_kelas'));

        return redirect()->route('admin.kelas.index')
            ->with('toast', ['type' => 'success', 'message' => 'Data kelas berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Opsional: Cek jika kelas masih memiliki siswa
        if ($kelas->siswa()->count() > 0) {
            return redirect()->route('admin.kelas.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal! Kelas ini masih memiliki siswa terdaftar.']);
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('toast', ['type' => 'success', 'message' => 'Data kelas berhasil dihapus.']);
    }
}