<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Siswa;
use App\Services\SiswaService;
use Illuminate\Http\Request;
use Throwable;

class SiswaController extends Controller
{
    public function __construct(protected SiswaService $siswaService) {}

    /**
     * Tampilkan daftar siswa. Mendukung pencarian & filter kelas via AJAX.
     */
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $kelasId = $request->input('kelas_id') ? (int) $request->input('kelas_id') : null;
        $siswas  = $this->siswaService->search($search, $kelasId);
        $kelasList = $this->siswaService->getAllKelas();

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.siswa.partials.table-body', compact('siswas'))->render(),
                'count' => $siswas->count(),
            ]);
        }

        return view('admin.siswa.index', compact('siswas', 'kelasList', 'search', 'kelasId'));
    }

    /**
     * Simpan data siswa baru.
     */
    public function store(StoreSiswaRequest $request)
    {
        try {
            $this->siswaService->create($request->validated());

            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data siswa berhasil ditambahkan.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal menambahkan data siswa. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Perbarui data siswa yang sudah ada.
     */
    public function update(UpdateSiswaRequest $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        try {
            $this->siswaService->update($siswa, $request->validated());

            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data siswa berhasil diperbarui.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal memperbarui data siswa. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Hapus data siswa beserta akunnya.
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        try {
            $this->siswaService->delete($siswa);

            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data siswa berhasil dihapus.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal menghapus data siswa. Silakan coba lagi.']);
        }
    }
}
