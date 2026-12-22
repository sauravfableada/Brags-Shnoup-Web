<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Video;

class CampaignController extends Controller
{
    private function getBoostPlans()
    {
        return [
            'category_3' => [
                'name'        => 'Category Boost — 3 Days',
                'duration_days' => 3,
                'price'       => 50.00,
                'currency'    => 'GBP',
                'description' => 'Boost your video within your selected category for 3 days.',
            ],
            'all_30' => [
                'name'        => 'All Categories Boost — 30 Days',
                'duration_days' => 30,
                'price'       => 500.00,
                'currency'    => 'GBP',
                'description' => 'Boost your video across all categories for 30 days.',
            ],
        ];
    }

    private function buildCampaignData(Campaign $campaign)
    {
        $planDetails = null;
        if ($campaign->boost_plan_id) {
            $dbPlan = \App\Models\BoostPlan::find($campaign->boost_plan_id);
            if ($dbPlan) {
                $planDetails = [
                    'name'          => $dbPlan->name,
                    'duration_days' => $dbPlan->duration_days,
                    'price'         => floatval($dbPlan->price),
                    'currency'      => 'GBP',
                    'description'   => $dbPlan->description,
                ];
            }
        }

        if (!$planDetails) {
            $plans = $this->getBoostPlans();
            $planDetails = $plans[$campaign->boost_plan] ?? null;
        }

        $videoSummaries = [];
        $videoIds = $campaign->video_ids ?: [];
        foreach ($videoIds as $vid) {
            $video = Video::find(intval($vid));
            if ($video) {
                $videoSummaries[] = [
                    'video_id'      => $video->id,
                    'title'         => $video->caption ?: 'Brag #' . $video->id,
                    'thumbnail_url' => $video->thumbnail_url ?: '',
                    'views'         => $video->views,
                ];
            }
        }

        // Fetch categories name
        $categoryNames = [];
        if (is_array($campaign->category_ids)) {
            $categoryNames = \App\Models\Category::whereIn('id', $campaign->category_ids)->pluck('name')->toArray();
        }

        // Auto end campaigns whose end date is past
        $status = $campaign->status;
        if ($status === 'active' && $campaign->end_date && $campaign->end_date->isPast()) {
            $status = 'ended';
            $campaign->update(['status' => 'ended']);
        }

        // VAT breakdown
        $subtotal = floatval($campaign->budget) - floatval($campaign->vat_amount ?? 0);
        $vatAmount = floatval($campaign->vat_amount ?? 0);

        return [
            'campaign_id'       => $campaign->id,
            'seller_id'         => $campaign->seller_id,
            'campaign_name'     => $campaign->name ?: 'Ad Boost #' . $campaign->id,
            'boost_plan'        => $campaign->boost_plan,
            'boost_plan_id'     => $campaign->boost_plan_id,
            'plan_details'      => $planDetails,
            'status'            => $status,
            'subtotal'          => number_format($subtotal, 2, '.', ''),
            'vat_amount'        => number_format($vatAmount, 2, '.', ''),
            'total'             => number_format(floatval($campaign->budget), 2, '.', ''),
            'budget'            => floatval($campaign->budget),
            'currency'          => 'GBP',
            'payment_url'       => ($status === 'pending_payment') ? $campaign->payment_url : null,
            'stripe_session_id' => ($status === 'pending_payment') ? $campaign->stripe_session_id : null,
            'video_ids'         => $videoIds,
            'videos'            => $videoSummaries,
            'category_ids'      => $campaign->category_ids ?: [],
            'category_names'    => $categoryNames,
            'start_date'        => $campaign->start_date ? $campaign->start_date->toIso8601String() : '',
            'end_date'          => $campaign->end_date ? $campaign->end_date->toIso8601String() : '',
            'shnoupon_code'     => $campaign->shnoupon_code ?: '',
            'created_at'        => $campaign->created_at->toIso8601String(),
        ];
    }

    // GET /vendor/boost-plans
    public function getBoostPlansApi(Request $request)
    {
        $plans = \App\Models\BoostPlan::where('status', 1)->get();

        // Get VAT settings once
        $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');
        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);

