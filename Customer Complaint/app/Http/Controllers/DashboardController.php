<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalCustomers = Customer::count();
        $totalComplaints = Complaint::count();
        $pendingComplaints = Complaint::where('status', 'Pending')->count();
        $inProgressComplaints = Complaint::where('status', 'In Progress')->count();
        $resolvedComplaints = Complaint::where('status', 'Resolved')->count();
        $rejectedComplaints = Complaint::where('status', 'Rejected')->count();

        $urgentOpenCount = Complaint::where('priority', 'Urgent')
            ->whereIn('status', ['Pending', 'In Progress'])
            ->count();

        // Staff gets a focused Support Workbench instead of the Executive Admin dashboard
        if ($user->isStaff()) {
            $actionQueue = Complaint::query()
                ->with(['customer', 'category'])
                ->withCount('responses')
                ->whereIn('status', ['Pending', 'In Progress'])
                ->orderByRaw("CASE priority WHEN 'Urgent' THEN 0 WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 ELSE 3 END")
                ->orderBy('complaint_date')
                ->limit(10)
                ->get();

            $recentResponses = ComplaintResponse::query()
                ->with(['complaint.customer'])
                ->latest('response_date')
                ->latest('id')
                ->limit(5)
                ->get();

            $resolvedTodayCount = Complaint::where('status', 'Resolved')
                ->whereDate('resolution_date', now()->toDateString())
                ->count();

            return view('dashboard-staff', compact(
                'pendingComplaints',
                'inProgressComplaints',
                'urgentOpenCount',
                'resolvedTodayCount',
                'resolvedComplaints',
                'actionQueue',
                'recentResponses',
            ));
        }

        // Admin Executive Dashboard
        $totalUsers = User::count();
        $adminUsersCount = User::where('role', User::ROLE_ADMIN)->count();
        $staffUsersCount = User::where('role', User::ROLE_STAFF)->count();
        $categoriesCount = ComplaintCategory::count();

        $resolutionRate = $totalComplaints > 0
            ? round(($resolvedComplaints / $totalComplaints) * 100, 1)
            : 0.0;

        // Chart 1: Complaints by Status
        $statusChart = [
            'labels' => ['Pending', 'In Progress', 'Resolved', 'Rejected'],
            'data' => [
                $pendingComplaints,
                $inProgressComplaints,
                $resolvedComplaints,
                $rejectedComplaints,
            ],
        ];

        // Chart 2: Complaints by Category
        $categoryStats = ComplaintCategory::query()
            ->withCount('complaints')
            ->orderByDesc('complaints_count')
            ->orderBy('category_name')
            ->get();

        $categoryChart = [
            'labels' => $categoryStats->pluck('category_name')->values()->all(),
            'data' => $categoryStats->pluck('complaints_count')->values()->all(),
        ];

        // Chart 3: Monthly Complaint Statistics (last 6 months, DB-agnostic for MySQL & SQLite)
        $startMonth = now()->startOfMonth()->subMonths(5);
        $monthlyCounts = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $monthlyCounts[$month->format('Y-m')] = [
                'label' => $month->format('M Y'),
                'count' => 0,
            ];
        }

        $recentWindowDates = Complaint::query()
            ->whereDate('complaint_date', '>=', $startMonth->toDateString())
            ->pluck('complaint_date');

        foreach ($recentWindowDates as $date) {
            $key = Carbon::parse($date)->format('Y-m');
            if (isset($monthlyCounts[$key])) {
                $monthlyCounts[$key]['count']++;
            }
        }

        $monthlyChart = [
            'labels' => array_column($monthlyCounts, 'label'),
            'data' => array_column($monthlyCounts, 'count'),
        ];

        $recentComplaints = Complaint::query()
            ->with(['customer', 'category'])
            ->latest('complaint_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'totalComplaints',
            'pendingComplaints',
            'inProgressComplaints',
            'resolvedComplaints',
            'rejectedComplaints',
            'urgentOpenCount',
            'resolutionRate',
            'totalUsers',
            'adminUsersCount',
            'staffUsersCount',
            'categoriesCount',
            'statusChart',
            'categoryChart',
            'monthlyChart',
            'recentComplaints',
        ));
    }
}
