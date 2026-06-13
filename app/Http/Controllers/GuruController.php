<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Models\Guru;
use App\Services\GuruService;
use Illuminate\Http\Request;
use Throwable;

class GuruController extends Controller
{
    public function __construct(protected GuruService $guruService) {}

    /**
     * Tampilkan daftar guru. Mendukung pencarian via AJAX.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $gurus  = $this->guruService->search($search);

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('admin.guru.partials.table-body', compact('gurus'))->render(),
                'count' => $gurus->count(),
            ]);
        }

        return view('admin.guru.index', compact('gurus', 'search'));
    }

    /**
     * Simpan data guru baru.
     */
    public function store(StoreGuruRequest $request)
    {
        try {
            $this->guruService->create($request->validated());

            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data guru berhasil ditambahkan.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal menambahkan data guru. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Perbarui data guru yang sudah ada.
     */
    public function update(UpdateGuruRequest $request, $id)
    {
        $guru = Guru::findOrFail($id);

        try {
            $this->guruService->update($guru, $request->validated());

            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data guru berhasil diperbarui.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal memperbarui data guru. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Hapus data guru beserta akunnya.
     */
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        try {
            $this->guruService->delete($guru);

            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'success', 'message' => 'Data guru berhasil dihapus.']);
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal menghapus data guru. Silakan coba lagi.']);
        }
    }
}
