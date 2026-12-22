<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Brand;
use App\Models\Video;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'administrator';

        $filter = $request->input('filter') ?: 'all_time';
        $startDate = null;
        $endDate = Carbon::now()->endOfDay();
        
        if ($filter === 'custom') {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
                $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
            }
        } elseif ($filter === 'today') {
            $startDate = Carbon::now()->startOfDay();
        } elseif ($filter === 'yesterday') {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
        } elseif ($filter === 'last_7_days') {
            $startDate = Carbon::now()->subDays(6)->startOfDay();
        } elseif ($filter === 'last_30_days') {
            $startDate = Carbon::now()->subDays(29)->startOfDay();
        } elseif ($filter === 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
        } elseif ($filter === 'last_month') {
            $startDate = Carbon::now()->subMonth()->startOfMonth();
            $endDate = Carbon::now()->subMonth()->endOfMonth();
        } elseif ($filter === 'ytd') {
            $startDate = Carbon::now()->startOfYear();
        }

        // 1. Video Metrics
        if ($isAdmin) {
            $videoQuery = Video::query();
        } else {
            $videoQuery = Video::where('seller_id', $user->id);
        }

        if ($startDate) {
            $videoQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Video counts (based on creation date within range)
        $totalVideos = (clone $videoQuery)->count();
        $publishedVideos = (clone $videoQuery)->where('status', 'publish')->count();
        $draftVideos = (clone $videoQuery)->where('status', 'draft')->count();
        $pendingVideos = (clone $videoQuery)->where('status', 'pending')->count();

        // ── Event metrics (based on event date within range) ──
        if ($isAdmin) {
            $allVideoIds = Video::pluck('id')->toArray();
        } else {
            $allVideoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();
        }

        if ($startDate) {
            $totalViews = \App\Models\VideoView::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalUniqueViews = \App\Models\VideoView::whereIn('video_id', $allVideoIds)->where('is_unique', true)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalLikes = \App\Models\VideoLike::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalShares = \App\Models\VideoShare::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalClicks = \App\Models\VideoLinkClick::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalComments = \App\Models\VideoComment::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalShnouponClaims = \App\Models\ShnouponClaim::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
            $totalWatchTime = \App\Models\VideoView::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->sum('watched_seconds');
            $totalSaves = \App\Models\Wishlist::whereIn('video_id', $allVideoIds)->whereBetween('created_at', [$startDate, $endDate])->count();
        } else {
            $totalViews = Video::whereIn('id', $allVideoIds)->sum('views');
            $totalUniqueViews = Video::whereIn('id', $allVideoIds)->sum('unique_views');
            $totalLikes = Video::whereIn('id', $allVideoIds)->sum('likes');
            $totalShares = Video::whereIn('id', $allVideoIds)->sum('shares');
            $totalClicks = Video::whereIn('id', $allVideoIds)->sum('clicks');
            $totalComments = Video::whereIn('id', $allVideoIds)->sum('comments_count');
            $totalShnouponClaims = Video::whereIn('id', $allVideoIds)->sum('shnoupon_claims_count');
            $totalWatchTime = Video::whereIn('id', $allVideoIds)->sum('watch_time_seconds');
            $totalSaves = Video::whereIn('id', $allVideoIds)->sum('saves');
        }

        // Followers (all time)
        $totalFollowers = 0;
        if ($isAdmin) {
            $brandIds = \App\Models\Brand::pluck('id')->toArray();
        } else {
            $brandIds = \App\Models\Brand::where('seller_id', $user->id)->pluck('id')->toArray();
        }
        if (!empty($brandIds)) {
            $usersWithFollows = \App\Models\User::whereNotNull('followed_brands')->get(['followed_brands']);
            foreach ($usersWithFollows as $u) {
                $followed = is_string($u->followed_brands) ? json_decode($u->followed_brands, true) : $u->followed_brands;
                if (is_array($followed) && count(array_intersect($followed, $brandIds)) > 0) {
                    $totalFollowers++;
                }
            }
        }
        
        $avgViews = $totalVideos > 0 ? $totalViews / $totalVideos : 0;


        // Top performing videos
        $topVideos = (clone $videoQuery)
            ->with(['brand'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        // 2. Brand Metrics
        $brandMetricQuery = Brand::query();
        if (!$isAdmin) {
            $brandMetricQuery->where('brands.seller_id', $user->id);
        }
        
        $topBrands = $brandMetricQuery
            ->leftJoin('videos', 'brands.id', '=', 'videos.brand_id')
            ->select(
                'brands.id', 
                'brands.name', 
                'brands.slug', 
                'brands.status',
                DB::raw('count(videos.id) as videos_count'),
                DB::raw('COALESCE(sum(videos.views), 0) as total_views')
            )
            ->groupBy('brands.id', 'brands.name', 'brands.slug', 'brands.status')
            ->orderBy('total_views', 'desc')
            ->get();

        // 3. Trends (Last 7 days)
        $uploadTrendData = [];
        $viewTrendData = [];
        for ($i = 6; $i >= 0; $i--) {
            $label = now()->subDays($i)->format('M d');
            $uploadTrendData[$label] = 0;
            $viewTrendData[$label] = 0;
        }

        $videosData = (clone $videoQuery)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as count'),
                DB::raw('sum(views) as total_views')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->get();

        foreach ($videosData as $data) {
            $label = Carbon::parse($data->date)->format('M d');
            if (isset($uploadTrendData[$label])) {
                $uploadTrendData[$label] = $data->count;
                $viewTrendData[$label] = intval($data->total_views);
            }
        }

        return view('seller.analytics', compact(
                'isAdmin', 'user', 'totalVideos', 'publishedVideos', 'draftVideos', 'pendingVideos',
                'totalViews', 'totalUniqueViews', 'totalLikes', 'totalShares', 'totalSaves', 'totalFollowers', 'totalClicks',
                'totalComments', 'totalShnouponClaims', 'totalWatchTime', 'avgViews', 'topVideos',
                'topBrands', 'uploadTrendData', 'viewTrendData'
            ));
    }
}
