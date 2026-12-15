<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto3d;
use App\Models\Item;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers   = User::count();
        $totalFoto3d  = Foto3d::count();
        $totalMarkers = Item::count();

        // Ambil aktivitas login user terbaru secara real-time dari database
        $recentUsers = User::orderByDesc('last_login_at')->orderByDesc('created_at')->take(5)->get();

        $recentLogs = $recentUsers->map(function ($u) {
            return [
                'code'   => '#USR-' . str_pad($u->id, 3, '0', STR_PAD_LEFT),
                'date'   => $u->last_login_at ? $u->last_login_at->format('M d, H:i') : $u->created_at->format('M d, H:i'),
                'status' => $u->last_login_at ? 'Verified' : 'Pending',
                'module' => $u->name . ' (' . ($u->device_info ?? 'Web') . ')',
            ];
        })->toArray();

        $stats = [
            'total_scans'      => '18.4K',
            'scans_growth'     => '+32.4%',
            'active_modules'   => $totalFoto3d . ' Foto 3D',
            'modules_growth'   => '+100%',
            'live_sessions'    => $totalUsers,
            'sessions_growth'  => '+18.5%',
            'pageviews'        => '9.2K',
            'pageviews_growth' => '+24.1%',
            'monthly_users'    => number_format($totalUsers),
            'users_growth'     => '+14.2%',
            'new_signups'      => $totalUsers,
            'signups_growth'   => '+9.4%',
            'ar_markers'       => $totalMarkers,
            'markers_growth'   => '+100%',
        ];

        $chartData = [
            'months'          => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'arScans'         => [12, 18, 25, 42, 68, 94.5, 88, 112, 130, 148, 172, 184],
            'quizCompletions' => [8, 14, 19, 35, 54, 79, 72, 95, 110, 128, 150, 165],
            'hourlyBars'      => [35, 68, 52, 85, 48, 76, 62, 92, 54, 88, 71, 64, 90, 74, 95, 60, 84, 70],
            'sessionLine'     => [45, 78, 62, 110, 95, 88, 134, 118, 152, 129, 115, 142],
        ];

        $regions = [
            ['name' => 'Bandung (Telkom Univ)', 'percent' => 46],
            ['name' => 'Makassar', 'percent' => 24],
            ['name' => 'DKI Jakarta', 'percent' => 15],
            ['name' => 'Surabaya', 'percent' => 9],
            ['name' => 'Yogyakarta', 'percent' => 6],
        ];

        return view('admin.dashboard', compact('stats', 'chartData', 'regions', 'recentLogs'));
    }
}