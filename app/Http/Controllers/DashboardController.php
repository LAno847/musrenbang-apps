<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Usulan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $end = now()->endOfDay();
        $start = now()->subDays(29)->startOfDay();

        $dailyCounts = Usulan::selectRaw('DATE(created_at) as d, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('d')
            ->orderBy('d')
            ->pluck('total', 'd');

        $labels = [];
        $lineData = [];
        for ($i = 0; $i < 30; $i++) {
            $date = $start->copy()->addDays($i);
            $labels[] = $date->format('d M');
            $key = $date->toDateString();
            $lineData[] = (int) ($dailyCounts[$key] ?? 0);
        }

        $statusOrder = [
            'Diajukan',
            'Disetujui Desa / Kelurahan',
            'Disetujui Kecamatan',
            'Disetujui Kota',
            'Ditolak',
        ];
        $statusCounts = Usulan::selectRaw('status, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end]) 
            ->groupBy('status')
            ->pluck('total', 'status');

        $donutData = [
            'labels' => $statusOrder,
            'values' => array_map(fn($s) => (int) ($statusCounts[$s] ?? 0), $statusOrder),
        ];

        $typeCounts = Usulan::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $typeChart = [
            'labels' => ['Infrastruktur', 'Pemberdayaan'],
            'values' => [
                (int) ($typeCounts['Infrastruktur'] ?? 0),
                (int) ($typeCounts['Pemberdayaan'] ?? 0),
            ],
        ];

        $kecNamesById = Kecamatan::orderBy('name')->pluck('name', 'id');
        $kecCounts = Usulan::selectRaw('kecamatan_id, COUNT(*) as total')
            ->groupBy('kecamatan_id')
            ->pluck('total', 'kecamatan_id');

        $kecamatanChart = [
            'labels' => $kecNamesById->values()->toArray(),
            'values' => array_map(
                fn($id) => (int) ($kecCounts[$id] ?? 0),
                $kecNamesById->keys()->toArray()
            ),
        ];

        $sumTotal = array_sum($lineData);
        $sumReviewed = Usulan::where('status', 'Disetujui Kota')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $sumVerified = max($sumTotal - $sumReviewed, 0);

        $progressData = [
            'verified' => $sumVerified,
            'approved' => $sumReviewed,
            'verified_percent' => $sumTotal > 0 ? round(($sumVerified / $sumTotal) * 100) : 0,
            'approved_percent' => $sumTotal > 0 ? round(($sumReviewed / $sumTotal) * 100) : 0,
        ];

        $totalUsulanLast30 = $sumTotal;
        $prosesVerifikasiLast30 = $sumVerified;
        $sudahDireviewLast30 = $sumReviewed;
        $progressPercent = $progressData['approved_percent'];

        $totalUsers = User::count();
        $totalKecamatans = Kecamatan::count();
        $totalKelurahans = Kelurahan::count();

        $latestUsulans = Usulan::with(['kecamatan', 'kelurahan'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('pages.dashboard.index', compact(
            'labels',
            'lineData',
            'donutData',
            'typeChart',
            'kecamatanChart',
            'progressData',
            'totalUsulanLast30',
            'prosesVerifikasiLast30',
            'sudahDireviewLast30',
            'progressPercent',
            'totalUsers',
            'totalKecamatans',
            'totalKelurahans',
            'latestUsulans',
        ));
    }
}
