<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Use profile tables (Guru, Siswa) for totals so dashboard matches management pages
        $stats = [
            'total_guru'  => Guru::count(),
            'total_siswa' => Siswa::count(),
            'total_kelas' => Kelas::count(),
            // Admins are still counted by User role as there is no Admin model list here
            'total_admin' => User::where('role_id', 1)->count(),
        ];

        // 5 guru terbaru yang baru didaftarkan
        $guruTerbaru = Guru::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Data pertumbuhan per bulan (6 bulan terakhir) untuk chart
        $chartData = $this->getChartData();

        return view('admin.dashboard', compact('stats', 'guruTerbaru', 'chartData'));
    }

    private function getChartData(): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            // Use startOfMonth to avoid end-of-month overflow when subtracting months
            $date     = now()->startOfMonth()->subMonths($i);
            $months[] = [
                // Include year in label to avoid duplicate short month names across years
                'label' => $date->translatedFormat('M Y'),
                // Count by profile creation date to reflect actual registered profiles
                'guru'  => Guru::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'siswa' => Siswa::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        }
        return $months;
    }
}