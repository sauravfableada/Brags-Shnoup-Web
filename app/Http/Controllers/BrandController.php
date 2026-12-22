<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\User;
use App\Models\Message;
use App\Models\Video;
use App\Models\SupportTicket;
use App\Models\ContentReport;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    // GET /customer/brands/{id}
    public function getBrandProfile(Request $request, $id)
    {
        $brand = null;
        if (is_numeric($id)) {
            $brand = Brand::find(intval($id));
        } else {
            $seller = \App\Models\User::where('username', $id)->first();
            if ($seller) {
                $brand = Brand::where('seller_id', $seller->id)->first();
            }
        }

        if (!$brand) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'brand_not_found',
                'message' => 'Brand not found.',
            ], 404);
        }

        $brandId = $brand->id;

        $user = $request->user();
        $isFollowed = false;
        if ($user && is_array($user->followed_brands)) {
            $isFollowed = in_array($brandId, $user->followed_brands);
        }

        // Count followers
        $followerCount = User::whereJsonContains('followed_brands', $brandId)->count();

        // Retrieve active coupons from videos
        $shnouponOffers = Video::where('brand_id', $brandId)
            ->where('status', 'publish')
            ->whereNotNull('shnoupon_code')
            ->where('shnoupon_code', '!=', '')
            ->pluck('shnoupon_code')
            ->unique()
            ->values()
            ->toArray();

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand profile retrieved.',
            'data'    => [
                'brand_id'       => $brandId,
                'store_name'     => $brand->name,
                'avatar_url'     => $brand->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($brand->name))),
                'follower_count' => $followerCount,
                'is_followed'    => $isFollowed,
                'bio'            => $brand->description ?: '',
                'website'        => $brand->website_link ?: '',
                'verified'       => ($brand->status === 'publish'),
                'categories'     => [], // categories list stub
                'categories_raw' => '',
                'shnoupon_offers' => $shnouponOffers,
                'seller_id'      => $brand->seller_id ?: 0,
                'username'       => $brand->seller ? $brand->seller->username : '',
            ],
        ], 200);
    }

    // GET /customer/brands/{id}/videos
    public function getBrandVideos(Request $request, $id)
    {
        $brandId = 0;
        if (is_numeric($id)) {
            $brandId = intval($id);
        } else {
            $seller = \App\Models\User::where('username', $id)->first();
            if ($seller) {
                $brand = Brand::where('seller_id', $seller->id)->first();
                $brandId = $brand ? $brand->id : 0;
            }
        }

        $videos = Video::where('brand_id', $brandId)
            ->where('status', 'publish')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [];
        foreach ($videos as $video) {
            $data[] = [
                'id'            => $video->id,
                'video_url'     => $video->video_url ?: '',
                'thumbnail_url' => $video->thumbnail_url ?: '',
                'caption'       => $video->caption ?: '',
                'views'         => $video->views,
                'likes'         => $video->likes,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand videos retrieved.',
            'data'    => $data,
        ], 200);
    }

    // GET /customer/brands/{id}/seller
     public function getBrandSeller(Request $request, $id)
    {
        $user = $request->user();
        $seller = null;
        $brand = null;

        if (is_numeric($id)) {
            $targetId = intval($id);
            // Since the route is /brands/{id}/seller, $id is primarily a Brand ID.
            $brand = Brand::find($targetId);
            if ($brand) {
                $seller = User::find($brand->seller_id);
            } else {
                // Fallback: maybe they passed a Seller ID instead?
                $seller = User::find($targetId);
                if ($seller) {
                    $brand = Brand::where('seller_id', $seller->id)->first();
                }
            }
        } else {
            $seller = User::where('username', $id)->first();
            if ($seller) {
                $brand = Brand::where('seller_id', $seller->id)->first();
            }
        }

        $approvedBrandsData = [];
        if ($seller) {
            $approvedBrandsData = Brand::where('seller_id', $seller->id)
                ->whereIn('status', ['publish', 'active'])
                ->get()
                ->map(function($b) {
                    return [
                        'id' => $b->id,
                        'name' => $b->name,
                        'avatar_url' => $b->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($b->name))),
                        'bio' => $b->description ?: '',
                        'website' => $b->website_link ?: '',
                    ];
                })
                ->toArray();
        }

        if (!$seller && !$brand) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'seller_not_found',
                'message' => 'Seller or Brand not found.',
            ], 404);
        }

        $brandId = $brand ? $brand->id : 0;
        $sellerId = $seller ? $seller->id : 0;

        // Store name: seller business name -> seller name -> brand name
        $storeName = '';
        if ($seller) {
            $storeName = $seller->business_name ?: ($seller->dokan_store_name ?: $seller->name);
        }
        if (empty($storeName) && $brand) {
            $storeName = $brand->name;
        }

        // Avatar/Logo: brand image → seller avatar → gravatar fallback
        $avatarUrl = '';
        if ($brand && $brand->image_url) {
            $avatarUrl = $brand->image_url;
        } elseif ($seller && $seller->avatar_url) {
            $avatarUrl = $seller->avatar_url;
        }
        if (empty($avatarUrl)) {
            $emailOrName = $seller ? $seller->email : ($brand ? $brand->name : 'seller');
            $avatarUrl = 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($emailOrName)));
        }

        // Bio: brand description -> seller profile store_bio / store_description
        $bio = '';
        if ($brand && !empty($brand->description)) {
            $bio = $brand->description;
        } elseif ($seller) {
            $bio = $seller->dokan_profile_settings['store_seo']['store_meta_description'] 
                ?? $seller->dokan_profile_settings['store_description'] 
                ?? '';
        }

        // Website / Destination Link
        $website = '';
        if ($brand && !empty($brand->website_link)) {
            $website = $brand->website_link;
        } elseif ($seller && !empty($seller->dokan_profile_settings['store_seo']['store_meta_keywords'])) {
            // fallback if any
            $website = '';
        }

        // If brand has no website, check seller's latest video destination_link as fallback
        if (empty($website) && $sellerId > 0) {
            $latestVideoLink = Video::where('seller_id', $sellerId)
                ->where('status', 'publish')
                ->whereNotNull('destination_link')
                ->where('destination_link', '!=', '')
                ->orderBy('created_at', 'desc')
                ->value('destination_link');
            if ($latestVideoLink) {
                $website = $latestVideoLink;
            }
        }

        // Categories from seller's associated videos
        $categories = [];
        $categoriesRaw = '';
        $sellerVideos = Video::where('seller_id', $sellerId)->where('status', 'publish')->get();
        $categoryIds = $sellerVideos->pluck('category_id')->unique()->filter()->values()->toArray();
        if (!empty($categoryIds)) {
            $categoryModels = \App\Models\Category::whereIn('id', $categoryIds)->get();
            $categories = $categoryModels->pluck('name')->values()->toArray();
            $categoriesRaw = implode(', ', $categories);
        }

        // Follower count: Count users who follow the brand or any brand belonging to this seller
        $followerCount = 0;
        $brandIdsToCount = [];
        if ($brandId > 0) {
            $brandIdsToCount[] = $brandId;
        }
        if ($seller) {
            $sellerBrandIds = Brand::where('seller_id', $seller->id)->pluck('id')->toArray();
            $brandIdsToCount = array_unique(array_merge($brandIdsToCount, $sellerBrandIds));
        }

        if (!empty($brandIdsToCount)) {
            $followerCount = User::where(function ($query) use ($brandIdsToCount) {
                foreach ($brandIdsToCount as $bId) {
                    $query->orWhereJsonContains('followed_brands', $bId);
                }
            })->count();
        }

        // Saved count: Count how many users have saved this seller
        $savedCount = 0;
        if ($sellerId > 0) {
            $savedCount = User::whereJsonContains('saved_sellers', $sellerId)->count();
        }

        // is_saved (has the current user saved this seller)
        $isSaved = false;
        if ($user) {
            $savedSellers = $user->saved_sellers ?: [];
            $isSaved = in_array($sellerId, $savedSellers);
        }

        // Approval status
        $isApproved = $brand ? ($brand->status === 'publish') : false;
        $approvalStatus = $brand ? (($brand->status === 'publish') ? 'approved' : $brand->status) : 'pending';

        if ($brand) {
            $pivotSeller = $brand->associatedSellers()->where('seller_id', $sellerId)->first();
            if ($pivotSeller && $pivotSeller->pivot->status) {
                $approvalStatus = $pivotSeller->pivot->status;
                $isApproved = ($approvalStatus === 'approved');
            }
        }

        // Videos (all published/approved videos for this seller)
        $videos = [];
        $latestVideos = Video::where('seller_id', $sellerId)
            ->where('status', 'publish')
            ->orderBy('created_at', 'desc')
            ->get();

        $videoController = new \App\Http\Controllers\VideoController();
        foreach ($latestVideos as $video) {
            $videos[] = $videoController->buildVideoDataPublic($video, $user ? $user->id : 0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller details retrieved successfully.',
            'data'    => [
                'brand_id'         => $brandId,
                'brand_name'       => $brand ? $brand->name : $storeName,
                'seller_id'        => $sellerId,
                'store_name'       => $storeName,
                'email'            => $seller ? $seller->email : '',
                'avatar_url'       => $avatarUrl,
                'bio'              => $bio,
                'website'          => $website,
                'destination_link' => $website,
                'categories'       => $categories,
                'categories_raw'   => $categoriesRaw,
                'is_approved'      => $isApproved,
                'approval_status'  => $approvalStatus,
                'is_saved'         => $isSaved,
                'saved_count'      => $savedCount,
                'is_saved_count'   => $savedCount,
                'follower_count'   => $savedCount,
                'approved_brands'  => $approvedBrandsData,
                'videos'           => $videos,
            ]
        ], 200);
    }

    // POST /customer/brands/{id}/follow
    public function followBrand(Request $request, $id)
    {
        $user = $request->user();
        $brandId = intval($id);

        $brand = Brand::find($brandId);
        if (!$brand) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Brand not found.',
            ], 404);
        }

        $following = $user->followed_brands ?: [];
        if (!in_array($brandId, $following)) {
            $following[] = $brandId;
            $user->followed_brands = array_values($following);
            $user->save();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand followed successfully.',
        ], 200);
    }

    // DELETE /customer/brands/{id}/follow
    public function unfollowBrand(Request $request, $id)
    {
        $user = $request->user();
        $brandId = intval($id);

        $following = $user->followed_brands ?: [];
        $following = array_diff($following, [$brandId]);
        $user->followed_brands = array_values($following);
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand unfollowed successfully.',
        ], 200);
    }

    // POST /customer/brands/{id}/report
    public function reportBrand(Request $request, $id)
    {
        $user = $request->user();
        $brandId = intval($id);
        $brand = Brand::find($brandId);

        // Fallback: If not found, search by seller_id
        if (!$brand) {
            $brand = Brand::where('seller_id', $brandId)->first();
        }

        // Fallback: Check if the ID belongs to a user (Seller) directly
        $sellerUser = null;
        if (!$brand) {
            $sellerUser = User::find($brandId);
        }

        if (!$brand && !$sellerUser) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Seller or Brand not found.',
            ], 404);
        }

        $reason = $request->input('reason', '');
        $details = $request->input('details', '');

        if (empty($reason) || empty($details)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'Reason and details are required to report a brand.',
            ], 400);
        }

        ContentReport::create([
            'user_id' => $user->id,
            'reportable_id' => $brand ? $brand->id : $sellerUser->id,
            'reportable_type' => $brand ? Brand::class : User::class,
            'reason' => $reason,
            'details' => $details,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller has been reported successfully. Thank you.',
        ], 200);
    }

    // POST /customer/brands/follow
    public function followChat(Request $request)
    {
        $brandId = intval($request->input('brand_id'));
        if (empty($brandId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'brand_id is required.',
            ], 400);
        }
        return $this->followBrand($request, $brandId);
    }

    // POST /customer/brands/unfollow
    public function unfollowChat(Request $request)
    {
        $brandId = intval($request->input('brand_id'));
        if (empty($brandId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'brand_id is required.',
            ], 400);
        }
        return $this->unfollowBrand($request, $brandId);
    }

    // GET /customer/brands/followed
    public function getFollowedChat(Request $request)
    {
        $user = $request->user();
        $following = $user->followed_brands ?: [];

        $brands = Brand::whereIn('id', $following)->get();

        $data = [];
        foreach ($brands as $brand) {
            $data[] = [
                'brand_id'   => $brand->id,
                'name'       => $brand->name,
                'avatar_url' => $brand->image_url ?: '',
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Followed brands retrieved successfully.',
            'data'    => $data
        ], 200);
    }

    // POST /customer/sellers (JWT Auth - Save a seller)
    public function saveSeller(Request $request)
    {
        $user = $request->user();
        $sellerId = intval($request->input('seller_id'));

        if (empty($sellerId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'seller_id is required.',
            ], 400);
        }

        $seller = User::where('id', $sellerId)
            ->whereIn('role', ['seller', 'vendor'])
            ->first();

        if (!$seller) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Seller not found.',
            ], 404);
        }

        $saved = $user->saved_sellers ?: [];
        if (!in_array($sellerId, $saved)) {
            $saved[] = $sellerId;
            $user->saved_sellers = array_values($saved);
            $user->save();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller saved successfully.',
        ], 200);
    }

    // DELETE /customer/sellers (JWT Auth - Remove a saved seller)
    public function deleteSeller(Request $request)
    {
        $user = $request->user();
        $sellerId = intval($request->input('seller_id'));

        if (empty($sellerId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'seller_id is required.',
            ], 400);
        }

        $saved = $user->saved_sellers ?: [];
        $saved = array_diff($saved, [$sellerId]);
        $user->saved_sellers = array_values($saved);
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller removed from saved list.',
        ], 200);
    }

    // GET /customer/sellers (JWT Auth - Get saved sellers list)
    public function getSavedSellers(Request $request)
    {
        $user = $request->user();
        $savedIds = $user->saved_sellers ?: [];
        $search = $request->input('search', '');

        $sellersQuery = User::whereIn('id', $savedIds)
            ->whereIn('role', ['seller', 'vendor']);

        if (!empty($search)) {
            $sellersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dokan_store_name', 'like', "%{$search}%")
                    ->orWhere('dokan_custom_business_name', 'like', "%{$search}%");
            });
        }

        $sellers = $sellersQuery->get();
        $data = [];

        foreach ($sellers as $seller) {
            $brand = Brand::where('seller_id', $seller->id)->first();
            $brandId = $brand ? $brand->id : 0;
            $brandName = $brand ? $brand->name : '';

            $storeName = $seller->dokan_custom_business_name ?: ($seller->business_name ?: ($seller->dokan_store_name ?: $brandName));
            $avatarUrl = $seller->avatar_url ?: ($brand ? ($brand->image_url ?: '') : '');
            if (empty($avatarUrl)) {
                $avatarUrl = 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($seller->email)));
            }

            $followerCount = 0;
            if ($brandId > 0) {
                $followerCount = User::whereJsonContains('followed_brands', $brandId)->count();
            }

            $savedCount = User::whereJsonContains('saved_sellers', $seller->id)->count();

            $data[] = [
                'seller_id'   => $seller->id,
                'brand_id'    => $brandId,
                'brand_name'  => $storeName,
                'email'       => $seller->email,
                'avatar'      => $avatarUrl,
                'followers'   => $savedCount,
                'saved_count' => $savedCount,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Saved sellers retrieved successfully.',
            'data'    => $data
        ], 200);
    }


    // POST /customer/chat/send
    public function sendChatMessage(Request $request)
    {
        $user = $request->user();
        $sellerId = intval($request->input('seller_id'));
        $content = $request->input('message', '');

        if (empty($sellerId) || empty($content)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'seller_id and message content are required.',
            ], 400);
        }

        $receiver = User::find($sellerId);
        if (!$receiver) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_receiver',
                'message' => 'The specified recipient does not exist.',
            ], 404);
        }

        $msg = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $sellerId,
            'message' => $content,
            'is_read' => false,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Message sent successfully.',
            'data'    => [
                'message_id'  => $msg->id,
                'sender_id'   => $user->id,
                'receiver_id' => $sellerId,
                'message'     => $content,
                'sent_at'     => $msg->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    // GET /customer/chat/messages
    public function getChatMessages(Request $request)
    {
        $user = $request->user();
        $sellerId = intval($request->input('seller_id'));

        if (empty($sellerId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_seller_id',
                'message' => 'seller_id parameter is required.',
            ], 400);
        }

        $messages = Message::where(function ($q) use ($user, $sellerId) {
            $q->where('sender_id', $user->id)->where('receiver_id', $sellerId);
        })->orWhere(function ($q) use ($user, $sellerId) {
            $q->where('sender_id', $sellerId)->where('receiver_id', $user->id);
        })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark unread incoming messages as read
        Message::where('sender_id', $sellerId)->where('receiver_id', $user->id)->update(['is_read' => true]);

        $data = [];
        foreach ($messages as $msg) {
            $data[] = [
                'id'          => $msg->id,
                'sender_id'   => $msg->sender_id,
                'receiver_id' => $msg->receiver_id,
                'message'     => $msg->message,
                'sent_at'     => $msg->created_at->format('Y-m-d H:i:s'),
                'is_read'     => $msg->is_read,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Chat history retrieved.',
            'data'    => $data,
        ], 200);
    }

    // GET /customer/chat/conversations
    public function getConversations(Request $request)
    {
        $user = $request->user();

        // Fetch distinct conversation partners
        $partnerIds = Message::where('sender_id', $user->id)->pluck('receiver_id')
            ->merge(Message::where('receiver_id', $user->id)->pluck('sender_id'))
            ->unique()
            ->filter(fn($id) => $id !== $user->id);

        $conversations = [];
        foreach ($partnerIds as $partnerId) {
            $partner = User::find($partnerId);
            if ($partner) {
                $latest = Message::where(function ($q) use ($user, $partnerId) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $partnerId);
                })->orWhere(function ($q) use ($user, $partnerId) {
                    $q->where('sender_id', $partnerId)->where('receiver_id', $user->id);
                })
                    ->orderBy('created_at', 'desc')
                    ->first();

                $conversations[] = [
                    'seller_id'    => $partnerId,
                    'brand_name'   => $partner->dokan_store_name ?: $partner->name,
                    'avatar'       => 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($partner->email))),
                    'last_message' => $latest ? $latest->message : '',
                    'last_sent_at' => $latest ? $latest->created_at->format('Y-m-d H:i:s') : '',
                    'sent_by_me'   => $latest ? ($latest->sender_id === $user->id) : false,
                ];
            }
        }

        // Sort conversations by latest message sent time
        usort($conversations, function ($a, $b) {
            return strcmp($b['last_sent_at'], $a['last_sent_at']);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Conversations retrieved successfully.',
            'data'    => $conversations,
        ], 200);
    }

    // POST /customer/report (general brand report)
    public function report(Request $request)
    {
        $user = $request->user();
        $brandName = $request->input('brand_name', '');
        $reason = $request->input('reason', '');

        if (empty($brandName) || empty($reason)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'brand_name and reason are required.',
            ], 400);
        }

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'subject' => 'General Brand Report: ' . $brandName,
            'message' => 'Reason for report: ' . $reason,
            'status' => 'Open',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Report submitted successfully.',
            'data'    => [
                'ticket_id' => $ticket->id,
            ],
        ], 200);
    }

    // GET /vendor/brands
    public function getVendorBrands(Request $request)
    {
        $user = $request->user();

        // Retrieve existing associated requests
        $vendorRequests = [];
        $approvedBrandIds = [];
        $associations = $user->associatedBrands;
        foreach ($associations as $assoc) {
            $vendorRequests[$assoc->id] = $assoc->pivot->status;
            if ($assoc->pivot->status === 'approved') {
                $approvedBrandIds[] = $assoc->id;
            }
        }

        // Only system brands that belong to the seller or are approved for them
        $brands = Brand::where('status', 'publish')
            ->where(function($query) use ($user, $approvedBrandIds) {
                $query->where('seller_id', $user->id);
                if (!empty($approvedBrandIds)) {
                    $query->orWhereIn('id', $approvedBrandIds);
                }
            })
            ->get();

        // Ensure a Generic brand exists (use an admin ID to satisfy foreign key)
        $systemUser = \App\Models\User::where('role', 'administrator')->first();
        $systemUserId = $systemUser ? $systemUser->id : (isset($user) ? $user->id : 1);

        $genericBrand = Brand::firstOrCreate(
            ['slug' => 'generic'],
            ['name' => 'Generic', 'status' => 'publish', 'seller_id' => $systemUserId]
        );

        $brandsData = [];
        
        // Always include Generic brand at the top
        $brandsData[] = [
            'id'                 => $genericBrand->id,
            'name'               => $genericBrand->name,
            'slug'               => $genericBrand->slug,
            'image_url'          => $genericBrand->image_url ?: '',
            'association_status' => "approved",
        ];

        foreach ($brands as $brand) {
            if ($brand->id === $genericBrand->id) continue; // Skip if it was already fetched

            $brandsData[] = [
                'id'                 => $brand->id,
                'name'               => $brand->name,
                'slug'               => $brand->slug,
                'image_url'          => $brand->image_url ?: '',
                'association_status' => "approved",
            ];
        }

        // Proposed pending brands
        $proposedBrands = Brand::where('seller_id', $user->id)
            ->where('status', '!=', 'publish')
            ->get();

        $proposedBrandsData = [];
        foreach ($proposedBrands as $post) {
            $proposedBrandsData[] = [
                'id'          => $post->id,
                'name'        => $post->name,
                'status'      => $post->status, // pending, draft, trash
                'image_url'   => $post->image_url ?: '',
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Brands retrieved successfully.',
            'data'    => [
                'system_brands'   => $brandsData,
                'proposed_brands' => $proposedBrandsData,
            ],
        ], 200);
    }

    // POST /vendor/brands/request-existing
    public function requestExistingBrand(Request $request)
    {
        $user = $request->user();
        $brandId = intval($request->input('brand_id'));

        $brand = Brand::where('id', $brandId)->where('status', 'publish')->first();
        if (!$brand) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid brand ID.',
            ], 400);
        }

        // Check duplicates
        $exists = $user->associatedBrands()->where('brand_id', $brandId)->exists();
        if ($exists) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You have already requested or are associated with this brand.',
            ], 400);
        }

        $user->associatedBrands()->attach($brandId, ['status' => 'pending']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand association request submitted successfully.',
        ], 200);
    }

    // POST /vendor/brands/request-new
    public function requestNewBrand(Request $request)
    {
        $user = $request->user();
        $brandName = trim($request->input('brand_name', ''));
        $trademarkNumber = trim($request->input('trademark_number', ''));
        $websiteLink = trim($request->input('website_link', ''));
        $brandDesc = trim($request->input('brand_description', ''));

        if (empty($brandName) || empty($trademarkNumber)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Brand name and trademark number are required.',
            ], 400);
        }

        if (Brand::where('name', $brandName)->exists()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'A brand with this name already exists in the system. Please request association with the existing brand instead.',
            ], 400);
        }

        // Process logo upload if present
        $logoUrl = null;
        if ($request->hasFile('brand_logo')) {
            $logoUrl = public_asset('storage/' . $request->file('brand_logo')->store('brand_logos', 'public'));
        }

        $brand = Brand::create([
            'name' => $brandName,
            'slug' => Str::slug($brandName),
            'description' => $brandDesc,
            'image_url' => $logoUrl,
            'trademark_number' => $trademarkNumber,
            'website_link' => $websiteLink,
            'status' => 'pending',
            'seller_id' => $user->id,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'New brand proposed successfully. It will be available once an admin approves it.',
            'data'    => [
                'post_id' => $brand->id,
            ],
        ], 200);
    }

    // GET /customer/brands (Public browse brands)
    public function browseBrands(Request $request)
    {
        $user = $request->user();
        $isAuth = (bool)$user;

        $page = max(1, intval($request->input('page', 1)));
        $perPage = max(1, min(50, intval($request->input('per_page', 20))));
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'newest');
        $followedOnly = $request->has('followed')
            ? filter_var($request->input('followed'), FILTER_VALIDATE_BOOLEAN)
            : $isAuth;

        $followed = [];
        if ($isAuth && is_array($user->followed_brands)) {
            $followed = $user->followed_brands;
        }

        $query = Brand::query();

        if ($followedOnly) {
            if (!$isAuth || empty($followed)) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Brands retrieved.',
                    'data'    => [
                        'items'        => [],
                        'total'        => 0,
                        'pages'        => 0,
                        'current_page' => $page,
                    ],
                ], 200);
            }
            $query->whereIn('id', $followed);
        } else {
            // Only show published brands to public
            $query->where('status', 'publish');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $brands = $query->get();

        $brandsData = [];
        foreach ($brands as $brand) {
            $followerCount = User::whereJsonContains('followed_brands', $brand->id)->count();
            $videoCount = Video::where('brand_id', $brand->id)->where('status', 'publish')->count();

            $brandsData[] = [
                'brand_id'       => $brand->id,
                'store_name'     => $brand->name,
                'avatar_url'     => $brand->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($brand->name))),
                'follower_count' => $followerCount,
                'video_count'    => $videoCount,
                'bio'            => $brand->description ?: '',
                'is_followed'    => $isAuth ? in_array($brand->id, $followed) : false,
                'date_created'   => $brand->created_at->toDateTimeString(),
                'brand_post_id'  => $brand->id,
            ];
        }

        // Sorting
        if ($sort === 'followers') {
            usort($brandsData, function ($a, $b) {
                return $b['follower_count'] <=> $a['follower_count'];
            });
        } else {
            usort($brandsData, function ($a, $b) {
                return $b['brand_post_id'] <=> $a['brand_post_id'];
            });
        }

        $totalBrands = count($brandsData);
        $paginated = array_slice($brandsData, ($page - 1) * $perPage, $perPage);

        return response()->json([
            'status'  => 'success',
            'message' => 'Brands retrieved.',
            'data'    => [
                'items'        => $paginated,
                'total'        => $totalBrands,
                'pages'        => ceil($totalBrands / $perPage),
                'current_page' => $page,
            ],
        ], 200);
    }

    // GET /customer/sellers/list (JWT Auth - list sellers)
    public function browseSellers(Request $request)
    {
        $user = $request->user();
        $isAuth = (bool)$user;

        $page = max(1, intval($request->input('page', 1)));
        $perPage = max(1, min(50, intval($request->input('per_page', 20))));
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'newest');

        // Query users with seller role who are approved
        $query = User::where(function ($q) {
            $q->where('role', 'seller')
                ->orWhere('role', 'vendor');
        })->where('pw_user_status', 'approved');


        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dokan_store_name', 'like', "%{$search}%")
                    ->orWhere('dokan_custom_business_name', 'like', "%{$search}%");
            });
        }

        $sellers = $query->get();
        $sellersData = [];

        foreach ($sellers as $seller) {
            // Find any associated brand for this seller
            $brand = Brand::where('seller_id', $seller->id)->first();
            $brandId = $brand ? $brand->id : 0;
            $brandName = $brand ? $brand->name : '';

            $storeName = $seller->dokan_custom_business_name ?: ($seller->business_name ?: ($seller->dokan_store_name ?: $brandName));
            $avatarUrl = $seller->avatar_url ?: ($brand ? ($brand->image_url ?: '') : '');
            if (empty($avatarUrl)) {
                $avatarUrl = 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($seller->email)));
            }

            // Follower count: Count of users following any brand associated with this seller
            $followerCount = 0;
            if ($brandId > 0) {
                $followerCount = User::whereJsonContains('followed_brands', $brandId)->count();
            }

            // Check if current user is following this seller's brand
            $isFollowed = false;
            if ($isAuth && $brandId > 0 && is_array($user->followed_brands)) {
                $isFollowed = in_array($brandId, $user->followed_brands);
            }

            $savedCount = User::whereJsonContains('saved_sellers', $seller->id)->count();

            $sellersData[] = [
                'seller_id'      => $seller->id,
                'brand_id'       => $brandId,
                'store_name'     => $storeName,
                'email'          => $seller->email,
                'avatar'         => $avatarUrl,
                'followers'      => $followerCount,
                'saved_count'    => $savedCount,
                'is_followed'    => $isFollowed,
                'date_created'   => $seller->created_at ? $seller->created_at->toDateTimeString() : '',
                'bio'            => $brand ? ($brand->description ?: '') : '',
            ];
        }

        // Sorting
        if ($sort === 'followers') {
            usort($sellersData, function ($a, $b) {
                return $b['followers'] <=> $a['followers'];
            });
        } else {
            usort($sellersData, function ($a, $b) {
                return $b['seller_id'] <=> $a['seller_id'];
            });
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Sellers retrieved.',
            'data'    => $sellersData,
        ], 200);
    }
}
