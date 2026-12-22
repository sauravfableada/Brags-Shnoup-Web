<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\NotificationService;


class WishlistBasketController extends Controller
{
    private function processBasketExpiration(User $user)
    {
        $basket = $user->shnoup_basket ?: [];
        $wishlist = $user->shnoup_wishlist ?: [];

        $now = time();
        $updatedBasket = [];
        $movedAny = false;

        foreach ($basket as $item) {
            if (!is_array($item) || !isset($item['video_id']) || !isset($item['added_at'])) {
                continue;
            }

            // Expiry limit: 60 minutes = 3600 seconds
            if (($now - intval($item['added_at'])) >= 3600) {
                $videoId = intval($item['video_id']);
                if (!in_array($videoId, $wishlist)) {
                    $wishlist[] = $videoId;
                }
                $movedAny = true;
            } else {
                $updatedBasket[] = $item;
            }
        }

        if ($movedAny) {
            $user->update([
                'shnoup_basket' => $updatedBasket,
                'shnoup_wishlist' => $wishlist,
            ]);

            // Dispatch notification
            NotificationService::send(
                $user->id,
                'Basket Item Expired',
                'One or more items in your basket have expired and were automatically moved to your wishlist.'
            );
        }
    }

    private function buildVideoData(Video $video, $userId = 0)
    {
        $videoController = new \App\Http\Controllers\VideoController();
        $videoData = $videoController->buildVideoDataPublic($video, $userId);
        // Add legacy 'brand' field for compatibility
        $videoData['brand'] = $videoData['brand_name'] ?? '';
        return $videoData;
    }

    // GET /customer/wishlist (JWT Auth)
    public function getWishlist(Request $request)
    {
        $user = $request->user();
        $this->processBasketExpiration($user);

        $wishlist = $user->shnoup_wishlist ?: [];
        $wishlist = array_reverse($wishlist);
        $search = $request->input('search', '');

        $videos = [];
        foreach ($wishlist as $videoId) {
            $video = Video::where('id', $videoId)->where('status', 'publish')->first();
            if ($video) {
                $videoData = $this->buildVideoData($video, $user->id);
                if (!empty($search)) {
                    $searchLower = strtolower($search);
                    $titleMatch = strpos(strtolower($videoData['title']), $searchLower) !== false;
                    $brandMatch = strpos(strtolower($videoData['brand']), $searchLower) !== false;
                    $captionMatch = strpos(strtolower($videoData['caption']), $searchLower) !== false;
                    if (!$titleMatch && !$brandMatch && !$captionMatch) {
                        continue;
                    }
                }
                $videos[] = $videoData;
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Wishlist retrieved successfully.',
            'data'    => $videos,
        ], 200);
    }

    // DELETE /customer/wishlist (JWT Auth)
    public function removeWishlist(Request $request)
    {
        $user = $request->user();
        $videoId = intval($request->input('video_id') ?: $request->query('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id is required to remove from wishlist.',
            ], 400);
        }

        $wishlist = $user->shnoup_wishlist ?: [];
        $wishlist = array_diff($wishlist, [$videoId]);
        
        $user->update(['shnoup_wishlist' => array_values($wishlist)]);

        // ── Analytics: remove from wishlists table and decrement saves counter ──
        $deleted = Wishlist::where('user_id', $user->id)
            ->where('video_id', $videoId)
            ->delete();

