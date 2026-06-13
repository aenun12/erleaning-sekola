<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        // Cek apakah ada tahun ajaran aktif
        $hasActiveTahunAjaran = TahunAjaran::where('is_aktif', true)->exists();

        $jadwals = Jadwal::with(['guru.user', 'mapel', 'kelas'])->latest()->get();
        $gurus = Guru::with('user')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kelasList = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('admin.jadwal.index', compact('jadwals', 'gurus', 'mapels', 'kelasList', 'hasActiveTahunAjaran'));
    }

    public function store(Request $request)
    {
        // Validasi Backend
        if (!TahunAjaran::where('is_aktif', true)->exists()) {
            return redirect()->route('admin.jadwal.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal! Atur dan aktifkan Tahun Ajaran terlebih dahulu.']);
        }

        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required|string|in:senin,selasa,rabu,kamis,jumat',
            'periode_start' => ['required','regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            'periode_end' => ['required','regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            'periode' => 'nullable|integer|min:1|max:20',
        ]);

        $periodeText = $request->periode_start . ' - ' . $request->periode_end;
        $start = $request->periode_start;
        $end = $request->periode_end;

        $conflictGuru = Jadwal::where('guru_id', $request->guru_id)
            ->where('hari', $request->hari)
            ->whereRaw("( ? < periode_end AND ? > periode_start )", [$start, $end])
            ->exists();

        if ($conflictGuru) {
            return redirect()->back()->with('toast', ['type' => 'error', 'message' => 'Guru sudah memiliki jadwal yang tumpang tindih pada hari dan jam tersebut.']);
        }

        $conflictKelas = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->whereRaw("( ? < periode_end AND ? > periode_start )", [$start, $end])
            ->exists();

        if ($conflictKelas) {
            return redirect()->back()->with('toast', ['type' => 'error', 'message' => 'Kelas sudah terisi pada hari dan jam yang tumpang tindih.']);
        }

        Jadwal::create(array_filter([
            'guru_id' => $request->guru_id,
            'mapel_id' => $request->mapel_id,
            'kelas_id' => $request->kelas_id,
            'hari' => $request->hari,
            'periode' => $request->filled('periode') ? $request->periode : null,
            'periode_text' => $periodeText,
            'periode_start' => $start,
            'periode_end' => $end,
        ], function($v){ return $v !== null; }));

        return redirect()->route('admin.jadwal.index')->with('toast', ['type' => 'success', 'message' => 'Plotting mengajar berhasil ditambahkan.']);
    }

    public function destroy($id)
    {
        Jadwal::findOrFail($id)->delete();
        return redirect()->route('admin.jadwal.index')->with('toast', ['type' => 'success', 'message' => 'Plotting mengajar berhasil dihapus.']);
    }

    public function update(Request $request, $id)
    {
        if (!TahunAjaran::where('is_aktif', true)->exists()) {
            return redirect()->route('admin.jadwal.index')
                ->with('toast', ['type' => 'error', 'message' => 'Gagal! Tahun ajaran belum aktif.']);
        }

        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required|string|in:senin,selasa,rabu,kamis,jumat',
            'periode_start' => ['required','regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            'periode_end' => ['required','regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            'periode' => 'nullable|integer|min:1|max:20',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $periodeText = $request->periode_start . ' - ' . $request->periode_end;
        $start = $request->periode_start;
        $end = $request->periode_end;

        $conflictGuru = Jadwal::where('guru_id', $request->guru_id)
            ->where('hari', $request->hari)
            ->whereRaw("( ? < periode_end AND ? > periode_start )", [$start, $end])
            ->where('id', '!=', $jadwal->id)
            ->exists();

        if ($conflictGuru) {
            return redirect()->back()->with('toast', ['type' => 'error', 'message' => 'Guru sudah memiliki jadwal yang tumpang tindih pada hari dan jam tersebut.']);
        }

        $conflictKelas = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->whereRaw("( ? < periode_end AND ? > periode_start )", [$start, $end])
            ->where('id', '!=', $jadwal->id)
            ->exists();

        if ($conflictKelas) {
            return redirect()->back()->with('toast', ['type' => 'error', 'message' => 'Kelas sudah terisi pada hari dan jam yang tumpang tindih.']);
        }

        $jadwal->update(array_filter([
            'guru_id' => $request->guru_id,
            'mapel_id' => $request->mapel_id,
            'kelas_id' => $request->kelas_id,
            'hari' => $request->hari,
            'periode' => $request->filled('periode') ? $request->periode : null,
            'periode_text' => $periodeText,
            'periode_start' => $start,
            'periode_end' => $end,
        ], function($v){ return $v !== null; }));

        return redirect()->route('admin.jadwal.index')->with('toast', ['type' => 'success', 'message' => 'Plotting berhasil diperbarui.']);
    }
}