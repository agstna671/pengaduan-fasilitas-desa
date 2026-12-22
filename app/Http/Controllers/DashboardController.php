<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalReports = Report::count();
        $waitingReports = Report::where('status', 'menunggu')->count();
        $processingReports = Report::where('status', 'diproses')->count();
        $completedReports = Report::where('status', 'selesai')->count();

        $trendLabels = [];
        $trendValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $trendLabels[] = $month->locale('id')->translatedFormat('M');
            $trendValues[] = Report::whereYear('reported_at', $month->year)
                ->whereMonth('reported_at', $month->month)
                ->count();
        }

        $recentFollowUps = FollowUp::with('report')
            ->latest('id')
            ->take(2)
            ->get();

        $latestSingleReport = Report::latest('reported_at')
            ->latest('id')
            ->first();

        $recentReports = Report::with(['category', 'hamlet'])
            ->latest('reported_at')
            ->latest('id')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalReports',
            'waitingReports',
            'processingReports',
            'completedReports',
            'trendLabels',
            'trendValues',
            'recentFollowUps',
            'latestSingleReport',
            'recentReports'
        ));
    }
}