        if ($deleted) {
            $video = Video::find($videoId);
            if ($video && $video->saves > 0) {
                $video->decrement('saves');
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Video removed from Wishlist.',
        ], 200);
    }

    // POST /customer/wishlist (JWT Auth)
    // Adds a video to the JSON wishlist (shnoup_wishlist) AND records the event
    // in the analytics wishlists table + increments videos.saves counter.
    public function addToWishlist(Request $request)
    {
        $user    = $request->user();
        $videoId = intval($request->input('video_id') ?: $request->query('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id is required.',
            ], 400);
        }

        $video = Video::where('id', $videoId)->where('status', 'publish')->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        // ── Primary storage: update JSON wishlist (unchanged behaviour) ──
        $wishlist = $user->shnoup_wishlist ?: [];
        if (!in_array($videoId, $wishlist)) {
            $wishlist[] = $videoId;
            $user->update(['shnoup_wishlist' => $wishlist]);
        }

        // ── Analytics: write to wishlists table (ignore duplicate) ──
        $alreadySaved = Wishlist::where('user_id', $user->id)
            ->where('video_id', $videoId)
            ->exists();

        if (!$alreadySaved) {
            Wishlist::create([
                'user_id'  => $user->id,
                'video_id' => $videoId,
            ]);
            $video->increment('saves');

            if ($video->seller_id > 0) {
                $videoTitle = $video->caption ?: 'SHNOUP #' . $video->id;
                NotificationService::send(
                    $video->seller_id,
                    'Item Added to Wishlist',
                    "A customer added your item '{$videoTitle}' to their wishlist.",
                    [
                        'type'          => 'wishlist_add',
                        'video_id'      => (string) $video->id,
                        'video_caption' => (string) $video->caption,
                        'customer_id'   => (string) $user->id,
                        'customer_name' => (string) $user->name,
                    ]
                );
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Video added to Wishlist.',
        ], 200);
    }

    // GET /customer/basket (JWT Auth)
    public function getBasket(Request $request)
    {
        $user = $request->user();
        $this->processBasketExpiration($user);

        $basket = $user->shnoup_basket ?: [];
        $basket = array_reverse($basket);
        $search = $request->input('search', '');

        $videos = [];
        $now = time();
        
        $subtotal = 0.00;
        $discountAmount = 0.00;
        $appliedCoupons = [];

        $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');

        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);

        // Overall coupon from request or user profile
        $globalCouponCode = $request->input('coupon_code') ?: $user->applied_coupon;
        $globalCoupons = array_filter(array_map('trim', explode(',', $globalCouponCode ?: '')));

        // Step 1: Collect items and calculate subtotal
        foreach ($basket as $item) {
            if (!is_array($item) || !isset($item['video_id'])) {
                continue;
            }
            $videoId = intval($item['video_id']);
            $addedAt = intval($item['added_at']);

            $video = Video::where('id', $videoId)->where('status', 'publish')->first();
            if ($video) {
                $videoData = $this->buildVideoData($video, $user->id);
                if (!empty($search)) {
                    $searchLower = strtolower($search);
                    $titleMatch = strpos(strtolower($videoData['title']), $searchLower) !== false;
                    $brandMatch = strpos(strtolower($videoData['brand']), $searchLower) !== false;
                    $captionMatch = strpos(strtolower($videoData['caption']), $searchLower) !== false;
                    if (!$titleMatch && !$brandMatch && !$captionMatch) {
                        continue;
                    }
                }

                $priceVal = floatval($video->price ?: 0.00);
                $subtotal += $priceVal;

                $videoData['basket_added_at'] = $addedAt;
                $videoData['time_remaining_seconds'] = max(0, 3600 - ($now - $addedAt));
                // Store raw price for calculations
                $videoData['_raw_price'] = $priceVal;

                $videos[] = $videoData;
            }
        }

        // Step 2: Calculate item-wise coupon discounts on raw item prices, keeping requested keys
        foreach ($videos as &$videoData) {
            $priceVal = $videoData['_raw_price'];

            // Match applied global coupon code with item's shnoupon_code
            $itemCouponCode = '';
            if (!empty($globalCoupons)) {
                foreach ($globalCoupons as $gCode) {
                    if (empty($videoData['shnoupon_code']) || $videoData['shnoupon_code'] === $gCode) {
                        $itemCouponCode = $gCode;
                        break;
                    }
                }
            }

            $itemCouponApplied = false;
            $itemDiscountAmount = 0.00;
            $itemDiscountValue = 0.00;
            $itemDiscountType = null;

            if (!empty($itemCouponCode)) {
                $coupon = \App\Models\Coupon::where('code', $itemCouponCode)->first();
                if ($coupon && $coupon->isActive()) {
                    $itemCouponApplied = true;
                    $itemDiscountValue = floatval($coupon->discount_value);
                    $itemDiscountType = $coupon->discount_type;

                    if ($coupon->discount_type === 'percentage') {
                        $itemDiscountAmount = ($priceVal * $coupon->discount_value) / 100;
                    } else {
                        $itemDiscountAmount = floatval($coupon->discount_value);
                    }
                    if ($itemDiscountAmount > $priceVal) {
                        $itemDiscountAmount = $priceVal;
                    }
                    $appliedCoupons[] = $coupon->code;
                }
            }

            $discountAmount += $itemDiscountAmount;

            $videoData['coupon_code'] = $itemCouponApplied ? $itemCouponCode : null;
            $videoData['is_coupon_applied'] = $itemCouponApplied;
            $videoData['discount_amount'] = number_format($itemDiscountAmount, 2, '.', '');
            $videoData['discount_value'] = $itemDiscountValue;
            $videoData['discount_type'] = $itemDiscountType;
            $videoData['item_total'] = number_format($priceVal - $itemDiscountAmount, 2, '.', '');

            // Remove temporary internal variables
            unset($videoData['_raw_price']);
        }

        // Step 3: Calculate subtotal after discount
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);

        // Step 4: Calculate overall VAT on subtotal after discount
        $vatAmount = 0.00;
        if ($subtotalAfterDiscount > 0) {
            if ($vatType === 'fixed') {
                $vatAmount = $vatRate;
            } else {
                $vatAmount = $subtotalAfterDiscount * ($vatRate / 100);
            }
        }

        $grandTotal = $subtotalAfterDiscount + $vatAmount;
        $uniqueAppliedCoupons = array_values(array_unique($appliedCoupons));

        // Persist verified applied coupons globally on the user model if valid
        $verifiedCoupons = array_intersect($globalCoupons, $uniqueAppliedCoupons);
        $newAppliedCouponVal = !empty($verifiedCoupons) ? implode(',', $verifiedCoupons) : null;
        if ($user->applied_coupon !== $newAppliedCouponVal) {
            $user->update(['applied_coupon' => $newAppliedCouponVal]);
        }

        $isAnyCouponApplied = count($uniqueAppliedCoupons) > 0;
        $primaryAppliedCoupon = $isAnyCouponApplied ? $uniqueAppliedCoupons[0] : null;

        return response()->json([
            'status'     => 'success',
            'message'    => 'Basket retrieved successfully.',
            'data'       => $videos,
            'subtotal'   => number_format($subtotalAfterDiscount, 2, '.', ''),
            'sub_total'  => number_format($subtotalAfterDiscount, 2, '.', ''),
            'vat_amount' => number_format($vatAmount, 2, '.', ''),
            'total'      => number_format($grandTotal, 2, '.', ''),
            'cart_id'    => 'cart_' . $user->id,
            'is_coupon_applied' => $isAnyCouponApplied,
            'discount_amount' => number_format($discountAmount, 2, '.', ''),
            'applied_coupon' => $primaryAppliedCoupon,
            'applied_coupons' => $uniqueAppliedCoupons
        ], 200);
    }

    // DELETE /customer/basket (JWT Auth)
    public function removeBasket(Request $request)
    {
        $user = $request->user();
        $videoId = intval($request->input('video_id') ?: $request->query('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id is required to remove from basket.',
            ], 400);
        }

        $basket = $user->shnoup_basket ?: [];
        $updatedBasket = [];
        foreach ($basket as $item) {
            if (isset($item['video_id']) && intval($item['video_id']) !== $videoId) {
                $updatedBasket[] = $item;
            }
        }

        $user->update(['shnoup_basket' => $updatedBasket]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Video removed from Basket.',
        ], 200);
    }

    // POST /customer/basket/checkout (JWT Auth)
    public function basketCheckout(Request $request)
    {
        $user = $request->user();
        $this->processBasketExpiration($user);

        $basket = $user->shnoup_basket ?: [];

        if (empty($basket)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'empty_basket',
                'message' => 'Your basket is empty.',
            ], 400);
        }

        $allProductIds = [];
        $couponCodes = [];
        $externalWebDestinations = [];

        foreach ($basket as $item) {
            if (!is_array($item) || !isset($item['video_id'])) {
                continue;
            }
            $videoId = intval($item['video_id']);
            $video = Video::find($videoId);
            if ($video) {
                if ($video->isWebCard() || !empty($video->destination_link)) {
                    $externalWebDestinations[] = [
                        'video_id'         => $video->id,
                        'name'             => $video->website_name ?: ($video->caption ?: 'External Store'),
                        'destination_link' => $video->destination_link,
                        'is_web_card'      => $video->isWebCard(),
                    ];
                }
                if (is_array($video->product_ids)) {
                    $allProductIds = array_merge($allProductIds, $video->product_ids);
                }
                if (!empty($video->shnoupon_code)) {
                    $couponCodes[] = $video->shnoupon_code;
                }
            }
        }

        $allProductIds = array_map('intval', array_unique($allProductIds));
        $couponCodes = array_unique(array_filter($couponCodes));

        // If basket contains only external Web Cards / external destinations
        if (empty($allProductIds) && !empty($externalWebDestinations)) {
            $primaryUrl = $externalWebDestinations[0]['destination_link'];
            return response()->json([
                'status'  => 'success',
                'message' => 'Checkout URL generated successfully.',
                'data'    => [
                    'checkout_url'               => $primaryUrl,
                    'is_external_redirect'       => true,
                    'external_destinations'      => $externalWebDestinations,
                    'product_ids'                => []
                ]
            ], 200);
        }

        if (empty($allProductIds)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'no_matching_products',
                'message' => 'No products in your basket are matched to the SHNOUPs marketplace.',
            ], 400);
        }

        $checkoutUrl = url('/checkout/?add-to-cart=' . implode(',', $allProductIds));
        if (!empty($couponCodes)) {
            $checkoutUrl .= '&coupon_code=' . implode(',', $couponCodes);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Checkout URL generated successfully.',
            'data'    => [
                'checkout_url'          => $checkoutUrl,
                'product_ids'           => $allProductIds,
                'external_destinations' => $externalWebDestinations,
            ]
        ], 200);
    }

    // POST /customer/purchased-items (JWT Auth)
    public function addPurchasedItem(Request $request)
    {
        $user = $request->user();
        $videoId = intval($request->input('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id is required.',
            ], 400);
        }

        $video = Video::where('id', $videoId)->first();
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        // Add to purchased_items table if not exists
        \App\Models\PurchasedItem::firstOrCreate([
            'user_id'  => $user->id,
            'video_id' => $videoId,
        ]);

        // Optional: Remove from basket if it was in the basket
        $basket = $user->shnoup_basket ?: [];
        $updatedBasket = [];
        foreach ($basket as $item) {
            if (isset($item['video_id']) && intval($item['video_id']) !== $videoId) {
                $updatedBasket[] = $item;
            }
        }
        $user->update(['shnoup_basket' => $updatedBasket]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Item successfully moved to My SHNOUPs.',
        ], 200);
    }

    // GET /customer/purchased-items (JWT Auth)
    public function getPurchasedItems(Request $request)
    {
        $user = $request->user();
        $purchasedItems = \App\Models\PurchasedItem::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $videos = [];
        foreach ($purchasedItems as $item) {
            $video = Video::where('id', $item->video_id)->first();
            if ($video) {
                $videoData = $this->buildVideoData($video, $user->id);
                $videoData['purchased_at'] = $item->created_at->timestamp;
                $videos[] = $videoData;
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Purchased items retrieved successfully.',
            'data'    => $videos,
        ], 200);
    }

    // DELETE /customer/purchased-items (JWT Auth)
    public function removePurchasedItem(Request $request)
    {
        $user    = $request->user();
        $videoId = intval($request->input('video_id') ?: $request->query('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id is required to remove from purchased items.',
            ], 400);
        }

        $deleted = \App\Models\PurchasedItem::where('user_id', $user->id)
            ->where('video_id', $videoId)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'not_found',
                'message' => 'Purchased item not found.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Item removed from My SHNOUPs.',
        ], 200);
    }
}
