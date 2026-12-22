<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\CommentReport;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SellerCommentController extends Controller
{
    /**
     * Get formatted seller comments data (shared helper for API & Web Dashboard).
     */
    public function getSellerCommentsData(User $seller, Request $request)
    {
        // Get all video IDs belonging to this seller
        $videoIds = Video::where('seller_id', $seller->id)->pluck('id')->toArray();

        if (empty($videoIds)) {
            return [
                'comments' => [],
                'counts'   => [
                    'all'       => 0,
                    'unreplied' => 0,
                    'replied'   => 0,
                    'reported'  => 0,
                ],
                'pagination' => [
                    'total'        => 0,
                    'per_page'     => 20,
                    'current_page' => 1,
                    'last_page'    => 1,
                ],
            ];
        }

        // Base query for top-level comments on seller's videos
        $baseQuery = VideoComment::whereIn('video_id', $videoIds)
            ->whereNull('parent_id')
            ->where('is_approved', true);

        // Fetch reported comment IDs by this seller
        $reportedCommentIds = CommentReport::where('user_id', $seller->id)
            ->pluck('comment_id')
            ->toArray();

        // Calculate counts for each filter tab
        $allCommentsCount = (clone $baseQuery)->count();
        $unrepliedCount   = (clone $baseQuery)->whereDoesntHave('replies', function ($q) use ($seller) {
            $q->where('user_id', $seller->id);
        })->count();
        $repliedCount     = (clone $baseQuery)->whereHas('replies', function ($q) use ($seller) {
            $q->where('user_id', $seller->id);
        })->count();
        $reportedCount    = count($reportedCommentIds);

        // Apply tab filter
        $filter = strtolower($request->input('filter', 'all'));
        $query  = clone $baseQuery;

        if ($filter === 'unreplied') {
            $query->whereDoesntHave('replies', function ($q) use ($seller) {
                $q->where('user_id', $seller->id);
            });
        } elseif ($filter === 'replied') {
            $query->whereHas('replies', function ($q) use ($seller) {
                $q->where('user_id', $seller->id);
            });
        } elseif ($filter === 'reported') {
            $query->whereIn('id', $reportedCommentIds);
        }

        // Optional search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('video', function ($vq) use ($search) {
                      $vq->where('caption', 'like', "%{$search}%")
                        ->orWhere('item_reference', 'like', "%{$search}%");
                  });
            });
        }

        $perPage   = intval($request->input('per_page', 20));
        $paginated = $query->with([
            'user:id,name,avatar',
            'video:id,caption,thumbnail_url,item_reference',
            'replies' => function ($rq) use ($seller) {
                $rq->where('user_id', $seller->id)->with('user:id,name,avatar');
            }
        ])->orderBy('created_at', 'desc')->paginate($perPage);

        $formattedComments = collect($paginated->items())->map(function ($c) use ($seller, $reportedCommentIds) {
            $sellerReply = $c->replies->first();
            $isReported  = in_array($c->id, $reportedCommentIds);

            return [
                'id'                   => $c->id,
                'video_id'             => $c->video_id,
                'video_title'          => optional($c->video)->caption ?: ('SHNOUP #' . $c->video_id),
                'video_thumbnail'      => optional($c->video)->thumbnail_url ?: '',
                'video_item_reference' => optional($c->video)->item_reference ?: '',
                'user_id'              => $c->user_id,
                'user_name'            => optional($c->user)->name ?? 'Customer',
                'user_avatar'          => optional($c->user)->avatar ?? null,
                'avatar_url'           => optional($c->user)->avatar ?? null,
                'seller_avatar'        => optional($c->user)->avatar ?? null,
                'comment'              => $c->comment,
                'created_at'           => $c->created_at ? $c->created_at->toIso8601String() : '',
                'time_ago'             => $c->created_at ? $c->created_at->diffForHumans() : '',
                'is_reported'          => $isReported,
                'is_replied'           => !empty($sellerReply),
                'reply'                => $sellerReply ? [
                    'id'          => $sellerReply->id,
                    'comment'     => $sellerReply->comment,
                    'user_id'     => $sellerReply->user_id,
                    'user_name'   => optional($sellerReply->user)->name ?? ($seller->name ?: 'Seller'),
                    'user_avatar' => optional($sellerReply->user)->avatar ?? null,
                    'avatar_url'  => optional($sellerReply->user)->avatar ?? null,
                    'seller_avatar' => optional($sellerReply->user)->avatar ?? null,
                    'created_at'  => $sellerReply->created_at ? $sellerReply->created_at->toIso8601String() : '',
                    'time_ago'    => $sellerReply->created_at ? $sellerReply->created_at->diffForHumans() : '',
                    'badge_label' => 'Your Official Response',
                ] : null,
            ];
        })->toArray();

        return [
            'comments' => $formattedComments,
            'counts'   => [
                'all'       => $allCommentsCount,
                'unreplied' => $unrepliedCount,
                'replied'   => $repliedCount,
                'reported'  => $reportedCount,
            ],
            'pagination' => [
                'total'        => $paginated->total(),
                'per_page'     => $paginated->perPage(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
            ],
        ];
    }

    /**
     * API: Get list of seller comments.
     * GET /wp-json/brags/v1/vendor/comments
     */
    public function getComments(Request $request)
    {
        $seller = $request->user();
        $data   = $this->getSellerCommentsData($seller, $request);

        return response()->json([
            'status' => 'success',
            'data'   => $data['comments'],
            'counts' => $data['counts'],
            'pagination' => $data['pagination'],
        ]);
    }

    /**
     * Web Dashboard: View Seller Comments & Replies Page.
     * GET /seller/comments
     */
    public function index(Request $request)
    {
        $seller = auth()->user();
        $data   = $this->getSellerCommentsData($seller, $request);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'data'   => $data['comments'],
                'counts' => $data['counts'],
                'pagination' => $data['pagination'],
            ]);
        }

        return view('seller.comments.index', [
            'comments'   => $data['comments'],
            'counts'     => $data['counts'],
            'pagination' => $data['pagination'],
            'currentFilter' => strtolower($request->input('filter', 'all')),
        ]);
    }

    /**
     * API & Web: Seller replies directly to a comment.
     * POST /wp-json/brags/v1/vendor/comments/{id}/reply
     * POST /seller/comments/{id}/reply
     */
    public function reply(Request $request, $id)
    {
        $seller = $request->user();

        $commentText = trim($request->input('comment', ''));
        if (empty($commentText)) {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Comment text is required to reply.',
                ], 422);
            }
            return back()->with('error', 'Comment text is required to reply.');
        }

        $parentComment = VideoComment::find($id);
        if (!$parentComment) {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json(['status' => 'error', 'message' => 'Comment not found.'], 404);
            }
            return back()->with('error', 'Comment not found.');
        }

        $video = Video::find($parentComment->video_id);
        if (!$video) {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json(['status' => 'error', 'message' => 'Video not found.'], 404);
            }
            return back()->with('error', 'Video not found.');
        }

        if ($video->seller_id != $seller->id && $seller->role !== 'administrator') {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized. You can only reply to comments on your own videos.'], 403);
            }
            return back()->with('error', 'Unauthorized. You can only reply to comments on your own videos.');
        }

        // Create or update reply
        $reply = VideoComment::create([
            'video_id'    => $video->id,
            'parent_id'   => $parentComment->id,
            'user_id'     => $seller->id,
            'comment'     => $commentText,
            'is_approved' => true,
        ]);

        $video->increment('comments_count');

        // Send notification to buyer
        try {
            $sellerName = $seller->business_name ?: ($seller->dokan_store_name ?: ($seller->name ?: 'Seller'));
            NotificationService::send(
                $parentComment->user_id,
                'Seller Replied to Your Comment',
                "{$sellerName} replied: " . Str::limit($commentText, 50),
                [
                    'type'                 => 'comment_reply',
                    'video_id'             => (string) $video->id,
                    'comment_id'           => (string) $reply->id,
                    'video_image'          => (string) $video->thumbnail_url,
                    'video_caption'        => (string) $video->caption,
                    'video_item_reference' => (string) $video->item_reference,
                ]
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send comment reply notification: " . $e->getMessage());
        }

        $replyData = [
            'id'              => $reply->id,
            'parent_id'       => $parentComment->id,
            'comment'         => $reply->comment,
            'user_id'         => $seller->id,
            'user_name'       => $seller->name,
            'user_avatar'     => $seller->avatar ?? null,
            'is_seller_reply' => true,
            'created_at'      => $reply->created_at->toIso8601String(),
            'time_ago'        => $reply->created_at->diffForHumans(),
            'badge_label'     => 'Your Official Response',
        ];

        if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Reply posted successfully.',
                'data'    => $replyData,
            ], 201);
        }

        return back()->with('success', 'Reply posted successfully.');
    }

    /**
     * API & Web: Seller reports an inappropriate comment to Admin.
     * POST /wp-json/brags/v1/vendor/comments/{id}/report
     * POST /seller/comments/{id}/report
     */
    public function report(Request $request, $id)
    {
        $seller  = $request->user();
        $comment = VideoComment::find($id);

        if (!$comment) {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json(['status' => 'error', 'message' => 'Comment not found.'], 404);
            }
            return back()->with('error', 'Comment not found.');
        }

        $video = Video::find($comment->video_id);
        if (!$video || ($video->seller_id != $seller->id && $seller->role !== 'administrator')) {
            if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized to report this comment.'], 403);
            }
            return back()->with('error', 'Unauthorized to report this comment.');
        }

        $reason  = trim($request->input('reason', 'Inappropriate content'));
        $details = trim($request->input('details', 'Reported by seller from dashboard'));

        // Prevent duplicate reports by same seller
        $existing = CommentReport::where('comment_id', $comment->id)
            ->where('user_id', $seller->id)
            ->first();

        if (!$existing) {
            CommentReport::create([
                'comment_id' => $comment->id,
                'user_id'    => $seller->id,
                'reason'     => $reason,
                'details'    => $details,
                'status'     => 'pending',
            ]);

            // Notify Admin users
            $admins = User::whereIn('role', ['administrator', 'admin'])->get();
            foreach ($admins as $admin) {
                try {
                    NotificationService::send(
                        $admin->id,
                        'Comment Reported by Seller',
                        "Seller {$seller->name} reported a comment for: {$reason}.",
                        [
                            'type'       => 'comment_report',
                            'comment_id' => (string) $comment->id,
                            'video_id'   => (string) $comment->video_id,
                        ]
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to notify admin of reported comment: " . $e->getMessage());
                }
            }
        }

        if ($request->wantsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Comment reported to administrator successfully.',
            ], 200);
        }

        return back()->with('success', 'Comment reported to administrator successfully.');
    }
}