        $data = $plans->map(function ($plan) use ($vatRate, $vatType) {
            $subtotal = floatval($plan->price);
            $vatAmount = 0.00;
            if ($vatRate > 0) {
                if ($vatType === 'fixed') {
                    $vatAmount = $vatRate;
                } else {
                    $vatAmount = $subtotal * ($vatRate / 100);
                }
            }
            $total = $subtotal + $vatAmount;

            return [
                'id'                 => $plan->id,
                'name'               => $plan->name,
                'description'        => $plan->description,
                'duration_days'      => $plan->duration_days,
                'allowed_categories' => $plan->allowed_categories,
                'status'             => $plan->status,
                'subtotal'           => number_format($subtotal, 2, '.', ''),
                'vat_amount'         => number_format($vatAmount, 2, '.', ''),
                'vat_rate'           => $vatRate,
                'vat_type'           => $vatType,
                'total'              => number_format($total, 2, '.', ''),
                'currency'           => 'GBP',
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    // GET /vendor/campaigns
    public function index(Request $request)
    {
        $user = $request->user();
        $campaigns = Campaign::where('seller_id', $user->id)->orderBy('created_at', 'desc')->get();

        $data = [];
        foreach ($campaigns as $campaign) {
            $data[] = $this->buildCampaignData($campaign);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Campaigns retrieved successfully.',
            'data'    => $data,
        ], 200);
    }

    // POST /vendor/campaigns
    public function create(Request $request)
    {
        $user = $request->user();
        $name = $request->input('campaign_name', $request->input('name', ''));
        $boostPlanId = $request->input('boost_plan_id');
        // Fallback for old apps: if they send 'boost_plan', try to find by name or old string mapping, but best to require boost_plan_id
        if (!$boostPlanId && $request->has('boost_plan')) {
            $boostPlanId = $request->input('boost_plan');
        }
        $videoIds = $request->input('video_ids', []);
        $shnoupon = $request->input('shnoupon_code', '');
        $successScheme = $request->input('success_scheme') ?: 'shnoup';

        if (empty($boostPlanId) || empty($videoIds)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'boost_plan_id and video_ids are required to create a campaign.',
            ], 400);
        }

        $plan = \App\Models\BoostPlan::find($boostPlanId);
        if (!$plan || !$plan->status) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_plan',
                'message' => 'Invalid or inactive boost plan selected.',
            ], 400);
        }

        if (!is_array($videoIds)) {
            $videoIds = [$videoIds];
        }
        $videoIds = array_map('intval', $videoIds);

        // Verify video ownership
        foreach ($videoIds as $vid) {
            $video = Video::where('id', $vid)->where('seller_id', $user->id)->first();
            if (!$video) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_video',
                    'message' => 'Video ID ' . $vid . ' does not exist or does not belong to you.',
                ], 400);
            }
        }

        $duration = $plan->duration_days;
        $startDate = now();
        $endDate = now()->addDays($duration);
        
        $subtotal = floatval($plan->price);
        
        // Calculate VAT
        $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');
        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);
        $vatAmount = 0.00;
        if ($vatRate > 0) {
            if ($vatType === 'fixed') {
                $vatAmount = $vatRate;
            } else {
                $vatAmount = $subtotal * ($vatRate / 100);
            }
        }
        $grandTotal = $subtotal + $vatAmount;

        // Handle category_ids
        $categoryIds = $request->input('category_ids', []);
        if (!is_array($categoryIds)) {
            $categoryIds = [$categoryIds];
        }
        $categoryIds = array_values(array_unique(array_map('intval', array_filter($categoryIds))));

        // Validate category selection limit for plan
        if (!empty($categoryIds) && !$plan->canSelectCategories($categoryIds)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'too_many_categories',
                'message' => 'This plan allows a maximum of ' . $plan->allowed_categories . ' categories.',
            ], 400);
        }

        // Store checkout data — Campaign NOT created yet
        $checkoutName = $name ?: ($plan->name . ' - ' . now()->format('Y-m-d'));
        $checkout = \App\Models\CampaignCheckout::create([
            'seller_id'       => $user->id,
            'boost_plan_id'   => $plan->id,
            'campaign_name'   => $checkoutName,
            'boost_plan_name' => $plan->name,
            'video_ids'       => $videoIds,
            'category_ids'    => $categoryIds,
            'shnoupon_code'   => $shnoupon,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'subtotal'        => $subtotal,
            'vat_amount'      => $vatAmount,
            'total'           => $grandTotal,
            'success_scheme'  => $successScheme,
            'source'          => 'api',
            'status'          => 'pending',
        ]);

        // Generate Stripe Checkout session
        $currency    = 'gbp';
        $amountCents = intval(round($grandTotal * 100));
        
        $defaultSuccessUrl = url('/wp-json/brags/v1/vendor/campaigns/redirect-success?session_id={CHECKOUT_SESSION_ID}&scheme=' . urlencode($successScheme));
        $defaultCancelUrl  = url('/wp-json/brags/v1/vendor/campaigns/redirect-cancel?checkout_id=' . $checkout->id . '&scheme=' . urlencode($successScheme));

        $successUrl = $request->input('success_url', $defaultSuccessUrl);
        $cancelUrl  = $request->input('cancel_url', $defaultCancelUrl);

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => $currency,
                    'product_data' => ['name' => 'Video Boost: ' . $plan->name . ' - ' . $checkoutName],
                    'unit_amount'  => $amountCents,
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => $successUrl,
            'cancel_url'  => $cancelUrl,
            'metadata'    => [
                'seller_id'   => $user->id,
                'checkout_id' => $checkout->id,
                'vat_amount'  => $vatAmount,
                'subtotal'    => $subtotal,
                'source'      => 'api',
            ],
        ]);

        if (isset($sessionRes['error'])) {
            $checkout->update(['status' => 'abandoned']);
            return response()->json([
                'status'  => 'error',
                'message' => $sessionRes['message'],
            ], 500);
        }

        // Store Stripe session on checkout for later retrieval
        $checkout->update([
            'stripe_session_id' => $sessionRes['id'],
        ]);

        return response()->json([
            'status'      => 'success',
            'message'     => 'Checkout initiated. Please complete payment.',
            'payment_url' => $sessionRes['url'],
            'session_id'  => $sessionRes['id'],
            'checkout_id' => $checkout->id,
            'subtotal'    => number_format($subtotal, 2, '.', ''),
            'vat_amount'  => number_format($vatAmount, 2, '.', ''),
            'vat_rate'    => $vatRate,
            'vat_type'    => $vatType,
            'total'       => number_format($grandTotal, 2, '.', ''),
            'currency'    => 'GBP',
        ], 201);
    }

    // GET /vendor/campaigns/redirect-success
    public function redirectSuccess(Request $request)
    {
        $scheme = $request->query('scheme', 'shnoup');
        $sessionId = $request->query('session_id', '');
        return redirect($scheme . '://campaign/success?session_id=' . $sessionId);
    }

    // GET /vendor/campaigns/redirect-cancel
    public function redirectCancel(Request $request)
    {
        $scheme = $request->query('scheme', 'shnoup');
        $checkoutId = $request->query('checkout_id', '');
        return redirect($scheme . '://campaign/cancel?checkout_id=' . $checkoutId);
    }

    // GET/POST /vendor/campaigns/verify-session
    public function verifySessionApi(Request $request)
    {
        $sessionId = $request->input('session_id');
        $scheme    = $request->input('scheme', 'shnoup');
        $wantsJson = $request->isMethod('post') || $request->wantsJson();

        if (empty($sessionId)) {
            return $wantsJson 
                ? response()->json(['status' => 'error', 'message' => 'Invalid checkout session.'], 400)
                : redirect($scheme . '://campaign/error?message=' . urlencode('Invalid checkout session.'));
        }

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            return $wantsJson 
                ? response()->json(['status' => 'error', 'message' => 'Failed to verify session.'], 500)
                : redirect($scheme . '://campaign/error?message=' . urlencode('Failed to verify session.'));
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $metadata      = $sessionRes['metadata'] ?? [];
        $sellerId      = intval($metadata['seller_id'] ?? 0);
        $checkoutId    = intval($metadata['checkout_id'] ?? 0);

        $checkout = \App\Models\CampaignCheckout::find($checkoutId);

        if (!$checkout) {
            return $wantsJson
                ? response()->json(['status' => 'error', 'message' => 'Checkout record not found.'], 404)
                : redirect($scheme . '://campaign/error?message=' . urlencode('Checkout record not found.'));
        }

        if ($paymentStatus === 'paid') {
            // Only create Campaign if not already created for this checkout
            $existing = Campaign::where('stripe_session_id', $sessionId)->first();
            $campaign = $existing;
            if (!$existing) {
                $campaign = Campaign::create([
                    'seller_id'         => $sellerId,
                    'name'              => $checkout->campaign_name,
                    'boost_plan'        => $checkout->boost_plan_name,
                    'boost_plan_id'     => $checkout->boost_plan_id,
                    'video_ids'         => $checkout->video_ids,
                    'category_ids'      => $checkout->category_ids,
                    'shnoupon_code'     => $checkout->shnoupon_code,
                    'budget'            => $checkout->total,
                    'vat_amount'        => $checkout->vat_amount,
                    'start_date'        => $checkout->start_date,
                    'end_date'          => $checkout->end_date,
                    'stripe_session_id' => $sessionId,
                    'payment_url'       => null,
                    'status'            => 'active',
                ]);

                // Apply shnoupon code to videos
                if (!empty($checkout->shnoupon_code)) {
                    Video::whereIn('id', $checkout->video_ids)
                        ->where('seller_id', $sellerId)
                        ->update(['shnoupon_code' => $checkout->shnoupon_code]);
                }

                // Notification
                \App\Models\Notification::create([
                    'user_id' => $sellerId,
                    'type'    => 'success',
                    'title'   => 'Campaign Activated',
                    'message' => 'Your boost campaign "' . $campaign->name . '" is now active.',
                    'icon'    => 'fa-solid fa-rocket',
                ]);

                // Order record
                $order = \App\Models\Order::create([
                    'user_id'           => $sellerId,
                    'status'            => 'completed',
                    'total'             => $checkout->total,
                    'currency'          => 'GBP',
                    'stripe_session_id' => $sessionId,
                    'type'              => 'campaign',
                ]);
                \App\Models\OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $checkout->boost_plan_id ?: 1,
                    'quantity'   => 1,
                    'price'      => $order->total,
                ]);

                $checkout->update(['status' => 'completed']);
            }

            return $wantsJson
                ? response()->json([
                    'status'      => 'success',
                    'message'     => 'Campaign activated.',
                    'campaign_id' => $campaign->id,
                    'campaign'    => $campaign,
                ])
                : redirect($scheme . '://campaign/success?session_id=' . $sessionId);
        }

        // Payment not completed — mark checkout abandoned, NO Campaign or Order created
        $checkout->update(['status' => 'abandoned']);
        
        return $wantsJson
            ? response()->json(['status' => 'error', 'message' => 'Payment not completed.'], 400)
            : redirect($scheme . '://campaign/error?message=' . urlencode('Payment not completed.'));
    }

    // GET /vendor/campaigns/{id}
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Campaign not found.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'data'    => $this->buildCampaignData($campaign),
        ], 200);
    }

    // PUT /vendor/campaigns/{id}
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Campaign not found.',
            ], 404);
        }

        if ($request->has('campaign_name')) {
            $campaign->name = $request->input('campaign_name');
        }

        if ($request->has('shnoupon_code')) {
            $shnoupon = $request->input('shnoupon_code');
            $campaign->shnoupon_code = $shnoupon;

            // Update videos
            $videoIds = $campaign->video_ids ?: [];
            Video::whereIn('id', $videoIds)->where('seller_id', $user->id)->update(['shnoupon_code' => $shnoupon]);
        }

        if ($request->has('video_ids')) {
            $videoIds = $request->input('video_ids', []);
            if (!is_array($videoIds)) {
                $videoIds = [$videoIds];
            }
            $videoIds = array_map('intval', $videoIds);

            // Verify
            foreach ($videoIds as $vid) {
                $video = Video::where('id', $vid)->where('seller_id', $user->id)->first();
                if (!$video) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Video ID ' . $vid . ' does not belong to you.',
                    ], 400);
                }
            }

            $campaign->video_ids = $videoIds;
        }

        $campaign->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Campaign updated successfully.',
            'data'    => $this->buildCampaignData($campaign),
        ], 200);
    }

    // POST /vendor/campaigns/{id}/pause
    public function pause(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Campaign not found.',
            ], 404);
        }

        $campaign->update(['status' => 'paused']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Campaign paused successfully.',
            'data'    => $this->buildCampaignData($campaign),
        ], 200);
    }

    // POST /vendor/campaigns/{id}/resume
    public function resume(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Campaign not found.',
            ], 404);
        }

        if ($campaign->end_date && $campaign->end_date->isPast()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Cannot resume an ended campaign.',
            ], 400);
        }

        $campaign->update(['status' => 'active']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Campaign resumed successfully.',
            'data'    => $this->buildCampaignData($campaign),
        ], 200);
    }

    // DELETE /vendor/campaigns/{id}
    public function delete(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Campaign not found.',
            ], 404);
        }

        // Clean up shnoupon codes from videos
        $videoIds = $campaign->video_ids ?: [];
        Video::whereIn('id', $videoIds)->where('seller_id', $user->id)->update(['shnoupon_code' => '']);

        $campaign->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Campaign deleted successfully.',
        ], 200);
    }

    // POST /vendor/campaigns/update (Bulk update)
    public function bulkUpdate(Request $request)
    {
        $user = $request->user();
        $updates = $request->input('updates', []);

        if (empty($updates) || !is_array($updates)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Provide an array of updates: [{video_id, shnoupon_code}].',
            ], 400);
        }

        $count = 0;
        foreach ($updates as $item) {
            $vid = intval($item['video_id'] ?? 0);
            $code = $item['shnoupon_code'] ?? '';

            $video = Video::where('id', $vid)->where('seller_id', $user->id)->first();
            if ($video) {
                $video->update(['shnoupon_code' => $code]);
                $count++;
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Bulk updated ' . $count . ' videos successfully.',
        ], 200);
    }

    // --- Web Portal Methods ---

    // GET /campaigns
    public function webIndex(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'administrator') {
            return redirect()->route('admin.campaigns.index');
        }

        // Stats
        $totalCampaigns = Campaign::where('seller_id', $user->id)->count();
        $activeBoosts = Campaign::where('seller_id', $user->id)->where('status', 'active')->count();
        $totalInvestment = Campaign::where('seller_id', $user->id)->sum('budget');

        $query = Campaign::where('seller_id', $user->id);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('boostPlan', function ($bq) use ($search) {
                      $bq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(10);

        $campaigns->getCollection()->transform(function ($campaign) {
            return $this->buildCampaignData($campaign);
        });

        $videos = Video::where('seller_id', $user->id)->where('status', 'publish')->orderBy('created_at', 'desc')->get();
        $plans = \App\Models\BoostPlan::where('status', 1)->get();
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();

        return view('seller.campaigns.index', [
            'campaigns' => $campaigns,
            'totalCampaigns' => $totalCampaigns,
            'activeBoosts' => $activeBoosts,
            'totalInvestment' => $totalInvestment,
            'videos' => $videos,
            'plans' => $plans,
            'categories' => $categories,
            'user' => $user
        ]);
    }

    // GET /campaigns/create
    public function webCreate(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Only sellers can create boost campaigns.');
        }

        if (!$user->isSubscriptionActive()) {
            return redirect()->route('pricing')->with('error', 'You need an active subscription to boost videos.');
        }

        // Get seller's published videos
        $videos = Video::where('seller_id', $user->id)->where('status', 'publish')->orderBy('created_at', 'desc')->get();
        // Get dynamic boost plans from DB
        $plans = \App\Models\BoostPlan::where('status', 1)->get();
        // Get categories
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();

        return view('seller.campaigns.create', [
            'videos' => $videos,
            'plans' => $plans,
            'categories' => $categories,
            'user' => $user
        ]);
    }

    // GET /campaigns/{id}/edit
    public function webEdit(Request $request, $id)
    {
        $user = $request->user();
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized.');
        }

        $campaign = Campaign::where('id', $id)->where('seller_id', $user->id)->firstOrFail();

        // Get seller's published videos
        $videos = Video::where('seller_id', $user->id)->where('status', 'publish')->orderBy('created_at', 'desc')->get();
        // Get dynamic boost plans from DB
        $plans = \App\Models\BoostPlan::where('status', 1)->get();
        // Get categories
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();

        // Selected videos and categories
        $selectedVideos = $campaign->video_ids ?? [];
        $selectedCategories = $campaign->category_ids ?? [];

        return view('seller.campaigns.edit', [
            'campaign' => $campaign,
            'videos' => $videos,
            'plans' => $plans,
            'categories' => $categories,
            'selectedVideos' => $selectedVideos,
            'selectedCategories' => $selectedCategories,
            'user' => $user
        ]);
    }

    // PUT /campaigns/{id}
    public function webUpdate(Request $request, $id)
    {
        $user = $request->user();
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized.');
        }

        $campaign = Campaign::where('id', $id)->where('seller_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'campaign_name' => 'required|string|max:255',
            'video_ids' => 'required|array|min:1',
            'video_ids.*' => 'exists:videos,id',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
            'shnoupon_code' => 'nullable|string|max:100',
        ], [], [
            'campaign_name' => 'Campaign Name',
            'video_ids' => 'Videos',
            'category_ids' => 'Target Categories',
            'shnoupon_code' => 'Shnoupon Code'
        ]);

        $plan = \App\Models\BoostPlan::findOrFail($campaign->boost_plan_id);

        if (!$plan->canSelectCategories($validated['category_ids'])) {
            $msg = 'You have selected more categories than your current plan allows.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // Reset old videos shnoupon code if they were removed
        $oldVideoIds = $campaign->video_ids ?? [];
        $removedVideos = array_diff($oldVideoIds, $validated['video_ids']);
        if (!empty($removedVideos)) {
            Video::whereIn('id', $removedVideos)->where('seller_id', $user->id)->update(['shnoupon_code' => '']);
        }

        $campaign->update([
            'name' => $validated['campaign_name'], // DB column is 'name' based on model fillable
            'video_ids' => $validated['video_ids'],
            'category_ids' => $validated['category_ids'],
            'shnoupon_code' => $validated['shnoupon_code'] ?? null,
        ]);

        if (!empty($validated['shnoupon_code'])) {
            Video::whereIn('id', $validated['video_ids'])->where('seller_id', $user->id)->update(['shnoupon_code' => $validated['shnoupon_code']]);
        } else {
            Video::whereIn('id', $validated['video_ids'])->where('seller_id', $user->id)->update(['shnoupon_code' => '']);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign updated successfully.',
                'redirect' => route('seller.campaigns.index')
            ]);
        }
        return redirect()->route('seller.campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    // POST /campaigns
    public function webStore(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized.');
        }

        if (!$user->isSubscriptionActive()) {
            return redirect()->route('pricing')->with('error', 'You need an active subscription to boost videos.');
        }

        $validated = $request->validate([
            'campaign_name' => 'required|string|max:255',
            'boost_plan_id' => 'required|integer|exists:boost_plans,id',
            'video_ids' => 'required|array|min:1',
            'video_ids.*' => 'exists:videos,id',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
            'shnoupon_code' => 'nullable|string|max:100',
            'start_date' => 'required|date|after_or_equal:today',
        ], [], [
            'campaign_name' => 'Campaign Name',
            'boost_plan_id' => 'Boost Plan',
            'video_ids' => 'Videos',
            'category_ids' => 'Target Categories',
            'shnoupon_code' => 'Shnoupon Code',
            'start_date' => 'Start Date'
        ]);

        $plan = \App\Models\BoostPlan::findOrFail($validated['boost_plan_id']);

        $categoryIds = array_values(array_unique(array_map('intval', $validated['category_ids'])));
        if (!$plan->canSelectCategories($categoryIds)) {
            $msg = 'You cannot select more than ' . ($plan->allowsAllCategories() ? 'all' : $plan->allowed_categories) . ' categories for this plan.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['category_ids' => $msg]);
        }

        $subtotal = floatval($plan->price);

        // Calculate VAT
        $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');
        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);
        $vatAmount = 0.00;
        if ($vatRate > 0) {
            if ($vatType === 'fixed') {
                $vatAmount = $vatRate;
            } else {
                $vatAmount = $subtotal * ($vatRate / 100);
            }
        }
        $budget = $subtotal + $vatAmount;

        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $endDate = $startDate->copy()->addDays($plan->duration_days);

        // Store checkout data — Campaign NOT created yet
        $checkout = \App\Models\CampaignCheckout::create([
            'seller_id'       => $user->id,
            'boost_plan_id'   => $plan->id,
            'campaign_name'   => $validated['campaign_name'],
            'boost_plan_name' => $plan->name,
            'video_ids'       => array_map('intval', $validated['video_ids']),
            'category_ids'    => $categoryIds,
            'shnoupon_code'   => $validated['shnoupon_code'] ?? null,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'subtotal'        => $subtotal,
            'vat_amount'      => $vatAmount,
            'total'           => $budget,
            'source'          => 'web',
            'status'          => 'pending',
        ]);

        // Build Stripe checkout session
        $currency    = 'gbp';
        $amountCents = intval(round($budget * 100));
        $successUrl  = route('seller.campaigns.success') . '?session_id={CHECKOUT_SESSION_ID}';
        $cancelUrl   = route('seller.campaigns.cancel') . '?checkout_id=' . $checkout->id;

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => $currency,
                    'product_data' => ['name' => 'Video Boost: ' . $plan->name . ' - ' . $validated['campaign_name']],
                    'unit_amount'  => $amountCents,
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => $successUrl,
            'cancel_url'  => $cancelUrl,
            'metadata'    => [
                'seller_id'   => $user->id,
                'checkout_id' => $checkout->id,
                'source'      => 'web',
            ],
        ]);

        if (isset($sessionRes['error'])) {
            $checkout->update(['status' => 'abandoned']);
            return back()->with('error', $sessionRes['message']);
        }

        $checkout->update(['stripe_session_id' => $sessionRes['id']]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => $sessionRes['url']
            ]);
        }
        return redirect($sessionRes['url']);
    }

    public function webSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (empty($sessionId)) {
            return redirect()->route('seller.campaigns.index')->with('error', 'Invalid checkout session.');
        }

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            return redirect()->route('seller.campaigns.index')->with('error', $sessionRes['message']);
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $metadata      = $sessionRes['metadata'] ?? [];
        $sellerId      = intval($metadata['seller_id'] ?? 0);
        $checkoutId    = intval($metadata['checkout_id'] ?? 0);
        $user          = auth()->user();

        // Guard: only the correct seller can confirm
        if ($sellerId !== $user->id) {
            return redirect()->route('seller.campaigns.index')->with('error', 'Unauthorised payment confirmation.');
        }

        $checkout = \App\Models\CampaignCheckout::find($checkoutId);
        if (!$checkout) {
            return redirect()->route('seller.campaigns.index')->with('error', 'Checkout record not found.');
        }

        if ($paymentStatus === 'paid') {
            // Only create Campaign if not already created for this session (page refresh guard)
            $existing = Campaign::where('stripe_session_id', $sessionId)->first();
            if (!$existing) {
                $campaign = Campaign::create([
                    'seller_id'         => $user->id,
                    'name'              => $checkout->campaign_name,
                    'boost_plan'        => $checkout->boost_plan_name,
                    'boost_plan_id'     => $checkout->boost_plan_id,
                    'budget'            => $checkout->total,
                    'vat_amount'        => $checkout->vat_amount,
                    'video_ids'         => $checkout->video_ids,
                    'category_ids'      => $checkout->category_ids,
                    'shnoupon_code'     => $checkout->shnoupon_code,
                    'start_date'        => $checkout->start_date,
                    'end_date'          => $checkout->end_date,
                    'stripe_session_id' => $sessionId,
                    'payment_url'       => null,
                    'status'            => 'active',
                ]);

                // Apply shnoupon code to videos
                if (!empty($checkout->shnoupon_code)) {
                    Video::whereIn('id', $checkout->video_ids)
                        ->where('seller_id', $user->id)
                        ->update(['shnoupon_code' => $checkout->shnoupon_code]);
                }

                // Notification
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'type'    => 'success',
                    'title'   => 'Campaign Activated',
                    'message' => 'Your boost campaign "' . $campaign->name . '" is now active.',
                    'icon'    => 'fa-solid fa-rocket',
                ]);

                // Order record
                $order = \App\Models\Order::create([
                    'user_id'           => $user->id,
                    'status'            => 'completed',
                    'total'             => $checkout->total,
                    'currency'          => 'GBP',
                    'stripe_session_id' => $sessionId,
                    'type'              => 'campaign',
                ]);
                \App\Models\OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $checkout->boost_plan_id ?: 1,
                    'quantity'   => 1,
                    'price'      => $order->total,
                ]);

                $checkout->update(['status' => 'completed']);
            }

            return redirect()->route('seller.campaigns.index')->with('success', 'Boost campaign successfully created and paid!');
        }

        // Payment not completed — no Campaign or Order created
        $checkout->update(['status' => 'abandoned']);
        return redirect()->route('seller.campaigns.index')->with('error', 'Payment could not be verified.');
    }

    public function webCancel(Request $request)
    {
        $checkoutId = intval($request->query('checkout_id'));
        if ($checkoutId) {
            \App\Models\CampaignCheckout::where('id', $checkoutId)
                ->where('status', 'pending')
                ->update(['status' => 'abandoned']);
        }

        return redirect()->route('seller.campaigns.index')->with('error', 'Campaign checkout payment was cancelled.');
    }

    // POST /campaigns/{id}/toggle-status
    public function webToggleStatus(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', $id);
        if ($user->role !== 'administrator') {
            $campaign = $campaign->where('seller_id', $user->id);
        }
        $campaign = $campaign->firstOrFail();

        $newStatus = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'Campaign status updated to ' . ucfirst($newStatus) . '.');
    }

    // DELETE /campaigns/{id}
    public function webDestroy(Request $request, $id)
    {
        $user = $request->user();
        $campaign = Campaign::where('id', $id);
        if ($user->role !== 'administrator') {
            $campaign = $campaign->where('seller_id', $user->id);
        }
        $campaign = $campaign->firstOrFail();

        // Clean up coupon code from videos
        $videoIds = $campaign->video_ids ?: [];
        Video::whereIn('id', $videoIds)->where('seller_id', $campaign->seller_id)->update(['shnoupon_code' => '']);

        $campaign->delete();

        return redirect()->back()->with('success', 'Campaign deleted successfully.');
    }

    // GET /admin/campaigns
    public function adminIndex(Request $request)
    {
        $query = Campaign::with('seller')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('seller', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                        ->orWhere('dokan_store_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $campaigns = $query->paginate(10);
        
        $formattedCampaigns = [];
        foreach ($campaigns as $campaign) {
            $formattedCampaigns[] = $this->buildCampaignData($campaign);
        }

        return view('admin.campaigns.index', [
            'campaigns' => $formattedCampaigns,
            'paginator' => $campaigns
        ]);
    }

    // POST /admin/campaigns/{id}/status
    public function adminUpdateStatus(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:active,paused,ended'
        ]);

        $campaign->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Campaign status updated successfully by Admin.');
    }

    // GET /campaigns/{id}/invoice
    public function downloadInvoice(Request $request, $id)
    {
        $user = auth()->user();
        $campaign = Campaign::findOrFail($id);

        // Ensure user is administrator or owner seller of the campaign
        if ($user->role !== 'administrator' && intval($campaign->seller_id) !== intval($user->id)) {
            abort(403, 'Unauthorized access to this campaign invoice.');
        }

        $seller = $campaign->seller;
        if (!$seller) {
            $seller = \App\Models\User::find($campaign->seller_id);
        }

        // Get Plan Details
        $planDetails = null;
        if ($campaign->boost_plan_id) {
            $dbPlan = \App\Models\BoostPlan::find($campaign->boost_plan_id);
            if ($dbPlan) {
                $planDetails = [
                    'name'          => $dbPlan->name,
                    'duration_days' => $dbPlan->duration_days,
                    'price'         => floatval($dbPlan->price),
                    'currency'      => 'GBP',
                    'description'   => $dbPlan->description,
                ];
            }
        }

        if (!$planDetails) {
            $plans = $this->getBoostPlans();
            $planDetails = $plans[$campaign->boost_plan] ?? [
                'name' => 'Video Boost Campaign Plan',
                'duration_days' => 30,
                'price' => floatval($campaign->budget),
                'currency' => 'GBP',
                'description' => 'Pin brag videos inside target categories.'
            ];
        }

        $companyName = \App\Models\Setting::get('invoice_company_name', 'SHNOUP LTD.');
        $companyAddress = \App\Models\Setting::get('invoice_company_address', 'London, UK');
        $companyEmail = \App\Models\Setting::get('site_email', 'info@shnoup.com');
        $vatNumber = \App\Models\Setting::get('invoice_vat_number', '');

        // Resolve logo from Settings
        $logoUrl = \App\Models\Setting::get('site_logo', '');
        $logoBase64 = '';

        if (!empty($logoUrl)) {
            try {
                if (str_contains($logoUrl, '/public/storage/')) {
                    $parts = explode('/public/storage/', $logoUrl);
                    $relativePath = end($parts);
                    $localPath = storage_path('app/public/' . $relativePath);
                    
                    if (file_exists($localPath)) {
                        $logoData = file_get_contents($localPath);
                        $type = pathinfo($localPath, PATHINFO_EXTENSION);
                        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                    }
                }
                
                if (empty($logoBase64)) {
                    if (str_contains($logoUrl, '127.0.0.1') || str_contains($logoUrl, 'localhost')) {
                        $parsed = parse_url($logoUrl);
                        $localPath = public_path(ltrim($parsed['path'] ?? '', '/'));
                        if (file_exists($localPath)) {
                            $logoData = file_get_contents($localPath);
                            $type = pathinfo($localPath, PATHINFO_EXTENSION);
                            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                        }
                    } else {
                        $arrContextOptions = [
                            "ssl" => [
                                "verify_peer" => false,
                                "verify_peer_name" => false,
                            ],
                            "http" => [
                                "timeout" => 5
                            ]
                        ];
                        $logoData = @file_get_contents($logoUrl, false, stream_context_create($arrContextOptions));
                        if ($logoData) {
                            $type = pathinfo(parse_url($logoUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'png';
                            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                        }
                    }
                }
            } catch (\Exception $e) {
                // Ignore exception
            }
        }

        // Generate PDF view for Campaign Invoice
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.campaign_invoice', [
            'campaign'       => $campaign,
            'seller'         => $seller,
            'planDetails'    => $planDetails,
            'companyName'    => $companyName,
            'companyAddress' => $companyAddress,
            'companyEmail'   => $companyEmail,
            'vatNumber'      => $vatNumber,
            'logoBase64'     => $logoBase64
        ]);

        if ($request->query('download') == 1) {
            return $pdf->download('campaign-invoice-' . $campaign->id . '.pdf');
        }

        return $pdf->stream('campaign-invoice-' . $campaign->id . '.pdf');
    }

    public function adminCreate()
    {
        $sellers = \App\Models\User::where('role', 'seller')->get();
        $boostPlans = \App\Models\BoostPlan::all();
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();
        return view('admin.campaigns.create', compact('sellers', 'boostPlans', 'categories'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'seller_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'boost_plan_id' => 'required|exists:boost_plans,id',
            'budget' => 'required|numeric|min:0',
            'status' => 'required|string|in:active,paused,ended',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer',
            'shnoupon_code' => 'nullable|string|max:255',
            'video_ids' => 'required|array|min:1',
            'video_ids.*' => 'integer'
        ], [
            'video_ids.required' => 'Please select at least one video for the campaign.',
            'video_ids.min' => 'Please select at least one video for the campaign.'
        ], [
            'seller_id' => 'Seller',
            'name' => 'Campaign Name',
            'boost_plan_id' => 'Boost Plan',
            'budget' => 'Budget',
            'status' => 'Status',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'category_ids' => 'Target Categories',
            'shnoupon_code' => 'SHNOUPON Code',
            'video_ids' => 'Videos'
        ]);

        $boostPlan = \App\Models\BoostPlan::find($validated['boost_plan_id']);
        $validated['boost_plan'] = $boostPlan->name;

        // Process category_ids
        if (!empty($validated['category_ids'])) {
            $validated['category_ids'] = array_map('intval', array_filter($validated['category_ids']));
        } else {
            $validated['category_ids'] = [];
        }

        // Process video_ids
        if (!empty($validated['video_ids'])) {
            $validated['video_ids'] = array_map('intval', array_filter($validated['video_ids']));
        } else {
            $validated['video_ids'] = [];
        }

        if ($request->has('process_payment') && $request->input('process_payment') == '1') {
            $subtotal = floatval($validated['budget']);
            $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
            $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');
            $vatRate = floatval($vatRateSetting);
            $vatType = strtolower($vatTypeSetting);
            $vatAmount = 0.00;
            if ($vatRate > 0) {
                if ($vatType === 'fixed') {
                    $vatAmount = $vatRate;
                } else {
                    $vatAmount = $subtotal * ($vatRate / 100);
                }
            }
            $budget = $subtotal + $vatAmount;

            $startDate = \Carbon\Carbon::parse($validated['start_date']);
            $endDate = \Carbon\Carbon::parse($validated['end_date']);

            $checkout = \App\Models\CampaignCheckout::create([
                'seller_id'       => $validated['seller_id'],
                'boost_plan_id'   => $boostPlan->id,
                'campaign_name'   => $validated['name'],
                'boost_plan_name' => $boostPlan->name,
                'video_ids'       => $validated['video_ids'],
                'category_ids'    => $validated['category_ids'],
                'shnoupon_code'   => $validated['shnoupon_code'] ?? null,
                'start_date'      => $startDate,
                'end_date'        => $endDate,
                'subtotal'        => $subtotal,
                'vat_amount'      => $vatAmount,
                'total'           => $budget,
                'source'          => 'admin',
                'status'          => 'pending',
            ]);

            $currency    = 'gbp';
            $amountCents = intval(round($budget * 100));
            $successUrl  = route('admin.campaigns.success') . '?session_id={CHECKOUT_SESSION_ID}';
            $cancelUrl   = route('admin.campaigns.cancel') . '?checkout_id=' . $checkout->id;

            $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency'     => $currency,
                        'product_data' => ['name' => 'Video Boost: ' . $boostPlan->name . ' - ' . $validated['name']],
                        'unit_amount'  => $amountCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'success_url' => $successUrl,
                'cancel_url'  => $cancelUrl,
                'metadata'    => [
                    'seller_id'   => $validated['seller_id'],
                    'checkout_id' => $checkout->id,
                    'source'      => 'admin',
                ],
            ]);

            if (isset($sessionRes['error'])) {
                $checkout->update(['status' => 'abandoned']);
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $sessionRes['message']], 400);
                }
                return back()->with('error', $sessionRes['message']);
            }

            $checkout->update(['stripe_session_id' => $sessionRes['id']]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect' => $sessionRes['url']
                ]);
            }
            return redirect($sessionRes['url']);
        }

        Campaign::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign created successfully.',
                'redirect' => route('admin.campaigns.index')
            ]);
        }
        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function adminSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (empty($sessionId)) {
            return redirect()->route('admin.campaigns.index')->with('error', 'Invalid checkout session.');
        }

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            return redirect()->route('admin.campaigns.index')->with('error', $sessionRes['message']);
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $metadata      = $sessionRes['metadata'] ?? [];
        $checkoutId    = intval($metadata['checkout_id'] ?? 0);

        $checkout = \App\Models\CampaignCheckout::find($checkoutId);
        if (!$checkout) {
            return redirect()->route('admin.campaigns.index')->with('error', 'Checkout record not found.');
        }

        if ($paymentStatus === 'paid') {
            $existing = Campaign::where('stripe_session_id', $sessionId)->first();
            if (!$existing) {
                Campaign::create([
                    'seller_id'         => $checkout->seller_id,
                    'name'              => $checkout->campaign_name,
                    'boost_plan'        => $checkout->boost_plan_name,
                    'boost_plan_id'     => $checkout->boost_plan_id,
                    'budget'            => $checkout->total,
                    'vat_amount'        => $checkout->vat_amount,
                    'video_ids'         => $checkout->video_ids,
                    'category_ids'      => $checkout->category_ids,
                    'shnoupon_code'     => $checkout->shnoupon_code,
                    'start_date'        => $checkout->start_date,
                    'end_date'          => $checkout->end_date,
                    'stripe_session_id' => $sessionId,
                    'payment_url'       => null,
                    'status'            => 'active',
                ]);

                if (!empty($checkout->shnoupon_code)) {
                    Video::whereIn('id', $checkout->video_ids)
                        ->where('seller_id', $checkout->seller_id)
                        ->update(['shnoupon_code' => $checkout->shnoupon_code]);
                }

                \App\Models\Notification::create([
                    'user_id' => $checkout->seller_id,
                    'type'    => 'success',
                    'title'   => 'Campaign Activated',
                    'message' => 'Your boost campaign "' . $checkout->campaign_name . '" was successfully activated by an admin.',
                    'is_read' => false,
                ]);
            }

            $checkout->update(['status' => 'paid']);
            return redirect()->route('admin.campaigns.index')->with('success', 'Payment successful and campaign created.');
        }

        return redirect()->route('admin.campaigns.index')->with('error', 'Payment could not be verified.');
    }

    public function adminCancel(Request $request)
    {
        $checkoutId = $request->query('checkout_id');
        if ($checkoutId) {
            $checkout = \App\Models\CampaignCheckout::find($checkoutId);
            if ($checkout && $checkout->status === 'pending') {
                $checkout->update(['status' => 'abandoned']);
            }
        }
        return redirect()->route('admin.campaigns.index')->with('error', 'Campaign checkout payment was cancelled.');
    }

    public function adminEdit($id)
    {
        $campaign = Campaign::findOrFail($id);
        $sellers = \App\Models\User::where('role', 'seller')->get();
        $boostPlans = \App\Models\BoostPlan::all();
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();
        $campaign->video_ids_array = is_array($campaign->video_ids) ? $campaign->video_ids : [];

        return view('admin.campaigns.edit', compact('campaign', 'sellers', 'boostPlans', 'categories'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $request->validate([
            'seller_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'boost_plan_id' => 'required|exists:boost_plans,id',
            'budget' => 'required|numeric|min:0',
            'status' => 'required|string|in:active,paused,ended',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer',
            'shnoupon_code' => 'nullable|string|max:255',
            'video_ids' => 'required|array|min:1',
            'video_ids.*' => 'integer'
        ], [
            'video_ids.required' => 'Please select at least one video for the campaign.',
            'video_ids.min' => 'Please select at least one video for the campaign.'
        ], [
            'seller_id' => 'Seller',
            'name' => 'Campaign Name',
            'boost_plan_id' => 'Boost Plan',
            'budget' => 'Budget',
            'status' => 'Status',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'category_ids' => 'Target Categories',
            'shnoupon_code' => 'SHNOUPON Code',
            'video_ids' => 'Videos'
        ]);

        $boostPlan = \App\Models\BoostPlan::find($validated['boost_plan_id']);
        $validated['boost_plan'] = $boostPlan->name;

        // Process category_ids
        if (!empty($validated['category_ids'])) {
            $validated['category_ids'] = array_map('intval', array_filter($validated['category_ids']));
        } else {
            $validated['category_ids'] = [];
        }

        // Process video_ids
        if (!empty($validated['video_ids'])) {
            $validated['video_ids'] = array_map('intval', array_filter($validated['video_ids']));
        } else {
            $validated['video_ids'] = [];
        }

        $campaign->update($validated);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    public function getSellerVideos($sellerId)
    {
        $videos = \App\Models\Video::where('seller_id', $sellerId)->select('id', 'caption', 'category_id')->get();
        return response()->json($videos);
    }
}
