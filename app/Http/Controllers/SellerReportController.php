<?php

namespace App\Http\Controllers;

use App\Models\ContentReport;
use App\Models\Video;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SellerReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        // Fetch all videos for this seller to trace reports
        $videoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();

        // Fetch reports against this seller's videos or account
        $reports = ContentReport::with(['user'])
            ->where(function($query) use ($user, $videoIds) {
                $query->where(function($q) use ($videoIds) {
                    $q->where('reportable_type', Video::class)
                      ->whereIn('reportable_id', $videoIds);
                })
                ->orWhere(function($q) use ($user) {
                    $q->where('reportable_type', \App\Models\User::class)
                      ->where('reportable_id', $user->id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate health score & metrics
        $totalReports = $reports->count();
        $pendingReports = $reports->where('status', 'pending')->count();
        $approvedReports = $reports->where('status', 'approved')->count();
        $rejectedReports = $reports->where('status', 'rejected')->count();

        // Calculate health score
        $healthScore = 100;
        $healthStatus = 'Excellent';
        $healthColor = '#22c55e'; // Green

        if ($user->seller_status === 'suspended' || $user->pw_user_status === 'suspended') {
            $healthScore = 0;
            $healthStatus = 'Suspended';
            $healthColor = '#ef4444'; // Red
        } elseif ($totalReports > 5) {
            $healthScore = max(0, 100 - ($totalReports * 10));
            $healthStatus = 'Critical';
            $healthColor = '#ef4444'; // Red
        } elseif ($totalReports >= 3) {
            $healthScore = max(0, 100 - ($totalReports * 5));
            $healthStatus = 'Needs Attention';
            $healthColor = '#f59e0b'; // Orange
        } elseif ($totalReports >= 1) {
            $healthScore = max(0, 100 - ($totalReports * 2));
            $healthStatus = 'Good';
            $healthColor = '#3b82f6'; // Blue
        }

        // Filter Logic
        $filter = $request->query('filter', 7);
        if ($filter == 30) {
            $daysToLoop = 30;
            $filterLabel = 'last 30 days';
        } elseif ($filter === 'this_month') {
            $daysToLoop = Carbon::now()->day;
            $filterLabel = 'this month';
        } else {
            $daysToLoop = 7;
            $filterLabel = 'last 7 days';
        }

        // Dynamic calculations (All time)
        $totalOrders = \App\Models\OrderItem::whereIn('product_id', $videoIds)->distinct('order_id')->count('order_id');
        $totalRevenue = \App\Models\OrderItem::whereIn('product_id', $videoIds)->sum('price');
        $totalUsersQuery = \App\Models\OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('order_items.product_id', $videoIds)
            ->distinct('orders.user_id');
        $totalUsers = $totalUsersQuery->count('orders.user_id');

        // Dynamic data for charts based on filter
        $dates = collect();
        $totalReportsSeries = [];
        $approvedSeries = [];
        $pendingSeries = [];
        
        $spark1 = [];
        $spark2 = [];
        $spark3 = [];
        $spark4 = [];
        
        for ($i = $daysToLoop - 1; $i >= 0; $i--) {
            $startDate = Carbon::now()->subDays($i)->startOfDay();
            $endDate = Carbon::now()->subDays($i)->endOfDay();
            $dateLabel = Carbon::now()->subDays($i)->format('d M');
            $dates->push($dateLabel);
            
            // Reports Chart Data
            $dailyTotal = $reports->whereBetween('created_at', [$startDate, $endDate])->count();
            $dailyApproved = $reports->where('status', 'approved')
                                     ->whereBetween('created_at', [$startDate, $endDate])->count();
            $dailyPending = $reports->where('status', 'pending')
                                    ->whereBetween('created_at', [$startDate, $endDate])->count();
            
            $totalReportsSeries[] = $dailyTotal;
            $approvedSeries[] = $dailyApproved;
            $pendingSeries[] = $dailyPending;

            // Sparkline 1: Health Score over time (100 - daily reports * 2)
            $spark1[] = max(0, 100 - ($dailyTotal * 2));

            // Sparkline 2: Daily Users
            $dailyUsers = \App\Models\OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereIn('order_items.product_id', $videoIds)
                ->whereBetween('orders.created_at', [$startDate, $endDate])
                ->distinct('orders.user_id')
                ->count('orders.user_id');
            $spark2[] = $dailyUsers;

            // Sparkline 3: Daily Orders
            $dailyOrders = \App\Models\OrderItem::whereIn('product_id', $videoIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->distinct('order_id')
                ->count('order_id');
            $spark3[] = $dailyOrders;

            // Sparkline 4: Daily Revenue
            $dailyRevenue = \App\Models\OrderItem::whereIn('product_id', $videoIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('price');
            $spark4[] = $dailyRevenue ?: 0;
        }
        
        $trend_users = array_sum($spark2) > 0 ? '+'.array_sum($spark2) : '0';
        $trend_orders = array_sum($spark3) > 0 ? '+'.array_sum($spark3) : '0';
        $trend_revenue = array_sum($spark4) > 0 ? '+'.number_format(array_sum($spark4), 2) : '0';

        return view('seller.reports.index', [
            'user' => $user,
            'reports' => $reports, // Sending actual reports for the table
            'metrics' => [
                'total' => $totalReports,
                'pending' => $pendingReports,
                'approved' => $approvedReports,
                'rejected' => $rejectedReports,
                'health_score' => $healthScore,
                'health_status' => $healthStatus,
                'health_color' => $healthColor,
                'total_users' => number_format($totalUsers),
                'total_orders' => number_format($totalOrders),
                'total_revenue' => number_format($totalRevenue, 2),
                'trend_users' => $trend_users,
                'trend_orders' => $trend_orders,
                'trend_revenue' => $trend_revenue,
                'filter_label' => $filterLabel,
            ],
            'chartData' => [
                'dates' => $dates->toArray(),
                'total' => $totalReportsSeries,
                'approved' => $approvedSeries,
                'pending' => $pendingSeries,
                'spark1' => $spark1,
                'spark2' => $spark2,
                'spark3' => $spark3,
                'spark4' => $spark4,
            ]
        ]);
    }
}
