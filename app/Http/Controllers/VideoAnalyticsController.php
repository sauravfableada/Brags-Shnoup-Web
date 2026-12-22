<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Video;
use App\Models\Brand;
use App\Models\User;
use App\Models\VideoView;
use App\Models\ProfileVisit;
use App\Models\VideoLinkClick;
use App\Models\VideoLike;
use App\Models\Wishlist;
use App\Models\ShnouponClaim;
use App\Models\VideoComment;
use App\Models\VideoShare;


class VideoAnalyticsController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────────────
    //  HELPERS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Resolve client IP from the request, honouring X-Forwarded-For proxies.
     */
    private function getClientIp(Request $request): string
    {
        return $request->header('X-Forwarded-For')
            ? explode(',', $request->header('X-Forwarded-For'))[0]
            : ($request->ip() ?? '0.0.0.0');
    }

    /**
     * Return a session-like fingerprint for guest deduplication.
     */
    private function getSessionId(Request $request): string
    {
        return $request->header('X-Session-Id') ?: session()->getId();
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  TRACK VIDEO VIEW
    //  POST /wp-json/brags/v1/customer/videos/{id}/view   (public)
    // ─────────────────────────────────────────────────────────────────────────────

    public function trackView(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $userId    = auth('api')->check() ? auth('api')->id() : null;
        $ip        = $this->getClientIp($request);
        $sessionId = $this->getSessionId($request);
        $watched   = intval($request->input('watched_seconds', 0));

        // ── Unique-view dedup: 24-hour window per user/IP ──
        $cutoff = Carbon::now()->subHours(24);

        if ($userId) {
            $alreadySeen = VideoView::where('video_id', $id)
                ->where('user_id', $userId)
                ->where('created_at', '>=', $cutoff)
                ->exists();
        } else {
            $alreadySeen = VideoView::where('video_id', $id)
                ->where('ip_address', $ip)
                ->where('created_at', '>=', $cutoff)
                ->exists();
        }

        $isUnique = !$alreadySeen;

        VideoView::create([
            'video_id'        => $video->id,
            'user_id'         => $userId,
            'ip_address'      => $ip,
            'session_id'      => $sessionId,
            'watched_seconds' => $watched,
            'is_unique'       => $isUnique,
        ]);

        // Increment counters on the videos row
        $video->increment('views');
        if ($isUnique) {
            $video->increment('unique_views');
        }

        return response()->json([
            'status'     => 'success',
            'message'    => 'View tracked.',
            'is_unique'  => $isUnique,
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  TRACK PROFILE VISIT
    //  POST /wp-json/brags/v1/customer/brands/{id}/visit  (public)
    // ─────────────────────────────────────────────────────────────────────────────

    public function trackProfileVisit(Request $request, $id)
    {
        $seller = \App\Models\User::find($id);
        if (!$seller || $seller->role !== 'seller') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Seller not found.',
            ], 404);
        }

        $brand = \App\Models\Brand::where('seller_id', $seller->id)->first();
        if (!$brand) {
            return response()->json([
                'status'  => 'error',
                'message' => 'This seller has no active brand profile.',
            ], 404);
        }

        $userId    = auth('api')->check() ? auth('api')->id() : null;
        $ip        = $this->getClientIp($request);
        $sessionId = $this->getSessionId($request);

        ProfileVisit::create([
            'brand_id'   => $brand->id,
            'seller_id'  => $brand->seller_id ?? null,
            'user_id'    => $userId,
            'ip_address' => $ip,
            'session_id' => $sessionId,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Profile visit tracked.',
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  TRACK LINK CLICK
    //  POST /wp-json/brags/v1/customer/videos/{id}/link-click  (public / auth)
    // ─────────────────────────────────────────────────────────────────────────────

    public function trackLinkClick(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $destinationLink = $request->input('destination_link') ?: $video->destination_link;

        if (empty($destinationLink)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'destination_link is required.',
            ], 400);
        }

        $userId = auth('api')->check() ? auth('api')->id() : null;

        VideoLinkClick::create([
            'video_id'         => $video->id,
            'user_id'          => $userId,
            'destination_link' => $destinationLink,
            'link_label'       => $request->input('link_label'),
            'ip_address'       => $this->getClientIp($request),
            'session_id'       => $this->getSessionId($request),
        ]);

        // Increment both the general clicks counter and the dedicated link_clicks counter
        $video->increment('clicks');
        $video->increment('link_clicks');

        return response()->json([
            'status'  => 'success',
            'message' => 'Link click tracked.',
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  TRACK VIDEO SHARE
    //  POST /wp-json/brags/v1/customer/videos/{id}/share  (public / auth)
    // ─────────────────────────────────────────────────────────────────────────────

    public function trackShare(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $userId = auth('api')->check() ? auth('api')->id() : null;

        \App\Models\VideoShare::create([
            'video_id'   => $video->id,
            'user_id'    => $userId,
            'ip_address' => $this->getClientIp($request),
            'session_id' => $this->getSessionId($request),
        ]);

        $video->increment('shares');

        return response()->json([
            'status'  => 'success',
            'message' => 'Video share tracked.',
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  CLAIM SHNOUPON
    //  POST /wp-json/brags/v1/customer/videos/{id}/claim-shnoupon  (JWT Auth)
    // ─────────────────────────────────────────────────────────────────────────────

    public function claimShnoupon(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        if (empty($video->shnoupon_code)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'no_shnoupon',
                'message' => 'This video does not have a SHNOUPON code.',
            ], 422);
        }

        $user      = $request->user();
        $userId    = $user ? $user->id : null;
        $coupon    = $video->shnoupon_code;
        $ip        = $this->getClientIp($request);
        $sessionId = $this->getSessionId($request);

        // Prevent duplicate claims by same user within 24 hours
        if ($userId) {
            $alreadyClaimed = ShnouponClaim::where('video_id', $id)
                ->where('user_id', $userId)
                ->where('coupon_code', $coupon)
                ->where('created_at', '>=', Carbon::now()->subHours(24))
                ->exists();

            if ($alreadyClaimed) {
                return response()->json([
                    'status'      => 'success',
                    'message'     => 'You have already claimed this SHNOUPON.',
                    'coupon_code' => $coupon,
                    'is_new'      => false,
                ], 200);
            }
        }

        ShnouponClaim::create([
            'video_id'    => $video->id,
            'user_id'     => $userId,
            'coupon_code' => $coupon,
            'ip_address'  => $ip,
            'session_id'  => $sessionId,
        ]);

        $video->increment('shnoupon_claims_count');

        return response()->json([
            'status'      => 'success',
            'message'     => 'SHNOUPON claimed successfully.',
            'coupon_code' => $coupon,
            'is_new'      => true,
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  LIST COMMENTS
    //  GET /wp-json/brags/v1/customer/videos/{id}/comments  (public)
    // ─────────────────────────────────────────────────────────────────────────────

    public function listComments(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        if (!$video->comments_enabled) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Comments are disabled for this video.',
                'data'    => [],
                'total'   => 0,
            ], 200);
        }

        $perPage  = intval($request->input('per_page', 20));
        $comments = VideoComment::where('video_id', $id)
            ->whereNull('parent_id')
            ->where('is_approved', true)
            ->with(['user:id,name,avatar', 'replies.user:id,name,avatar'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $data = $comments->items();
        $formatted = array_map(function ($comment) use ($video) {
            $replies = $comment->replies ? $comment->replies->map(function ($r) use ($video) {
                return [
                    'id'              => $r->id,
                    'parent_id'       => $r->parent_id,
                    'comment'         => $r->comment,
                    'user_id'         => $r->user_id,
                    'user_name'       => optional($r->user)->name ?? 'User',
                    'user_avatar'     => optional($r->user)->avatar ?? null,
                    'is_seller_reply' => ($r->user_id == $video->seller_id),
                    'created_at'      => $r->created_at->toIso8601String(),
                ];
            }) : [];

            return [
                'id'              => $comment->id,
                'comment'         => $comment->comment,
                'user_id'         => $comment->user_id,
                'user_name'       => optional($comment->user)->name ?? 'User',
                'user_avatar'     => optional($comment->user)->avatar ?? null,
                'is_seller_reply' => ($comment->user_id == $video->seller_id),
                'created_at'      => $comment->created_at->toIso8601String(),
                'replies'         => $replies,
            ];
        }, $data);

        return response()->json([
            'status'       => 'success',
            'data'         => $formatted,
            'total'        => $comments->total(),
            'current_page' => $comments->currentPage(),
            'last_page'    => $comments->lastPage(),
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  VENDOR REPLY TO COMMENT
    //  POST /wp-json/brags/v1/vendor/videos/{id}/comments/{comment_id}/reply (JWT)
    // ─────────────────────────────────────────────────────────────────────────────

    public function replyToComment(Request $request, $id, $commentId)
    {
        $vendor = $request->user();
        $video  = Video::where('id', $id)->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        if ($video->seller_id != $vendor->id && $vendor->role !== 'administrator') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized. You can only reply to comments on your own videos.',
            ], 403);
        }

        $parentComment = VideoComment::where('id', $commentId)
            ->where('video_id', $video->id)
            ->first();

        if (!$parentComment) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parent comment not found.',
            ], 404);
        }

        $commentText = trim($request->input('comment', ''));
        if (empty($commentText)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'comment field is required to reply.',
            ], 400);
        }

        $reply = VideoComment::create([
            'video_id'    => $video->id,
            'parent_id'   => $parentComment->id,
            'user_id'     => $vendor->id,
            'comment'     => $commentText,
            'is_approved' => true,
        ]);

        $video->increment('comments_count');

        try {
            $sellerName = $vendor->business_name ?: ($vendor->dokan_store_name ?: ($vendor->name ?: 'Seller'));
            \App\Services\NotificationService::send(
                $parentComment->user_id,
                'Seller Replied to Your Comment',
                "{$sellerName} replied: " . \Illuminate\Support\Str::limit($commentText, 50),
                [
                    'type'       => 'comment_reply',
                    'video_id'   => (string) $video->id,
                    'comment_id' => (string) $reply->id,
                ]
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send seller comment reply notification: " . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Reply posted successfully.',
            'data'    => [
                'id'               => $reply->id,
                'parent_id'        => $parentComment->id,
                'comment'          => $reply->comment,
                'user_id'          => $vendor->id,
                'user_name'        => $vendor->name,
                'user_avatar'      => $vendor->avatar ?? null,
                'is_seller_reply'  => true,
                'created_at'       => $reply->created_at->toIso8601String(),
            ],
        ], 201);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  POST COMMENT
    //  POST /wp-json/brags/v1/customer/videos/{id}/comments  (JWT Auth)
    // ─────────────────────────────────────────────────────────────────────────────

    public function postComment(Request $request, $id)
    {
        $video = Video::where('id', $id)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        if (!$video->comments_enabled) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'comments_disabled',
                'message' => 'Comments are disabled for this video.',
            ], 422);
        }

        $commentText = trim($request->input('comment', ''));
        if (empty($commentText)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'comment field is required.',
            ], 400);
        }

        if (mb_strlen($commentText) > 1000) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'comment_too_long',
                'message' => 'Comment cannot exceed 1000 characters.',
            ], 422);
        }

        $user    = $request->user();
        $comment = VideoComment::create([
            'video_id'    => $video->id,
            'user_id'     => $user->id,
            'comment'     => $commentText,
            'is_approved' => true,
        ]);

        $video->increment('comments_count');

        if ($video->seller_id && $video->seller_id !== $user->id) {
            try {
                \App\Services\NotificationService::send(
                    $video->seller_id,
                    'New Comment on Your SHNOUP',
                    "{$user->name} commented: " . \Illuminate\Support\Str::limit($commentText, 50),
                    [
                        'type'       => 'new_comment',
                        'video_id'   => (string) $video->id,
                        'comment_id' => (string) $comment->id,
                    ]
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send seller new comment notification: " . $e->getMessage());
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Comment posted successfully.',
            'data'    => [
                'id'         => $comment->id,
                'comment'    => $comment->comment,
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'user_avatar'=> $user->avatar ?? null,
                'created_at' => $comment->created_at->toIso8601String(),
            ],
        ], 201);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  DELETE COMMENT
    //  DELETE /wp-json/brags/v1/customer/videos/{id}/comments/{comment_id}  (JWT)
    // ─────────────────────────────────────────────────────────────────────────────

    public function deleteComment(Request $request, $id, $commentId)
    {
        $user    = $request->user();
        $comment = VideoComment::where('id', $commentId)
            ->where('video_id', $id)
            ->first();

        if (!$comment) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Comment not found.',
            ], 404);
        }

        // Only the comment owner can delete their own comment
        if ($comment->user_id !== $user->id) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized. You can only delete your own comments.',
            ], 403);
        }

        $comment->delete();

        // Decrement counter (floor at 0)
        $video = Video::find($id);
        if ($video && $video->comments_count > 0) {
            $video->decrement('comments_count');
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Comment deleted successfully.',
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  REPORT COMMENT
    //  POST /wp-json/brags/v1/customer/comments/{id}/report  (JWT / Public)
    // ─────────────────────────────────────────────────────────────────────────────

    public function reportComment(Request $request, $id)
    {
        $comment = VideoComment::find($id);

        if (!$comment) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Comment not found.',
            ], 404);
        }

        $reason  = trim($request->input('reason', 'Inappropriate content'));
        $details = trim($request->input('details', ''));
        $userId  = auth('api')->check() ? auth('api')->id() : ($request->user() ? $request->user()->id : null);

        \App\Models\CommentReport::create([
            'comment_id' => $comment->id,
            'user_id'    => $userId,
            'reason'     => $reason,
            'details'    => $details,
            'status'     => 'pending',
        ]);

        $admins = \App\Models\User::where('role', 'administrator')->get();
        foreach ($admins as $admin) {
            try {
                \App\Services\NotificationService::send(
                    $admin->id,
                    'Comment Reported',
                    "A comment was reported for: {$reason}.",
                    [
                        'type'       => 'comment_report',
                        'comment_id' => (string) $comment->id,
                    ]
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to notify admin of reported comment: " . $e->getMessage());
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Comment reported successfully. Our moderation team will review it.',
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  GET SINGLE VIDEO STATS
    //  GET /wp-json/brags/v1/vendor/videos/{id}/stats  (JWT Auth — vendor only)
    // ─────────────────────────────────────────────────────────────────────────────

    public function getVideoStats(Request $request, $id)
    {
        $user  = $request->user();
        $videoQuery = Video::where('id', $id);
        if ($user->role !== 'administrator') {
            $videoQuery->where('seller_id', $user->id);
        }
        $video = $videoQuery->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found or access denied.',
            ], 404);
        }

        // Date range filter
        $filter = $request->input('filter');
        $from = null;
        $to = Carbon::now()->endOfDay();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $from = Carbon::parse($request->input('start_date'))->startOfDay();
            $to = Carbon::parse($request->input('end_date'))->endOfDay();
        } elseif ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->input('from'))->startOfDay();
            $to = Carbon::parse($request->input('to'))->endOfDay();
        } elseif ($filter) {
            if ($filter === 'custom') {
                $from = Carbon::now()->subDays(30)->startOfDay();
            } elseif ($filter === 'today') {
                $from = Carbon::now()->startOfDay();
            } elseif ($filter === 'yesterday') {
                $from = Carbon::yesterday()->startOfDay();
                $to = Carbon::yesterday()->endOfDay();
            } elseif ($filter === 'weekly' || $filter === 'last_7_days') {
                $from = Carbon::now()->subDays(6)->startOfDay();
            } elseif ($filter === 'monthly' || $filter === 'last_30_days') {
                $from = Carbon::now()->subDays(29)->startOfDay();
            } elseif ($filter === 'this_month' || $filter === 'this month') {
                $from = Carbon::now()->startOfMonth();
            } elseif ($filter === 'last_month' || $filter === 'last month') {
                $from = Carbon::now()->subMonth()->startOfMonth();
                $to = Carbon::now()->subMonth()->endOfMonth();
            } elseif ($filter === 'ytd') {
                $from = Carbon::now()->startOfYear();
            } elseif ($filter === 'all_time') {
                $from = Carbon::create(2000, 1, 1)->startOfDay();
            } else {
                $from = Carbon::now()->subDays(30)->startOfDay();
            }
        } else {
            $from = $request->input('from')
                ? Carbon::parse($request->input('from'))->startOfDay()
                : Carbon::now()->subDays(30)->startOfDay();
            $to   = $request->input('to')
                ? Carbon::parse($request->input('to'))->endOfDay()
                : Carbon::now()->endOfDay();
        }

        // ── Followers: count users who follow this video's brand ──
        $brand      = Brand::find($video->brand_id);
        $followerCount = 0;
        if ($brand) {
            $followerCount = User::whereJsonContains('followed_brands', $brand->id)->count();
        }

        // ── Unique Views (from video_views table in date range) ──
        $uniqueViewsInRange = VideoView::where('video_id', $video->id)
            ->where('is_unique', true)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── Total Views in range ──
        $totalViewsInRange = VideoView::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── Profile Visits for this brand in range ──
        $profileVisitsInRange = $brand
            ? ProfileVisit::where('brand_id', $brand->id)
                ->whereBetween('created_at', [$from, $to])
                ->count()
            : 0;

        // ── Link click breakdown ──
        $linkClickBreakdown = VideoLinkClick::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->select('destination_link', DB::raw('count(*) as clicks'))
            ->groupBy('destination_link')
            ->orderByDesc('clicks')
            ->get()
            ->map(fn($row) => [
                'url'    => $row->destination_link,
                'clicks' => (int) $row->clicks,
            ])
            ->values()
            ->toArray();

        $linkClicksTotal = array_sum(array_column($linkClickBreakdown, 'clicks'));

        // ── SHNOUPON Claims in range ──
        $shnouponClaims = ShnouponClaim::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── Saves in range ──
        $savesInRange = Wishlist::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── Comments in range ──
        $commentsInRange = VideoComment::where('video_id', $video->id)
            ->where('is_approved', true)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── Likes in range ──
        $likesInRange = VideoLike::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();
            
        // ── Shares in range ──
        $sharesInRange = VideoShare::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // ── User-Wise Viewer Breakdown ──
        $viewerBreakdown = VideoView::where('video_id', $video->id)
            ->whereBetween('created_at', [$from, $to])
            ->select('user_id', DB::raw('count(*) as view_count'))
            ->groupBy('user_id')
            ->orderByDesc('view_count')
            ->get()
            ->map(function ($row) {
                if ($row->user_id) {
                    $u = User::find($row->user_id);
                    $name = $u ? $u->name : 'Unknown User';
                    $avatar = $u ? $u->avatar : null;
                } else {
                    // Based on the Implementation Plan feedback request, defaulting to Guest Viewer
                    $name = 'Guest Viewer';
                    $avatar = null;
                }
                return [
                    'user_id' => $row->user_id,
                    'name' => $name,
                    'avatar' => $avatar,
                    'view_count' => (int) $row->view_count,
                ];
            });

        // ── Views trend (last 7 days within range) ──
        $trendDays = min(7, $from->diffInDays($to) + 1);
        $viewTrend = [];
        for ($i = $trendDays - 1; $i >= 0; $i--) {
            $day    = Carbon::now()->subDays($i)->format('Y-m-d');
            $label  = Carbon::now()->subDays($i)->format('M d');
            $viewTrend[$label] = VideoView::where('video_id', $video->id)
                ->whereDate('created_at', $day)
                ->count();
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'video_id'              => $video->id,
                'title'                 => $video->caption ?: 'SHNOUP #' . $video->id,
                'status'                => $video->status,
                'date_range'            => [
                    'from' => $from->toDateString(),
                    'to'   => $to->toDateString(),
                ],
                // ── Core Metrics ──
                'total_views'           => $totalViewsInRange,
                'unique_views'          => $uniqueViewsInRange,
                'profile_visits'        => $profileVisitsInRange,
                'followers'             => $followerCount,
                'link_clicks'           => $linkClicksTotal,
                'link_click_breakdown'  => $linkClickBreakdown,
                'likes'                 => $likesInRange,
                'shares'                => $sharesInRange,
                'saves'                 => $savesInRange,
                'shnoupon_claims'       => $shnouponClaims,
                'comments_count'        => $commentsInRange,
                'comments_enabled'      => (bool) $video->comments_enabled,
                // ── Extra ──
                'watch_time_seconds'    => (float) $video->watch_time_seconds,
                'view_trend'            => $viewTrend,
                'viewer_breakdown'      => $viewerBreakdown,
            ],
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  GET OVERALL SELLER ANALYTICS (Overview)
    //  GET /wp-json/brags/v1/vendor/analytics/overview  (JWT Auth — vendor only)
    // ─────────────────────────────────────────────────────────────────────────────

    public function getOverallStats(Request $request)
    {
        $user = $request->user();

        $filter = $request->input('filter') ?: 'last_30_days';
        $from = null;
        $to = Carbon::now()->endOfDay();

        // 1. If explicit dates are provided, always respect them (as seen in client logs)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $from = Carbon::parse($request->input('start_date'))->startOfDay();
            $to = Carbon::parse($request->input('end_date'))->endOfDay();
        } elseif ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->input('from'))->startOfDay();
            $to = Carbon::parse($request->input('to'))->endOfDay();
        } else {
            // 2. Otherwise calculate based on the filter string
            if ($filter === 'custom') {
                $from = Carbon::now()->subDays(30)->startOfDay();
            } elseif ($filter === 'today') {
                $from = Carbon::now()->startOfDay();
            } elseif ($filter === 'yesterday') {
                $from = Carbon::yesterday()->startOfDay();
                $to = Carbon::yesterday()->endOfDay();
            } elseif ($filter === 'weekly' || $filter === 'last_7_days') {
                $from = Carbon::now()->subDays(6)->startOfDay();
            } elseif ($filter === 'monthly' || $filter === 'last_30_days') {
                $from = Carbon::now()->subDays(29)->startOfDay();
            } elseif ($filter === 'this_month' || $filter === 'this month') {
                $from = Carbon::now()->startOfMonth();
            } elseif ($filter === 'last_month' || $filter === 'last month') {
                $from = Carbon::now()->subMonth()->startOfMonth();
                $to = Carbon::now()->subMonth()->endOfMonth();
            } elseif ($filter === 'ytd') {
                $from = Carbon::now()->startOfYear();
            } elseif ($filter === 'all_time') {
                $from = Carbon::create(2000, 1, 1)->startOfDay(); // early enough
            } else {
                $from = Carbon::now()->subDays(30)->startOfDay();
            }
        }

        // All videos for this seller
        $videoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();

        if (empty($videoIds)) {
            return response()->json([
                'status' => 'success',
                'data'   => $this->buildEmptyOverview($from, $to),
            ], 200);
        }

        // ── Aggregated Counters from videos table ──
        $totals = Video::where('seller_id', $user->id)->selectRaw(
            'COALESCE(SUM(views), 0) as total_views,
             COALESCE(SUM(unique_views), 0) as total_unique_views,
             COALESCE(SUM(likes), 0) as total_likes,
             COALESCE(SUM(shares), 0) as total_shares,
             COALESCE(SUM(clicks), 0) as total_clicks,
             COALESCE(SUM(link_clicks), 0) as total_link_clicks,
             COALESCE(SUM(saves), 0) as total_saves,
             COALESCE(SUM(shnoupon_claims_count), 0) as total_shnoupon_claims,
             COALESCE(SUM(comments_count), 0) as total_comments,
             COALESCE(SUM(watch_time_seconds), 0) as total_watch_time'
        )->first();

        // ── Analytics table counts within date range ──
        $uniqueViewsInRange = VideoView::whereIn('video_id', $videoIds)
            ->where('is_unique', true)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $totalViewsInRange = VideoView::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $linkClicksInRange = VideoLinkClick::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $shnouponClaimsInRange = ShnouponClaim::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $savesInRange = Wishlist::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $likesInRange = VideoLike::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();
            
        $sharesInRange = VideoShare::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();
            
        $commentsInRange = VideoComment::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->count();
            
        $watchTimeInRange = VideoView::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->sum('watched_seconds');

        // ── Profile Visits for all brands owned by this seller ──
        $brandIds = Brand::where('seller_id', $user->id)->pluck('id')->toArray();
        $profileVisitsInRange = !empty($brandIds)
            ? ProfileVisit::whereIn('brand_id', $brandIds)
                ->whereBetween('created_at', [$from, $to])
                ->count()
            : 0;

        // ── Followers count (users following any of seller's brands) ──
        $followerCount = 0;
        foreach ($brandIds as $brandId) {
            $followerCount += User::whereJsonContains('followed_brands', $brandId)->count();
        }

        // ── Top performing videos ──
        // Note: For top performing in range, we should ideally sum views from VideoView but for simplicity we can fall back to all-time or leave as is if only overall stats is needed
        $topVideos = Video::where('seller_id', $user->id)
            ->with('brand')
            ->orderByDesc('views')
            ->take(5)
            ->get()
            ->map(fn($v) => [
                'id'         => $v->id,
                'title'      => $v->caption ?: 'SHNOUP #' . $v->id,
                'brand_name' => optional($v->brand)->name ?? '',
                'views'      => (int) $v->views,
                'unique_views' => (int) $v->unique_views,
                'likes'      => (int) $v->likes,
                'shares'     => (int) $v->shares,
                'saves'      => (int) $v->saves,
                'clicks'     => (int) $v->clicks,
            ]);

        // ── 7-Day View Trend ──
        $viewTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day   = Carbon::now()->subDays($i)->format('Y-m-d');
            $label = Carbon::now()->subDays($i)->format('M d');
            $viewTrend[$label] = VideoView::whereIn('video_id', $videoIds)
                ->whereDate('created_at', $day)
                ->count();
        }

        // ── Link click breakdown (top URLs) ──
        $linkClickBreakdown = VideoLinkClick::whereIn('video_id', $videoIds)
            ->whereBetween('created_at', [$from, $to])
            ->select('destination_link', DB::raw('count(*) as clicks'))
            ->groupBy('destination_link')
            ->orderByDesc('clicks')
            ->take(10)
            ->get()
            ->map(fn($row) => [
                'url'    => $row->destination_link,
                'clicks' => (int) $row->clicks,
            ])
            ->values()
            ->toArray();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'date_range'             => [
                    'from' => $from->toDateString(),
                    'to'   => $to->toDateString(),
                ],
                // ── Range-based metrics (from analytics tables) ──
                'total_views'            => $totalViewsInRange,
                'unique_views'           => $uniqueViewsInRange,
                'profile_visits'         => $profileVisitsInRange,
                'followers'              => $followerCount,
                'link_clicks'            => $linkClicksInRange,
                'link_click_breakdown'   => $linkClickBreakdown,
                'likes'                  => $likesInRange,
                'shares'                 => $sharesInRange,
                'saves'                  => $savesInRange,
                'shnoupon_claims'        => $shnouponClaimsInRange,
                'comments'               => $commentsInRange,
                'watch_time_seconds'     => (float) $watchTimeInRange,
                // ── Breakdowns ──
                'top_videos'             => $topVideos,
                'view_trend'             => $viewTrend,
            ],
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  PRIVATE: empty overview skeleton
    // ─────────────────────────────────────────────────────────────────────────────

    private function buildEmptyOverview(Carbon $from, Carbon $to): array
    {
        return [
            'date_range'           => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'total_views'          => 0,
            'unique_views'         => 0,
            'profile_visits'       => 0,
            'followers'            => 0,
            'link_clicks'          => 0,
            'link_click_breakdown' => [],
            'likes'                => 0,
            'shares'               => 0,
            'saves'                => 0,
            'shnoupon_claims'      => 0,
            'comments'             => 0,
            'watch_time_seconds'   => 0.0,
            'top_videos'           => [],
            'view_trend'           => [],
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────────

    //  LIKE A VIDEO
    //  POST /wp-json/brags/v1/customer/videos/{id}/like  (JWT Auth)
    // ─────────────────────────────────────────────────────────────────────────────


    public function likeVideo(Request $request, $id)
    {
        $user  = $request->user();
        $video = Video::where('id', $id)->where('status', 'publish')->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $alreadyLiked = VideoLike::where('video_id', $video->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyLiked) {
            return response()->json([
                'status'      => 'success',
                'message'     => 'You have already liked this video.',
                'is_liked'    => true,
                'likes_count' => (int) $video->likes,
            ], 200);
        }

        // Record the like
        VideoLike::create([
            'video_id' => $video->id,
            'user_id'  => $user->id,
        ]);

        // Increment the counter on the videos row
        $video->increment('likes');

        return response()->json([
            'status'      => 'success',
            'message'     => 'Video liked.',
            'is_liked'    => true,
            'likes_count' => (int) $video->fresh()->likes,
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  UNLIKE A VIDEO
    //  DELETE /wp-json/brags/v1/customer/videos/{id}/like  (JWT Auth)
    // ─────────────────────────────────────────────────────────────────────────────

    public function unlikeVideo(Request $request, $id)
    {
        $user  = $request->user();
        $video = Video::where('id', $id)->where('status', 'publish')->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $deleted = VideoLike::where('video_id', $video->id)
            ->where('user_id', $user->id)
            ->delete();

        if ($deleted) {
            // Decrement counter, floor at 0
            if ($video->likes > 0) {
                $video->decrement('likes');
            }
        }

        return response()->json([
            'status'      => 'success',
            'message'     => $deleted ? 'Video unliked.' : 'You had not liked this video.',
            'is_liked'    => false,
            'likes_count' => (int) $video->fresh()->likes,
        ], 200);
    }

    /**
     * POST/PATCH /vendor/videos/{id}/comments-toggle (JWT Auth)
     * Allows a vendor to enable or disable comments on their video.
     */
    public function toggleComments(Request $request, $id)
    {
        $user = $request->user();
        $video = Video::where('id', $id);
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found or access denied.',
            ], 404);
        }

        if ($request->has('comments_enabled')) {
            $video->comments_enabled = $request->boolean('comments_enabled');
        } else {
            $video->comments_enabled = !$video->comments_enabled;
        }

        $video->save();

        return response()->json([
            'status'           => 'success',
            'message'          => $video->comments_enabled ? 'Comments enabled for this video.' : 'Comments disabled for this video.',
            'comments_enabled' => (bool) $video->comments_enabled,
        ], 200);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    //  GET SINGLE VIDEO ANALYTICS PAGE (Web Route)
    //  GET /seller/videos/{id}/analytics
    // ─────────────────────────────────────────────────────────────────────────────
    public function showVideoAnalyticsPage(Request $request, $id)
    {
        $user  = $request->user();
        $videoQuery = Video::where('id', $id);
        if ($user->role !== 'administrator') {
            $videoQuery->where('seller_id', $user->id);
        }
        $video = $videoQuery->first();

        if (!$video) {
            abort(404, 'Video not found or access denied.');
        }

        // Aggregate User Engagement for the Table
        // 1. Views
        $views = VideoView::where('video_id', $id)
            ->select('user_id', DB::raw('count(*) as view_count'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // 2. Likes
        $likes = \App\Models\VideoLike::where('video_id', $id)
            ->pluck('user_id');

        // 3. Comments
        $comments = VideoComment::where('video_id', $id)
            ->where('is_approved', true)
            ->select('user_id', DB::raw('count(*) as comment_count'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $userIds = $views->keys()
            ->merge($likes)
            ->merge($comments->keys())
            ->unique()
            ->filter(); // removes null/empty values (Guest Viewers)

        $users = User::whereIn('id', $userIds)->get(['id', 'name', 'email', 'avatar']);
        
        $engagement = collect();
        
        // Add Registered Users
        foreach ($users as $u) {
            $engagement->push([
                'user_id'  => $u->id,
                'name'     => $u->name,
                'email'    => $u->email,
                'avatar'   => $u->avatar,
                'views'    => isset($views[$u->id]) ? $views[$u->id]->view_count : 0,
                'liked'    => $likes->contains($u->id),
                'comments' => isset($comments[$u->id]) ? $comments[$u->id]->comment_count : 0,
            ]);
        }
        
        // Sort by most views
        $engagement = $engagement->sortByDesc('views')->values();

        return view('seller.video_analytics', [
            'video' => $video,
            'engagement' => $engagement
        ]);
    }
}
