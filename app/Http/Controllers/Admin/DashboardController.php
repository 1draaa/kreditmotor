<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\Motor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalApplications = Application::count();
        $pendingApplications = Application::whereIn('status', ['pending', 'verifikasi_admin'])->count();
        $soldUnits = Application::where('status', 'completed')->count();
        $availableStock = Motor::where('is_available', true)->count();
        $totalUsers = User::count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        $thisMonth = now()->month;
        $thisYear = now()->year;
        $lastMonthDate = now()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastMonthYear = $lastMonthDate->year;

        $thisMonthApps = Application::whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->count();
        $lastMonthApps = Application::whereMonth('created_at', $lastMonth)
            ->whereYear('created_at', $lastMonthYear)
            ->count();
        $appGrowth = $lastMonthApps > 0
            ? round((($thisMonthApps - $lastMonthApps) / $lastMonthApps) * 100)
            : ($thisMonthApps > 0 ? 100 : 0);

        $thisMonthSold = Application::where('status', 'completed')
            ->whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->count();
        $lastMonthSold = Application::where('status', 'completed')
            ->whereMonth('created_at', $lastMonth)
            ->whereYear('created_at', $lastMonthYear)
            ->count();
        $soldGrowth = $lastMonthSold > 0
            ? round((($thisMonthSold - $lastMonthSold) / $lastMonthSold) * 100)
            : ($thisMonthSold > 0 ? 100 : 0);

        $recentApplications = Application::with(['motor', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalApplications',
            'pendingApplications',
            'soldUnits',
            'availableStock',
            'totalUsers',
            'unreadMessages',
            'appGrowth',
            'soldGrowth',
            'recentApplications'
        ));
    }
}
