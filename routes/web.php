<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Middleware\EnsureRole;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\MateriController as GuruMateriController;
use App\Http\Controllers\Guru\TugasController as GuruTugasController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\PresensiController as GuruPresensiController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Serve school logo for common favicon paths (returns PNG) so browsers that request /favicon.ico still get the logo
Route::get('/favicon.ico', function () {
    return response()->file(public_path('images/logo-smk.png'), ['Content-Type' => 'image/png']);
});
Route::get('/favicon-32x32.png', function () {
    return response()->file(public_path('images/logo-smk.png'), ['Content-Type' => 'image/png']);
});
Route::get('/favicon-16x16.png', function () {
    return response()->file(public_path('images/logo-smk.png'), ['Content-Type' => 'image/png']);
});
Route::get('/apple-touch-icon.png', function () {
    return response()->file(public_path('images/logo-smk.png'), ['Content-Type' => 'image/png']);
});

// Auth Routes (Breeze)
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    
    // --- RUTE REDIRECT DASHBOARD UTAMA (Solusi Error Route [dashboard] not defined) ---
    Route::get('/dashboard', function () {
        // Ambil role_id pengguna yang sedang login
        $roleId = auth()->user()->role_id;
        
        // Arahkan ke dashboard sesuai role_id
        if ($roleId == 1) { // Asumsi 1 adalah Administrator
            return redirect()->route('admin.dashboard');
        } elseif ($roleId == 2) { // Asumsi 2 adalah Guru
            return redirect()->route('guru.dashboard');
        } elseif ($roleId == 3) { // Asumsi 3 adalah Siswa
            return redirect()->route('siswa.dashboard');
        }

        return abort(403, 'Role tidak dikenali atau tidak memiliki akses.');
    })->name('dashboard');
    // -----------------------------------------------------------------------------------

    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware([EnsureRole::class.':Administrator'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        Route::resource('guru', GuruController::class)->except(['create', 'edit', 'show']);
        Route::resource('siswa', SiswaController::class)->except(['create', 'edit', 'show']);
        Route::resource('kelas', KelasController::class)->except(['create', 'edit', 'show']);
        Route::resource('mapel', MataPelajaranController::class)->except(['create', 'edit', 'show']);
        Route::resource('jadwal', JadwalController::class)->except(['create', 'edit', 'show']);

        // Tahun Ajaran
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
        Route::post('/tahun-ajaran/{id}/aktifkan', [TahunAjaranController::class, 'aktifkan'])->name('tahun-ajaran.aktifkan');
        Route::delete('/tahun-ajaran/{id}', [TahunAjaranController::class, 'destroy'])->name('tahun-ajaran.destroy');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/unduh', [LaporanController::class, 'unduhExcel'])->name('laporan.unduh');
        // Rute baru untuk Cetak PDF
        Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak-pdf');
    });

    // Guru Routes
    Route::middleware([EnsureRole::class.':Guru'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
        
        // Rute Manajemen Materi
        Route::resource('materi', GuruMateriController::class);
        
        // Rute Manajemen Tugas (tanpa pengecualian agar edit & update aktif)
        Route::resource('tugas', GuruTugasController::class);
        
        // Rute untuk submit nilai tugas
        Route::post('tugas/{tuga}/nilai', [GuruTugasController::class, 'nilai'])->name('tugas.nilai');
        Route::get('nilai', [GuruNilaiController::class, 'index'])->name('nilai.index'); // SAW Index
        Route::get('nilai/rekap', [GuruNilaiController::class, 'rekap'])->name('nilai.rekap'); // Halaman Input Manual
        Route::post('nilai/rekap', [GuruNilaiController::class, 'storeManual'])->name('nilai.storeManual'); // Proses Simpan
        // Rute Kelola Presensi
        Route::get('presensi', [GuruPresensiController::class, 'index'])->name('presensi.index');
        Route::post('presensi', [GuruPresensiController::class, 'store'])->name('presensi.store');
    });

    // Siswa Routes
    Route::middleware([EnsureRole::class.':Siswa'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
        
        // Akses Materi
        Route::get('/materi', [App\Http\Controllers\Siswa\MateriController::class, 'index'])->name('materi.index');
        Route::get('/materi/{id}', [App\Http\Controllers\Siswa\MateriController::class, 'show'])->name('materi.show');

        // Pengumpulan Tugas
        Route::get('/tugas', [App\Http\Controllers\Siswa\TugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/{id}', [App\Http\Controllers\Siswa\TugasController::class, 'show'])->name('tugas.show');
        Route::post('/tugas/{id}/kumpulkan', [App\Http\Controllers\Siswa\TugasController::class, 'store'])->name('tugas.store');

        // Lihat Nilai
        Route::get('/nilai', [App\Http\Controllers\Siswa\NilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/{mapel_id}', [App\Http\Controllers\Siswa\NilaiController::class, 'show'])->name('nilai.show');
        
        // Lihat Presensi
        Route::get('/presensi', [App\Http\Controllers\Siswa\PresensiController::class, 'index'])->name('presensi.index');

        // Lihat Jadwal
        Route::get('/jadwal', [App\Http\Controllers\Siswa\JadwalController::class, 'index'])->name('jadwal.index');
    });

    // Health-check
    Route::get('/health/migrations', function () {
        $files = collect(glob(database_path('migrations').'/*.php'))->map(fn($path) => basename($path))->toArray();
        $applied = \Schema::hasTable('migrations') ? \DB::table('migrations')->pluck('migration')->toArray() : [];
        $missing = array_values(array_diff($files, $applied));
        return count($missing) === 0 ? response()->json(['ok' => true]) : response()->json(['ok' => false, 'pending' => $missing], 500);
    })->name('health.migrations');
});