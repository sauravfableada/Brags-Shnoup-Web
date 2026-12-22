<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\ContentReport;
use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\BoostPlan;
use Illuminate\Http\Request;

class AdminVideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with([
            'seller',
            'brand',
            'category',
            'reports' => function ($q) {
                $q->where('status', 'pending');
            }
        ]);

        if (auth()->user()->role === 'seller') {
            $query->where('seller_id', auth()->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('media_type')) {
            $query->where('media_type', $request->media_type);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('brand', function ($bq) use ($search) {
                    $bq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('seller', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        // Save sort in session
        if ($request->ajax() && $request->has('sort')) {
            session(['video_sort' => $request->sort]);
        }

        $sort = session('video_sort', 'created_at_desc');

        switch ($sort) {

            case 'seller_asc':
                $query->join('users', 'videos.seller_id', '=', 'users.id')
                    ->orderBy('users.name', 'asc')
                    ->select('videos.*');
                break;

            case 'seller_desc':
                $query->join('users', 'videos.seller_id', '=', 'users.id')
                    ->orderBy('users.name', 'desc')
                    ->select('videos.*');
                break;

            case 'brand_asc':
                $query->join('brands', 'videos.brand_id', '=', 'brands.id')
                    ->orderBy('brands.name', 'asc')
                    ->select('videos.*');
                break;

            case 'brand_desc':
                $query->join('brands', 'videos.brand_id', '=', 'brands.id')
                    ->orderBy('brands.name', 'desc')
                    ->select('videos.*');
                break;

            case 'category_asc':
                $query->join('categories', 'videos.category_id', '=', 'categories.id')
                    ->orderBy('categories.name', 'asc')
                    ->select('videos.*');
                break;

            case 'category_desc':
                $query->join('categories', 'videos.category_id', '=', 'categories.id')
                    ->orderBy('categories.name', 'desc')
                    ->select('videos.*');
                break;

            case 'caption_asc':
                $query->orderBy('caption', 'asc');
                break;

            case 'caption_desc':
                $query->orderBy('caption', 'desc');
                break;

            case 'created_at_asc':
                $query->orderBy('created_at', 'asc');
                break;

            case 'created_at_desc':
                $query->orderBy('created_at', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
        }

        $videos = $query->paginate(10)->withQueryString();

        $categories = Category::orderBy('name', 'asc')->get();

        return view('admin.videos.index', compact('videos', 'categories'));
    }

    public function create()
    {
        if (auth()->user()->role === 'seller') {
            $user = auth()->user();
            if ($user->vendor_subscription_active !== 'active' && $user->vendor_subscription_active !== 'yes') {
                return redirect()->route('pricing')->with('error', 'You need an active subscription to upload videos. Please choose a plan below.');
            }
        }

        $adminUser = User::where('role', 'administrator')->first();
        $adminUserId = $adminUser ? $adminUser->id : 1;
        $genericBrand = Brand::firstOrCreate(
            ['slug' => 'generic'],
            ['name' => 'Generic', 'status' => 'publish', 'seller_id' => $adminUserId]
        );

        if (auth()->user()->role === 'seller') {
            $sellers = [];
            $userBrands = Brand::where('status', 'publish')->where('seller_id', auth()->user()->id)->where('id', '!=', $genericBrand->id)->orderBy('name', 'asc')->get();
            $brands = collect([$genericBrand])->concat($userBrands);
        } else {
            $sellers = User::where('role', 'seller')->orderBy('name', 'asc')->get();
            $otherBrands = Brand::where('status', 'publish')->where('id', '!=', $genericBrand->id)->orderBy('name', 'asc')->get();
            $brands = collect([$genericBrand])->concat($otherBrands);
        }
        $parentCategories = Category::where('parent', 0)->orderBy('name', 'asc')->get();
        $childCategories = Category::where('parent', '>', 0)->orderBy('name', 'asc')->get();
        $coupons = \App\Models\Coupon::where('status', 'active')->orderBy('code', 'asc')->get();
        $boostPlans = BoostPlan::where('status', true)->orderBy('price', 'asc')->get();

        return view('seller.videos.create', compact('sellers', 'brands', 'parentCategories', 'childCategories', 'coupons', 'boostPlans'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'seller') {
            $user = auth()->user();
            if ($user->vendor_subscription_active !== 'active' && $user->vendor_subscription_active !== 'yes') {
                abort(403, 'Active subscription required to upload videos.');
            }
        }

        if ($request->filled('destination_link')) {
            $dest = trim($request->input('destination_link'));
            if ($dest !== '' && !preg_match('~^https?://~i', $dest)) {
                $request->merge(['destination_link' => 'https://' . $dest]);
            }
        }
        if ($request->filled('product_reviews_link')) {
            $rev = trim($request->input('product_reviews_link'));
            if ($rev !== '' && !preg_match('~^https?://~i', $rev)) {
                $request->merge(['product_reviews_link' => 'https://' . $rev]);
            }
        }

        $this->normalizeWhatsAppNumber($request);

        $mediaType = $request->input('media_type', Video::MEDIA_TYPE_VIDEO);
        $isImageCard = ($mediaType === Video::MEDIA_TYPE_IMAGE);

        $validated = $request->validate([
            'seller_id' => 'nullable|exists:users,id',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'child_category_id' => 'nullable|exists:categories,id',
            'caption' => 'required|string|max:1000',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'location' => 'nullable|string|max:255',
            'age_restriction' => 'required|string|in:all,18+',
            'destination_link' => 'required_without:whatsapp_number|nullable|url|max:2000',
            'whatsapp_number'  => 'required_without:destination_link|nullable|string|max:50',
            'keywords' => 'nullable|string|max:255',
            'brags_tag' => 'nullable|string|max:255',
            'shnoupon_code' => 'nullable|string|max:100',
            'amazon_asin' => 'nullable|string|max:100',
            'text_overlay' => 'nullable|string|max:255',
            'product_reviews_link' => 'nullable|url|max:2000',
            'item_reference' => 'nullable|string|max:255',
            'comments_enabled' => 'nullable|boolean',
            'status' => 'required|string|in:pending,publish,draft',
            'media_type' => 'nullable|string|in:video,image',
            'video_file' => ($isImageCard ? 'nullable' : 'required') . '|file|mimes:mp4,mov,avi,webm|max:20480',
            'thumbnail_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif|max:51200',
            'images' => ($isImageCard ? 'required|array|min:1|max:5' : 'nullable|array|max:5'),
            'images.*' => 'file|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'destination_link.required_without' => 'Please provide a Destination Link, a WhatsApp number, or both.',
            'whatsapp_number.required_without'  => 'Please provide a Destination Link, a WhatsApp number, or both.',
        ], [
            'brand_id' => 'Brand',
            'category_id' => 'Category',
            'child_category_id' => 'Child Category',
            'caption' => 'Caption',
            'price' => 'Price',
            'currency' => 'Currency',
            'location' => 'Location',
            'age_restriction' => 'Age Restriction',
            'destination_link' => 'Destination Link',
            'whatsapp_number' => 'WhatsApp Number',
            'keywords' => 'Keywords',
            'brags_tag' => 'Brags Tag',
            'shnoupon_code' => 'Shnoupon Code',
            'text_overlay' => 'Text Overlay',
            'product_reviews_link' => 'Product Reviews Link',
            'item_reference' => 'Item Reference',            
            'comments_enabled' => 'Comments Enabled',
            'status' => 'Status',
            'video_file' => 'Video File',
            'thumbnail_file' => 'Thumbnail File',
            'images' => 'Card Images'
        ]);

        $validated['comments_enabled'] = $request->has('comments_enabled') ? $request->boolean('comments_enabled') : true;
        $validated['media_type'] = $isImageCard ? Video::MEDIA_TYPE_IMAGE : Video::MEDIA_TYPE_VIDEO;

        if ($isImageCard) {
            $validated['video_url'] = '';
            $sellerId = auth()->user()->role === 'seller' ? auth()->user()->id : ($request->input('seller_id') ?: auth()->user()->id);
            if ($request->hasFile('images')) {
                $attachmentIds = [];
                $urls = [];
                foreach ($request->file('images') as $file) {
                    $path = $file->store('image_cards', 'public');
                    $fullUrl = public_asset('storage/' . $path);
                    $media = \App\Models\MediaUpload::create([
                        'user_id'  => $sellerId,
                        'type'     => \App\Models\MediaUpload::TYPE_IMAGE,
                        'url'      => $fullUrl,
                        'rel_path' => $path,
                    ]);
                    $attachmentIds[] = $media->id;
                    $urls[] = $fullUrl;
                }
                $validated['image_attachment_ids'] = $attachmentIds;
                $validated['images'] = $urls;
                if (!empty($attachmentIds)) {
                    $validated['thumbnail_url'] = $urls[0] ?? '';
                    $validated['thumbnail_media_id'] = $attachmentIds[0] ?? null;
                }
            }
        } else {
            // Upload Video
            if ($request->hasFile('video_file')) {
                $path = $request->file('video_file')->store('videos', 'public');
                $validated['video_url'] = public_asset('storage/' . $path);
            }
        }

        // Upload Thumbnail
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('thumbnails', 'public');
            $validated['thumbnail_url'] = public_asset('storage/' . $path);
        }

        $validated['views'] = 0;
        $validated['unique_views'] = 0;
        $validated['likes'] = 0;
        $validated['shares'] = 0;
        $validated['clicks'] = 0;
        $validated['link_clicks'] = 0;
        $validated['saves'] = 0;
        $validated['comments_count'] = 0;
        $validated['shnoupon_claims_count'] = 0;
        $validated['watch_time_seconds'] = 0.0;

        if (auth()->user()->role === 'seller' && $validated['status'] === 'publish') {
            $validated['status'] = 'pending';
        }

        if ($request->has('amazon_asin')) {
            $validated['amazon_asin'] = VideoController::sanitizeAmazonAsin($request->input('amazon_asin'));
        }

        $nullableStrings = ['destination_link', 'whatsapp_number', 'keywords', 'location', 'brags_tag', 'shnoupon_code', 'amazon_asin', 'text_overlay', 'product_reviews_link', 'item_reference'];
        foreach ($nullableStrings as $field) {
            if (array_key_exists($field, $validated) && is_null($validated[$field])) {
                $validated[$field] = '';
            } elseif (!array_key_exists($field, $validated)) {
                $validated[$field] = '';
            }
        }

        if (auth()->user()->role === 'seller') {
            $validated['seller_id'] = auth()->user()->id;
        }

        $video = Video::create($validated);

        if ($request->filled('boost_plan_id')) {
            $plan = \App\Models\BoostPlan::find($request->boost_plan_id);
            if ($plan) {
                $subtotal = floatval($plan->price);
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

                $startDate = \Carbon\Carbon::now();
                $endDate = $startDate->copy()->addDays($plan->duration_days);

                $checkout = \App\Models\CampaignCheckout::create([
                    'seller_id'       => $validated['seller_id'],
                    'boost_plan_id'   => $plan->id,
                    'campaign_name'   => 'Boost for ' . ($video->caption ?: 'Video #' . $video->id),
                    'boost_plan_name' => $plan->name,
                    'video_ids'       => [$video->id],
                    'category_ids'    => [$video->category_id],
                    'start_date'      => $startDate,
                    'end_date'        => $endDate,
                    'subtotal'        => $subtotal,
                    'vat_amount'      => $vatAmount,
                    'total'           => $budget,
                    'source'          => 'web',
                    'status'          => 'pending',
                ]);

                $currency    = 'gbp';
                $amountCents = intval(round($budget * 100));
                $successUrl  = route('seller.campaigns.success') . '?session_id={CHECKOUT_SESSION_ID}';
                $cancelUrl   = route('seller.campaigns.cancel') . '?checkout_id=' . $checkout->id;

                $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency'     => $currency,
                            'product_data' => ['name' => 'Video Boost: ' . $plan->name],
                            'unit_amount'  => $amountCents,
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => $successUrl,
                    'cancel_url'  => $cancelUrl,
                    'metadata' => [
                        'checkout_id' => $checkout->id,
                        'type' => 'campaign',
                        'seller_id' => $validated['seller_id']
                    ]
                ], 'POST');

                if (isset($sessionRes['id']) && isset($sessionRes['url'])) {
                    $checkout->update(['stripe_session_id' => $sessionRes['id']]);
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => true,
                            'stripe_url' => $sessionRes['url']
                        ]);
                    }
                    return redirect($sessionRes['url']);
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('admin.videos.index')
            ]);
        }

        return redirect()->route('admin.videos.index')->with('success', 'Video uploaded successfully.');
    }

    public function show($id)
    {
        $video = Video::with(['seller', 'brand', 'category'])->findOrFail($id);
        if (auth()->user()->role === 'seller' && $video->seller_id !== auth()->user()->id) abort(403);
        return view('admin.videos.show', compact('video'));
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        if (auth()->user()->role === 'seller') {
            if ($video->seller_id !== auth()->user()->id) abort(403);
            if (auth()->user()->vendor_subscription_active !== 'active' && auth()->user()->vendor_subscription_active !== 'yes') {
                return redirect()->route('pricing')->with('error', 'You need an active subscription to edit videos. Please choose a plan below.');
            }
        }
        $adminUser = User::where('role', 'administrator')->first();
        $adminUserId = $adminUser ? $adminUser->id : 1;
        $genericBrand = Brand::firstOrCreate(
            ['slug' => 'generic'],
            ['name' => 'Generic', 'status' => 'publish', 'seller_id' => $adminUserId]
        );

        if (auth()->user()->role === 'seller') {
            $sellers = [];
            $userBrands = Brand::where('status', 'publish')->where('seller_id', auth()->user()->id)->where('id', '!=', $genericBrand->id)->orderBy('name', 'asc')->get();
            $brands = collect([$genericBrand])->concat($userBrands);
        } else {
            $sellers = User::where('role', 'seller')->orderBy('name', 'asc')->get();
            $otherBrands = Brand::where('status', 'publish')->where('id', '!=', $genericBrand->id)->orderBy('name', 'asc')->get();
            $brands = collect([$genericBrand])->concat($otherBrands);
        }
        $parentCategories = Category::where('parent', 0)->orderBy('name', 'asc')->get();
        $childCategories = Category::where('parent', '>', 0)->orderBy('name', 'asc')->get();
        $coupons = \App\Models\Coupon::where('status', 'active')->orderBy('code', 'asc')->get();

        return view('seller.videos.edit', compact('video', 'sellers', 'brands', 'parentCategories', 'childCategories', 'coupons'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);
        if (auth()->user()->role === 'seller') {
            if ($video->seller_id !== auth()->user()->id) abort(403);
            if (auth()->user()->vendor_subscription_active !== 'active' && auth()->user()->vendor_subscription_active !== 'yes') {
                abort(403, 'Active subscription required to edit videos.');
            }
        }

        if ($request->filled('destination_link')) {
            $dest = trim($request->input('destination_link'));
            if ($dest !== '' && !preg_match('~^https?://~i', $dest)) {
                $request->merge(['destination_link' => 'https://' . $dest]);
            }
        }
        if ($request->filled('product_reviews_link')) {
            $rev = trim($request->input('product_reviews_link'));
            if ($rev !== '' && !preg_match('~^https?://~i', $rev)) {
                $request->merge(['product_reviews_link' => 'https://' . $rev]);
            }
        }

        $this->normalizeWhatsAppNumber($request);

        $validated = $request->validate([
            // 'seller_id' => 'required|exists:users,id',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'child_category_id' => 'nullable|exists:categories,id',
            'caption' => 'required|string|max:1000',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'location' => 'nullable|string|max:255',
            'age_restriction' => 'required|string|in:all,18+',
            'destination_link' => 'required_without:whatsapp_number|nullable|url|max:2000',
            'whatsapp_number'  => 'required_without:destination_link|nullable|string|max:50',
            'keywords' => 'nullable|string|max:255',
            'brags_tag' => 'nullable|string|max:255',
            'shnoupon_code' => 'nullable|string|max:100',
            'amazon_asin' => 'nullable|string|max:100',
            'text_overlay' => 'nullable|string|max:255',
            'product_reviews_link' => 'nullable|url|max:2000',
            'item_reference' => 'nullable|string|max:255',
            'comments_enabled' => 'nullable|boolean',
            // 'status' => 'required|string|in:pending,publish,draft',
            'media_type' => 'nullable|string|in:video,image',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,webm|max:20480',
            'thumbnail_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif|max:51200',
            'images' => 'nullable|array|min:1|max:5',
            'images.*' => 'file|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'destination_link.required_without' => 'Please provide a Destination Link, a WhatsApp number, or both.',
            'whatsapp_number.required_without'  => 'Please provide a Destination Link, a WhatsApp number, or both.',
        ], [
            'destination_link' => 'Destination Link',
            'whatsapp_number' => 'WhatsApp Number',
            'images' => 'Card Images'
        ]);

        $validated['comments_enabled'] = $request->boolean('comments_enabled');

        // Upload Video if new one selected
        if ($request->hasFile('video_file')) {
            $path = $request->file('video_file')->store('videos', 'public');
            $validated['video_url'] = public_asset('storage/' . $path);
            $validated['media_type'] = Video::MEDIA_TYPE_VIDEO;
        }

        // Handle Card Images update/replacement
        $isImageCard = ($video->isImageCard() || $request->input('media_type') === Video::MEDIA_TYPE_IMAGE);
        if ($isImageCard) {
            $existingIds = $request->input('existing_image_ids', null);
            $hasExistingParam = !is_null($existingIds);
            if (is_string($existingIds)) {
                $existingIds = json_decode($existingIds, true) ?: [];
            }
            if (!is_array($existingIds)) {
                $existingIds = [];
            }
            $existingIds = array_map('intval', array_filter($existingIds));

            $newAttachmentIds = [];
            if ($request->hasFile('images')) {
                $sellerId = $video->seller_id ?: auth()->user()->id;
                foreach ($request->file('images') as $file) {
                    $path = $file->store('image_cards', 'public');
                    $fullUrl = public_asset('storage/' . $path);
                    $media = \App\Models\MediaUpload::create([
                        'user_id'  => $sellerId,
                        'type'     => \App\Models\MediaUpload::TYPE_IMAGE,
                        'url'      => $fullUrl,
                        'rel_path' => $path,
                    ]);
                    $newAttachmentIds[] = $media->id;
                }
            }

            if ($hasExistingParam || !empty($newAttachmentIds)) {
                $baseExisting = $hasExistingParam ? $existingIds : ($video->image_attachment_ids ?: []);
                $combinedIds = array_values(array_unique(array_filter(array_merge($baseExisting, $newAttachmentIds))));

                if (count($combinedIds) > 5) {
                    return back()->withErrors(['images' => 'Image Cards cannot have more than 5 images.'])->withInput();
                }

                if (!empty($combinedIds)) {
                    $validated['image_attachment_ids'] = $combinedIds;
                    $validated['media_type'] = Video::MEDIA_TYPE_IMAGE;

                    $mediaRecords = \App\Models\MediaUpload::whereIn('id', $combinedIds)->get()->keyBy('id');
                    $urls = [];
                    foreach ($combinedIds as $mid) {
                        if (isset($mediaRecords[$mid]) && !empty($mediaRecords[$mid]->url)) {
                            $urls[] = $mediaRecords[$mid]->url;
                        }
                    }
                    $validated['images'] = $urls;

                    if (!$request->hasFile('thumbnail_file') && !empty($urls)) {
                        $validated['thumbnail_url'] = $urls[0];
                        $validated['thumbnail_media_id'] = $combinedIds[0];
                    }
                }
            }
        }

        // Upload Thumbnail if new one selected
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('thumbnails', 'public');
            $validated['thumbnail_url'] = public_asset('storage/' . $path);
        }

        if (auth()->user()->role === 'seller' && isset($validated['status']) && $validated['status'] === 'publish') {            
            if ($video->status !== 'publish') {
                $validated['status'] = 'pending';
            }
        }

        if ($request->has('amazon_asin')) {
            $validated['amazon_asin'] = VideoController::sanitizeAmazonAsin($request->input('amazon_asin'));
        }

        $nullableStrings = ['destination_link', 'whatsapp_number', 'keywords', 'location', 'brags_tag', 'shnoupon_code', 'amazon_asin', 'text_overlay', 'product_reviews_link', 'item_reference'];
        foreach ($nullableStrings as $field) {
            if (array_key_exists($field, $validated) && is_null($validated[$field])) {
                $validated[$field] = '';
            } elseif (!array_key_exists($field, $validated)) {
                // If it wasn't in the request at all, also default to empty string so it doesn't get skipped
                $validated[$field] = '';
            }
        }

        $oldStatus = $video->status;
        $video->update($validated);

        if (isset($validated['status']) && $oldStatus !== $validated['status'] && $video->seller_id && in_array(auth()->user()->role, ['administrator', 'admin'])) {
            $seller = User::find($video->seller_id);
            if ($seller) {
                $itemRef = $video->item_reference ?: 'No Reference';
                // Send push notification
                \App\Services\NotificationService::send(
                    $seller->id,
                    'Video Status Updated',
                    "Your video (Item Ref: {$itemRef}) status has been updated to {$validated['status']}.",
                    [
                        'type' => 'video_status_update',
                        'video_id' => (string) $video->id,
                        'new_status' => $validated['status']
                    ]
                );

                // Send email
                try {
                    $this->setupDynamicMail();
                    \Illuminate\Support\Facades\Mail::raw(
                        "Hello {$seller->name},\n\nYour video (Item Ref: {$itemRef}) status has been updated to {$validated['status']} by an administrator.\n\nThank you.",
                        function ($message) use ($seller) {
                            $message->to($seller->email)
                                    ->subject('Video Status Updated');
                        }
                    );
                } catch (\Exception $e) {
                    // Ignore email failure
                }
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Video updated successfully.'
            ]);
        }

        return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully.');
    }

    public function approve($id)
    {
        $video = Video::findOrFail($id);
        $video->update(['status' => 'publish']);

        return redirect()->route('admin.videos.index')->with('success', 'Video approved successfully.');
    }

    public function reject($id)
    {
        $video = Video::findOrFail($id);
        $video->update(['status' => 'draft']);

        return redirect()->route('admin.videos.index')->with('success', 'Video set to draft status.');
    }

    public function updateStatus(Request $request, $id)
    {
        $video = Video::findOrFail($id);
        if (auth()->user()->role === 'seller' && $video->seller_id !== auth()->user()->id) abort(403);

        $validated = $request->validate([
            'status' => 'required|string|in:pending,publish,draft',
        ]);

        $oldStatus = $video->status;
        $video->update($validated);

        if ($oldStatus !== $validated['status'] && $video->seller_id && in_array(auth()->user()->role, ['administrator', 'admin'])) {
            $seller = User::find($video->seller_id);
            if ($seller) {
                $itemRef = $video->item_reference ?: 'No Reference';
                // Send push notification
                \App\Services\NotificationService::send(
                    $seller->id,
                    'Video Status Updated',
                    "Your video (Item Ref: {$itemRef}) status has been updated to {$validated['status']}.",
                    [
                        'type' => 'video_status_update',
                        'video_id' => (string) $video->id,
                        'new_status' => $validated['status']
                    ]
                );

                // Send email
                try {
                    $this->setupDynamicMail();
                    \Illuminate\Support\Facades\Mail::raw(
                        "Hello {$seller->name},\n\nYour video (Item Ref: {$itemRef}) status has been updated to {$validated['status']} by an administrator.\n\nThank you.",
                        function ($message) use ($seller) {
                            $message->to($seller->email)
                                    ->subject('Video Status Updated');
                        }
                    );
                } catch (\Exception $e) {
                    // Ignore email failure
                }
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Video status updated successfully.'
            ]);
        }

        return redirect()->route('admin.videos.index')->with('success', 'Video status updated successfully.');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        if (auth()->user()->role === 'seller') {
            if ($video->seller_id !== auth()->user()->id) abort(403);
            if (auth()->user()->vendor_subscription_active !== 'active' && auth()->user()->vendor_subscription_active !== 'yes') {
                abort(403, 'Active subscription required to manage videos.');
            }
        }
        $video->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Video deleted successfully.'
            ]);
        }

        return redirect()->route('admin.videos.index')->with('success', 'Video deleted successfully.');
    }

    public function dismissReport($id)
    {
        $report = ContentReport::findOrFail($id);
        $report->update(['status' => 'dismissed']);

        return redirect()->route('admin.videos.index')->with('success', 'Report dismissed.');
    }

    public function resolveReport($id)
    {
        $report = ContentReport::findOrFail($id);

        // Delete the reported model
        if ($report->reportable) {
            $report->reportable->delete();
        }

        $report->update(['status' => 'resolved']);

        return redirect()->route('admin.videos.index')->with('success', 'Reported content removed and report marked as resolved.');
    }

    public function setOnboardingDemo(Request $request, $id)
    {
        if (auth()->user()->role !== 'administrator' && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $video = Video::findOrFail($id);

        $validated = $request->validate([
            'onboarding_order' => 'required|integer|in:0,1,2,3',
        ]);

        $order = (int) $validated['onboarding_order'];

        if ($order > 0) {
            // Remove previous video assigned to this onboarding order step if exists
            Video::where('onboarding_order', $order)
                ->where('id', '!=', $video->id)
                ->update([
                    'is_onboarding_demo' => false,
                    'onboarding_order'   => null,
                ]);

            $video->is_onboarding_demo = true;
            $video->onboarding_order   = $order;
        } else {
            $video->is_onboarding_demo = false;
            $video->onboarding_order   = null;
        }

        $video->save();

        if ($request->wantsJson() || $request->ajax()) {
            $stepLabel = match ($order) {
                1 => 'Step 1 (Scroll)',
                2 => 'Step 2 (Wishlist)',
                3 => 'Step 3 (Basket)',
                default => 'Removed from Onboarding',
            };

            return response()->json([
                'status'  => 'success',
                'message' => 'Onboarding demonstration setting updated: ' . $stepLabel,
                'data'    => [
                    'id'                 => $video->id,
                    'is_onboarding_demo' => $video->is_onboarding_demo,
                    'onboarding_order'   => $video->onboarding_order,
                ]
            ]);
        }

        return redirect()->route('admin.videos.index')->with('success', 'Onboarding demonstration video updated successfully.');
    }

    private function setupDynamicMail()
    {
        $host = \App\Models\Setting::get('mail_host');
        $port = \App\Models\Setting::get('mail_port');
        $username = \App\Models\Setting::get('mail_username');
        $password = \App\Models\Setting::get('mail_password');
        $encryption = \App\Models\Setting::get('mail_encryption');
        $fromAddress = \App\Models\Setting::get('mail_from_address');
        $fromName = \App\Models\Setting::get('mail_from_name');

        if ($host && $username && $password) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => $port,
                'mail.mailers.smtp.username' => $username,
                'mail.mailers.smtp.password' => $password,
                'mail.mailers.smtp.encryption' => $encryption,
                'mail.from.address' => $fromAddress,
                'mail.from.name' => $fromName,
            ]);
            
            \Illuminate\Support\Facades\Mail::purge('smtp');
            \Illuminate\Support\Facades\Mail::forgetInstances();
        }
    }
    
    private function normalizeWhatsAppNumber(\Illuminate\Http\Request $request): void
    {
        $code = trim($request->input('whatsapp_country_code') ?? '');
        $local = trim($request->input('whatsapp_local_number') ?? '');
        $waNum = trim($request->input('whatsapp_number') ?? '');

        if ($local !== '') {
            $code = $code ?: '+44';
            $codeDigits = preg_replace('/[^0-9]/', '', $code);
            $numDigits = preg_replace('/[^0-9]/', '', $local);
            if (!empty($codeDigits) && str_starts_with($numDigits, $codeDigits)) {
                $numDigits = substr($numDigits, strlen($codeDigits));
            }
            $numDigits = ltrim($numDigits, '0');
            if (!empty($numDigits)) {
                $request->merge(['whatsapp_number' => $code . ' ' . $numDigits]);
            } else {
                $request->merge(['whatsapp_number' => '']);
            }
        } elseif ($waNum !== '' && $code !== '') {
            $codeDigits = preg_replace('/[^0-9]/', '', $code);
            $numDigits = preg_replace('/[^0-9]/', '', $waNum);
            if (!empty($codeDigits) && !str_starts_with($numDigits, $codeDigits) && !str_starts_with($waNum, '+')) {
                $numDigits = ltrim($numDigits, '0');
                $request->merge(['whatsapp_number' => $code . ' ' . $numDigits]);
            }
        } elseif ($waNum !== '' && preg_match('/^0[0-9]{8,12}$/', $waNum)) {
            $request->merge(['whatsapp_number' => '+44 ' . ltrim($waNum, '0')]);
        }
    }
}
