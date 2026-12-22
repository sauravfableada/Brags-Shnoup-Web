<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Video;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            try {
                if ($user->role === 'seller' && !$user->hasRole('seller')) {
                    $user->assignRole('seller');
                } elseif (($user->role === 'administrator' || $user->role === 'admin') && !$user->hasRole('administrator')) {
                    $user->assignRole('administrator');
                }
            } catch (\Throwable $e) {}
        }
        $isAdmin = $user->role === 'administrator';
        $catFilter = $request->query('cat_filter', 'all');

        // Build all 4 period datasets at once so JS can switch without reload
        // Also build per-year datasets for 2024, 2025, current year
        $allPeriods = ['week', 'month', 'year', 'day'];
        $chartData = [];
        $currentYear = now()->year;
        $yearlyChartData = []; // keyed by year

        foreach ($allPeriods as $period) {
            $labels = [];
            $revenueMap = [];

            if ($period === 'year') {
                for ($i = 11; $i >= 0; $i--) {
                    $lbl = now()->subMonths($i)->format('M Y');
                    $labels[] = $lbl;
                    $revenueMap[$lbl] = 0;
                }
            } elseif ($period === 'month') {
                for ($i = 29; $i >= 0; $i--) {
                    $lbl = now()->subDays($i)->format('M d');
                    $labels[] = $lbl;
                    $revenueMap[$lbl] = 0;
                }
            } elseif ($period === 'day') {
                for ($i = 23; $i >= 0; $i--) {
                    $lbl = now()->subHours($i)->format('H:i');
                    $labels[] = $lbl;
                    $revenueMap[$lbl] = 0;
                }
            } else { // week
                for ($i = 6; $i >= 0; $i--) {
                    $lbl = now()->subDays($i)->format('M d');
                    $labels[] = $lbl;
                    $revenueMap[$lbl] = 0;
                }
            }

            // Build revenue query
            if ($isAdmin) {
                $revenueQ = Order::select(
                        DB::raw(($period === 'day') ? 'DATE_FORMAT(created_at, "%H:00") as date' : 'DATE(created_at) as date'),
                        DB::raw('sum(total) as total')
                    )->whereIn('status', ['completed', 'processing']);
            } else {
                $revenueQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('videos', 'order_items.product_id', '=', 'videos.id')
                    ->where('videos.seller_id', $user->id)
                    ->whereIn('orders.status', ['completed', 'processing'])
                    ->select(
                        DB::raw(($period === 'day') ? 'DATE_FORMAT(orders.created_at, "%H:00") as date' : 'DATE(orders.created_at) as date'),
                        DB::raw('sum(order_items.price) as total')
                    );
            }

            if ($period === 'year') {
                $revenueQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subMonths(11)->startOfMonth());
            } elseif ($period === 'month') {
                $revenueQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subDays(29)->startOfDay());
            } elseif ($period === 'day') {
                $revenueQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->startOfDay());
            } else {
                $revenueQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subDays(6)->startOfDay());
            }

            $rawRevenue = $revenueQ->groupBy('date')->get();
            foreach ($rawRevenue as $d) {
                $lbl = ($period === 'year')
                    ? Carbon::parse($d->date)->format('M Y')
                    : (($period === 'day') ? $d->date : Carbon::parse($d->date)->format('M d'));
                if (isset($revenueMap[$lbl])) {
                    $revenueMap[$lbl] += floatval($d->total);
                }
            }

            // Build orders count per period slot
            if ($isAdmin) {
                $ordersQ = Order::select(
                    DB::raw(($period === 'day') ? 'DATE_FORMAT(created_at, "%H:00") as date' : 'DATE(created_at) as date'),
                    DB::raw('count(*) as cnt')
                );
                $customersQ = User::where('role', 'customer')->select(
                    DB::raw(($period === 'day') ? 'DATE_FORMAT(created_at, "%H:00") as date' : 'DATE(created_at) as date'),
                    DB::raw('count(*) as cnt')
                );
                $sellersQ = User::where('role', 'seller')->select(
                    DB::raw(($period === 'day') ? 'DATE_FORMAT(created_at, "%H:00") as date' : 'DATE(created_at) as date'),
                    DB::raw('count(*) as cnt')
                );
            } else {
                $sellerId = $user->id;
                $videoIds = Video::where('seller_id', $sellerId)->pluck('id')->toArray();
                $ordersQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->whereIn('order_items.product_id', $videoIds ?: [-1])
                    ->select(
                        DB::raw(($period === 'day') ? 'DATE_FORMAT(orders.created_at, "%H:00") as date' : 'DATE(orders.created_at) as date'),
                        DB::raw('count(distinct orders.id) as cnt')
                    );

                // Unique buyers (customers) who bought from this seller
                $customersQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->whereIn('order_items.product_id', $videoIds ?: [-1])
                    ->select(
                        DB::raw(($period === 'day') ? 'DATE_FORMAT(orders.created_at, "%H:00") as date' : 'DATE(orders.created_at) as date'),
                        DB::raw('count(distinct orders.user_id) as cnt')
                    );

                // Videos uploaded by this seller as a trend
                $sellersQ = DB::table('videos')
                    ->where('seller_id', $sellerId)
                    ->select(
                        DB::raw(($period === 'day') ? 'DATE_FORMAT(created_at, "%H:00") as date' : 'DATE(created_at) as date'),
                        DB::raw('count(*) as cnt')
                    );
            }

            if ($period === 'year') {
                $ordersQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subMonths(11)->startOfMonth());
                if ($isAdmin) {
                    $customersQ->where('created_at', '>=', now()->subMonths(11)->startOfMonth());
                    $sellersQ->where('created_at', '>=', now()->subMonths(11)->startOfMonth());
                } else {
                    $customersQ->where('orders.created_at', '>=', now()->subMonths(11)->startOfMonth());
                    $sellersQ->where('created_at', '>=', now()->subMonths(11)->startOfMonth());
                }
            } elseif ($period === 'month') {
                $ordersQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subDays(29)->startOfDay());
                if ($isAdmin) {
                    $customersQ->where('created_at', '>=', now()->subDays(29)->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->subDays(29)->startOfDay());
                } else {
                    $customersQ->where('orders.created_at', '>=', now()->subDays(29)->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->subDays(29)->startOfDay());
                }
            } elseif ($period === 'day') {
                $ordersQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->startOfDay());
                if ($isAdmin) {
                    $customersQ->where('created_at', '>=', now()->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->startOfDay());
                } else {
                    $customersQ->where('orders.created_at', '>=', now()->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->startOfDay());
                }
            } else {
                $ordersQ->where(($isAdmin ? 'created_at' : 'orders.created_at'), '>=', now()->subDays(6)->startOfDay());
                if ($isAdmin) {
                    $customersQ->where('created_at', '>=', now()->subDays(6)->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->subDays(6)->startOfDay());
                } else {
                    $customersQ->where('orders.created_at', '>=', now()->subDays(6)->startOfDay());
                    $sellersQ->where('created_at', '>=', now()->subDays(6)->startOfDay());
                }
            }

            $ordersMap = array_fill_keys($labels, 0);
            foreach ($ordersQ->groupBy('date')->get() as $d) {
                $lbl = ($period === 'year') ? Carbon::parse($d->date)->format('M Y') : (($period === 'day') ? $d->date : Carbon::parse($d->date)->format('M d'));
                if (isset($ordersMap[$lbl])) $ordersMap[$lbl] = intval($d->cnt);
            }

            $customersMap = array_fill_keys($labels, 0);
            $sellersMap = array_fill_keys($labels, 0);
            foreach ($customersQ->groupBy('date')->get() as $d) {
                $lbl = ($period === 'year') ? Carbon::parse($d->date)->format('M Y') : (($period === 'day') ? $d->date : Carbon::parse($d->date)->format('M d'));
                if (isset($customersMap[$lbl])) $customersMap[$lbl] = intval($d->cnt);
            }
            foreach ($sellersQ->groupBy('date')->get() as $d) {
                $lbl = ($period === 'year') ? Carbon::parse($d->date)->format('M Y') : (($period === 'day') ? $d->date : Carbon::parse($d->date)->format('M d'));
                if (isset($sellersMap[$lbl])) $sellersMap[$lbl] = intval($d->cnt);
            }

            $chartData[$period] = [
                'labels'    => $labels,
                'revenue'   => array_values($revenueMap),
                'orders'    => array_values($ordersMap),
                'customers' => array_values($customersMap),
                'sellers'   => array_values($sellersMap),
            ];
        }

        // --- Per-year data (current year + previous 2 years) ---
        $yearsToGenerate = [$currentYear - 2, $currentYear - 1, $currentYear];

        foreach ($yearsToGenerate as $yr) {
            $isCurrentYear = ($yr === $currentYear);
            // For current year: Jan → current month, for past years: Jan → Dec
            $lastMonth = $isCurrentYear ? now()->month : 12;

            $yLabels = [];
            $yRevenueMap = $yOrdersMap = $yCustomersMap = $ySellersMap = [];
            for ($m = 1; $m <= $lastMonth; $m++) {
                $lbl = Carbon::create($yr, $m, 1)->format('M Y');
                $yLabels[] = $lbl;
                $yRevenueMap[$lbl] = 0;
                $yOrdersMap[$lbl] = 0;
                $yCustomersMap[$lbl] = 0;
                $ySellersMap[$lbl] = 0;
            }

            $startDate = Carbon::create($yr, 1, 1)->startOfDay();
            $endDate   = $isCurrentYear
                ? now()->endOfMonth()
                : Carbon::create($yr, 12, 31)->endOfDay();

            // Revenue
            if ($isAdmin) {
                $rQ = Order::select(DB::raw('DATE_FORMAT(created_at, "%b %Y") as date'), DB::raw('sum(total) as total'))
                    ->whereIn('status', ['completed', 'processing'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date')->get();
            } else {
                $rQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('videos', 'order_items.product_id', '=', 'videos.id')
                    ->where('videos.seller_id', $user->id)
                    ->whereIn('orders.status', ['completed', 'processing'])
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->select(DB::raw('DATE_FORMAT(orders.created_at, "%b %Y") as date'), DB::raw('sum(order_items.price) as total'))
                    ->groupBy('date')->get();
            }
            foreach ($rQ as $d) {
                if (isset($yRevenueMap[$d->date])) $yRevenueMap[$d->date] += floatval($d->total);
            }

            // Orders
            if ($isAdmin) {
                $oQ = Order::select(DB::raw('DATE_FORMAT(created_at, "%b %Y") as date'), DB::raw('count(*) as cnt'))
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date')->get();
            } else {
                $videoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();
                $oQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->whereIn('order_items.product_id', $videoIds ?: [-1])
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->select(DB::raw('DATE_FORMAT(orders.created_at, "%b %Y") as date'), DB::raw('count(distinct orders.id) as cnt'))
                    ->groupBy('date')->get();
            }
            foreach ($oQ as $d) {
                if (isset($yOrdersMap[$d->date])) $yOrdersMap[$d->date] = intval($d->cnt);
            }

            // Customers / Sellers (sellers tab)
            if ($isAdmin) {
                $cQ = User::where('role', 'customer')
                    ->select(DB::raw('DATE_FORMAT(created_at, "%b %Y") as date'), DB::raw('count(*) as cnt'))
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date')->get();
                $sQ = User::where('role', 'seller')
                    ->select(DB::raw('DATE_FORMAT(created_at, "%b %Y") as date'), DB::raw('count(*) as cnt'))
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date')->get();
            } else {
                $videoIds2 = isset($videoIds) ? $videoIds : Video::where('seller_id', $user->id)->pluck('id')->toArray();
                $cQ = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->whereIn('order_items.product_id', $videoIds2 ?: [-1])
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->select(DB::raw('DATE_FORMAT(orders.created_at, "%b %Y") as date'), DB::raw('count(distinct orders.user_id) as cnt'))
                    ->groupBy('date')->get();
                $sQ = DB::table('videos')
                    ->where('seller_id', $user->id)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->select(DB::raw('DATE_FORMAT(created_at, "%b %Y") as date'), DB::raw('count(*) as cnt'))
                    ->groupBy('date')->get();
            }
            foreach ($cQ as $d) { if (isset($yCustomersMap[$d->date])) $yCustomersMap[$d->date] = intval($d->cnt); }
            foreach ($sQ as $d) { if (isset($ySellersMap[$d->date]))   $ySellersMap[$d->date]   = intval($d->cnt); }

            $yearlyChartData[$yr] = [
                'labels'    => $yLabels,
                'revenue'   => array_values($yRevenueMap),
                'orders'    => array_values($yOrdersMap),
                'customers' => array_values($yCustomersMap),
                'sellers'   => array_values($ySellersMap),
            ];
        }

        // Summary stats
        if ($isAdmin) {
            $totalRevenue    = Order::whereIn('status', ['completed', 'processing'])->sum('total');
            $todayRevenue    = Order::whereIn('status', ['completed', 'processing'])->whereDate('created_at', today())->sum('total');
            $yesterdayRev    = Order::whereIn('status', ['completed', 'processing'])->whereDate('created_at', today()->subDay())->sum('total');
            $thisMonthRev    = Order::whereIn('status', ['completed', 'processing'])->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
            $lastMonthRev    = Order::whereIn('status', ['completed', 'processing'])->whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->sum('total');

            $revenueTrendPercent      = $lastMonthRev > 0 ? (($thisMonthRev - $lastMonthRev) / $lastMonthRev * 100) : ($thisMonthRev > 0 ? 100 : 0);
            $todayRevenueTrendPercent = $yesterdayRev > 0 ? (($todayRevenue - $yesterdayRev) / $yesterdayRev * 100) : ($todayRevenue > 0 ? 100 : 0);

            $totalUsers      = User::where('role', 'customer')->count();
            $activeSellers   = User::where('role', 'seller')->count();
            $activeSubscriptionsCount  = User::where('role', 'seller')->whereIn('vendor_subscription_active', ['active', 'yes'])->count();
            $totalSubscriptionPackages = \App\Models\SubscriptionPackage::count();
            $subscriptionRevenue       = Order::where('type', 'subscription')->whereIn('status', ['completed', 'processing'])->sum('total');
            if ($subscriptionRevenue == 0) {
                $subscriptionRevenue   = Order::where('type', 'subscription')->sum('total');
            }
            $latestOrders    = Order::with('user')->orderBy('created_at', 'desc')->take(4)->get();
            $recentCustomers = User::where('role', 'customer')->orderBy('created_at', 'desc')->take(4)->get();
            $latestCampaigns = \App\Models\Campaign::with('seller')->orderBy('created_at', 'desc')->take(4)->get();
            $latestSubscriptions = Order::with('user')->where('type', 'subscription')->orderBy('created_at', 'desc')->take(4)->get();
        } else {
            $sellerItemsQuery = function() use ($user) {
                return DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('videos', 'order_items.product_id', '=', 'videos.id')
                    ->where('videos.seller_id', $user->id)
                    ->whereIn('orders.status', ['completed', 'processing']);
            };

            $totalRevenue = $sellerItemsQuery()->sum(DB::raw('order_items.price * COALESCE(order_items.quantity, 1)'));
            $todayRevenue = $sellerItemsQuery()->whereDate('orders.created_at', today())->sum(DB::raw('order_items.price * COALESCE(order_items.quantity, 1)'));
            $yesterdayRev = $sellerItemsQuery()->whereDate('orders.created_at', today()->subDay())->sum(DB::raw('order_items.price * COALESCE(order_items.quantity, 1)'));
            $thisMonthRev = $sellerItemsQuery()->whereMonth('orders.created_at', now()->month)->whereYear('orders.created_at', now()->year)->sum(DB::raw('order_items.price * COALESCE(order_items.quantity, 1)'));
            $lastMonthRev = $sellerItemsQuery()->whereMonth('orders.created_at', now()->subMonth()->month)->whereYear('orders.created_at', now()->subMonth()->year)->sum(DB::raw('order_items.price * COALESCE(order_items.quantity, 1)'));

            $revenueTrendPercent      = $lastMonthRev > 0 ? (($thisMonthRev - $lastMonthRev) / $lastMonthRev * 100) : ($thisMonthRev > 0 ? 100 : 0);
            $todayRevenueTrendPercent = $yesterdayRev > 0 ? (($todayRevenue - $yesterdayRev) / $yesterdayRev * 100) : ($todayRevenue > 0 ? 100 : 0);

            $totalVideos     = Video::where('seller_id', $user->id)->count();
            $publishedVideos = Video::where('seller_id', $user->id)->where('status', 'publish')->count();
            $subscriptionOrdersCount = Order::where('user_id', $user->id)->where('type', 'subscription')->count();
            $latestOrders    = Order::select('orders.*')
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('videos', 'order_items.product_id', '=', 'videos.id')
                ->where('videos.seller_id', $user->id)
                ->with('user')
                ->orderBy('orders.created_at', 'desc')
                ->take(4)->distinct()->get();
            $recentCustomers = [];
            $latestCampaigns = \App\Models\Campaign::with('seller')->where('seller_id', $user->id)->orderBy('created_at', 'desc')->take(4)->get();
            $latestSubscriptions = Order::with('user')->where('user_id', $user->id)->where('type', 'subscription')->orderBy('created_at', 'desc')->take(4)->get();
            $totalUsers = $activeSellers = 0;
        }

        // Sparkline data (last 7 days revenue)
        $revenueTrendData = $chartData['week']['revenue'];
        $trendLabels      = $chartData['week']['labels'];
        $range            = 'week';

        // Category distribution (Fetch all data so JS can filter without reload)
        $baseCatQuery = DB::table('categories')
            ->join('videos', 'categories.id', '=', 'videos.category_id')
            ->select('categories.id', 'categories.name', 'categories.parent', DB::raw('count(videos.id) as count'));
        if (!$isAdmin) {
            $baseCatQuery->where('videos.seller_id', $user->id);
        }
        $categoryDataAll = $baseCatQuery->groupBy('categories.id', 'categories.name', 'categories.parent')->get();

        $processCategories = function($collection) {
            $sorted = $collection->sortByDesc('count')->values();
            $top5 = $sorted->take(5);
            $others = $sorted->skip(5);
            $labels = $top5->pluck('name')->toArray();
            $values = $top5->pluck('count')->map(fn($v) => (int)$v)->toArray();
            $othersData = [];
            if ($others->count() > 0) {
                $labels[] = 'Others (' . $others->count() . ' more)';
                $values[] = (int)$others->sum('count');
                $othersData = $others->values()->toArray();
            }
            return ['labels' => $labels, 'values' => $values, 'others' => $othersData];
        };

        $categoryDatasets = [
            'all' => $processCategories($categoryDataAll),
            'parents' => $processCategories($categoryDataAll->filter(fn($c) => empty($c->parent))),
            'subs' => $processCategories($categoryDataAll->filter(fn($c) => !empty($c->parent)))
        ];

        $activeCatData = $categoryDatasets[$catFilter] ?? $categoryDatasets['all'];
        $categoryLabels = $activeCatData['labels'];
        $categoryValues = $activeCatData['values'];
        $othersData     = collect($activeCatData['others']);

        $topVideosQuery = Video::with(['seller', 'brand'])->orderBy('views', 'desc')->take(5);
        if (!$isAdmin) {
            $topVideosQuery->where('seller_id', $user->id);
        }
        $topVideos = $topVideosQuery->get();

        if ($isAdmin) {
            return view('dashboard', compact(
                'totalRevenue', 'todayRevenue', 'revenueTrendPercent', 'todayRevenueTrendPercent', 'totalUsers', 'activeSellers',
                'activeSubscriptionsCount', 'totalSubscriptionPackages', 'subscriptionRevenue',
                'latestOrders', 'recentCustomers', 'isAdmin', 'latestCampaigns', 'latestSubscriptions',
                'trendLabels', 'revenueTrendData', 'categoryLabels', 'categoryValues',
                'range', 'catFilter', 'chartData', 'yearlyChartData', 'currentYear', 'othersData',
                'topVideos', 'categoryDatasets'
            ));
        } else {
            return view('dashboard', compact(
                'totalRevenue', 'todayRevenue', 'revenueTrendPercent', 'todayRevenueTrendPercent', 'totalVideos', 'publishedVideos',
                'subscriptionOrdersCount',
                'latestOrders', 'recentCustomers', 'isAdmin', 'latestCampaigns', 'latestSubscriptions',
                'trendLabels', 'revenueTrendData', 'categoryLabels', 'categoryValues',
                'range', 'catFilter', 'chartData', 'yearlyChartData', 'currentYear', 'othersData',
                'topVideos', 'categoryDatasets'
            ));
        }
    }
}
