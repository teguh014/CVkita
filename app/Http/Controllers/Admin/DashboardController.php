<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CvProfile;
use Illuminate\Http\Request;

/**
 * Admin\DashboardController: mengelola halaman utama dashboard admin.
 * Menampilkan statistik ringkasan aplikasi CV-KITA.
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin dengan statistik.
     */
    public function index()
    {
        // Statistik: total user (bukan admin)
        $totalUsers = User::where('role', 'user')->count();

        // Statistik: total CV yang sudah dibuat
        $totalCvs = CvProfile::count();

        // Statistik: user yang baru mendaftar hari ini
        $newUsersToday = User::where('role', 'user')
            ->whereDate('created_at', today())
            ->count();

        // Daftar 5 user terbaru
        $recentUsers = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCvs',
            'newUsersToday',
            'recentUsers'
        ));
    }
}
