<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use App\Models\SupportTicket;
use App\Models\Setting;
use App\Models\SupportFaq;
use App\Models\SupportChatConversation;
use App\Models\SupportChatMessage;

class CustomerApiController extends Controller
{
    /**
     * GET /customer/faqs (Public — Fetch all help topics & FAQs)
     */
    public function getAllFaqs(Request $request)
    {
        $faqs = SupportFaq::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($faq) {
                return [
                    'id'            => $faq->id,
                    'topic_slug'    => $faq->topic_slug,
                    'title'         => $faq->title,
                    'keywords'      => $faq->keywords_array,
                    'reply'         => $faq->reply,
                    'quick_replies' => $faq->quick_replies_array,
                    'sort_order'    => $faq->sort_order,
                ];
            });

        if ($faqs->isEmpty()) {
            $faqs = collect([
                [
                    'id'            => 1,
                    'topic_slug'    => 'how_to_use',
                    'title'         => 'How to use SHNOUP',
                    'keywords'      => ['how to use', 'how shnoup works', 'about shnoup', 'guide'],
                    'reply'         => "SHNOUP is a video discovery platform where you can discover exciting products from top brands and sellers!\n\n- Swipe **left** to add a video item to your Wishlist.\n- Swipe **right** to add it to your Basket.\n\n*Note: Purchases are made directly with the respective brand or seller.*",
                    'quick_replies' => ['Finding deals', 'Browse Brands', 'Contact Support'],
                    'sort_order'    => 1,
                ],
                [
                    'id'            => 2,
                    'topic_slug'    => 'finding_deals',
                    'title'         => 'Finding deals',
                    'keywords'      => ['deal', 'deals', 'discount', 'coupon', 'shnoupon'],
                    'reply'         => "Sellers post exclusive **Shnoupon** discount codes and special offers on their videos!\n\nLook for the 🎟 discount icon on videos to reveal promo codes you can use when purchasing directly from sellers.",
                    'quick_replies' => ['How to use SHNOUP', 'Browse Videos', 'Contact Support'],
                    'sort_order'    => 2,
                ],
                [
                    'id'            => 3,
                    'topic_slug'    => 'reporting_seller',
                    'title'         => 'Reporting a seller',
                    'keywords'      => ['report seller', 'reporting a seller', 'vendor issue'],
                    'reply'         => "We take seller integrity very seriously. If you encounter a seller violating guidelines or acting suspiciously, tap **Contact Support** or email support@shnoup.com with the seller's name so our team can investigate immediately.",
                    'quick_replies' => ['Reporting inappropriate content', 'Contact Support'],
                    'sort_order'    => 3,
                ],
                [
                    'id'            => 4,
                    'topic_slug'    => 'reporting_content',
                    'title'         => 'Reporting inappropriate content',
                    'keywords'      => ['report content', 'inappropriate', 'abuse', 'offensive'],
                    'reply'         => "If you see a video or content that violates community guidelines (offensive, misleading, or inappropriate), please tap **Contact Support** or flag the video. Our team reviews all content reports within 24 hours.",
                    'quick_replies' => ['Reporting a seller', 'Contact Support'],
                    'sort_order'    => 4,
                ],
                [
                    'id'            => 5,
                    'topic_slug'    => 'account_help',
                    'title'         => 'Account help',
                    'keywords'      => ['account', 'login', 'password', 'reset'],
                    'reply'         => "For account help, profile updates, or password resets, visit your profile settings. If you forgot your password, tap **Forgot Password** on the login screen or contact our support team.",
                    'quick_replies' => ['Contact Support', 'How to use SHNOUP'],
                    'sort_order'    => 5,
                ],
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Support FAQs fetched successfully.',
            'count'   => count($faqs),
            'data'    => $faqs
        ], 200);
    }

    /**
     * GET /chatbot/list (Public — Fetch chatbot menu options)
     */
    public function chatbotList(Request $request)
    {
        $dbFaqs = SupportFaq::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        $menu = [];
        if ($dbFaqs->count() > 0) {
            foreach ($dbFaqs as $faq) {
                $menu[] = [
                    'type'  => $faq->topic_slug,
                    'title' => $faq->title
                ];
            }
        } else {
            // Default SHNOUP Help Topics fallback
            $menu = [
                ['type' => 'how_to_use', 'title' => 'How to use SHNOUP'],
                ['type' => 'finding_deals', 'title' => 'Finding deals'],
                ['type' => 'reporting_seller', 'title' => 'Reporting a seller'],
                ['type' => 'reporting_content', 'title' => 'Reporting inappropriate content'],
                ['type' => 'account_help', 'title' => 'Account help'],
            ];
        }

        return response()->json([
            'status'  => true,
            'message' => 'Chatbot menu fetched successfully.',
            'data'    => $menu
        ], 200);
    }

    /**
     * GET /chatbot/{type} (Public/Auth — Fetch chatbot resources by type)
     */
    public function chatbotDetail(Request $request, $type)
    {
        // First check if type exists dynamically in SupportFaq database
        $faq = SupportFaq::where('topic_slug', $type)->where('is_active', true)->first();
        if ($faq) {
            return response()->json([
                'status'  => true,
                'message' => 'Data fetched successfully.',
                'type'    => $type,
                'data'    => [
                    'topic'         => $faq->title,
                    'reply'         => $faq->reply,
                    'description'   => $faq->reply,
                    'quick_replies' => $faq->quick_replies_array,
                ]
            ], 200);
        }

        $supportedTypes = ['how_to_use', 'finding_deals', 'reporting_seller', 'reporting_content', 'account_help', 'brands', 'categories', 'videos', 'seller', 'order'];

        if (!in_array($type, $supportedTypes)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid type. Requested topic or resource type not found.'
            ], 400);
        }

        $userId = 0;
        try {
            $authUser = $request->user();
            if ($authUser) {
                $userId = $authUser->id;
            }
        } catch (\Exception $e) {
        }

        $data = [];

        switch ($type) {
            case 'how_to_use':
                $data = [
                    'topic' => 'How to use SHNOUP',
                    'description' => 'SHNOUP is a video discovery app for discovering products and brands! Swipe left to add items to your Wishlist, swipe right to add them to your Basket. Purchases are completed directly with the respective brand or seller.'
                ];
                break;

            case 'finding_deals':
                $data = [
                    'topic' => 'Finding deals',
                    'description' => 'Sellers post exclusive Shnoupon discount codes and deals directly on their videos. Look for the discount icon on videos to reveal promo codes to use when purchasing from sellers.'
                ];
                break;

            case 'reporting_seller':
                $data = [
                    'topic' => 'Reporting a seller',
                    'description' => 'If you encounter a suspicious seller or policy violation, please contact support or email support@shnoup.com with the seller details.'
                ];
                break;

            case 'reporting_content':
                $data = [
                    'topic' => 'Reporting inappropriate content',
                    'description' => 'If you spot inappropriate, misleading, or abusive content, please flag the video or contact support. Content reports are reviewed within 24 hours.'
                ];
                break;

            case 'account_help':
                $data = [
                    'topic' => 'Account help',
                    'description' => 'For password resets, profile settings, or account management, visit your profile page or use the Forgot Password feature on login.'
                ];
                break;

            case 'brands':
                $data = Brand::where('status', 'publish')->get()->map(fn($b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'slug' => $b->slug,
                    'image_url' => $b->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($b->name))),
                ])->toArray();
                break;

            case 'categories':
                $data = Category::all()->map(fn($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                ])->toArray();
                break;

            case 'videos':
                $videoController = new VideoController();
                $data = Video::where('status', 'publish')->take(20)->get()->map(fn($v) => $videoController->buildVideoDataPublic($v, $userId))->toArray();
                break;

            case 'seller':
                $data = User::whereIn('role', ['seller', 'vendor'])
                    ->where('pw_user_status', 'approved')
                    ->get()
                    ->map(fn($s) => [
                        'id' => $s->id,
                        'name' => $s->name,
                        'store_name' => $s->business_name ?: ($s->dokan_store_name ?: $s->name),
                    ])->toArray();
                break;

            case 'order':
                $data = [
                    'note' => 'Purchases and orders are made directly with individual brands and sellers, not processed directly through SHNOUP. Please contact the seller for order details.'
                ];
                break;
        }

        if (empty($data)) {
            return response()->json([
                'status'  => true,
                'message' => 'No data found.',
                'type'    => $type,
                'data'    => []
            ], 200);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data fetched successfully.',
            'type'    => $type,
            'data'    => $data
        ], 200);
    }


    /**
     * GET /customer/videos (Public — paginated all published videos)
     */

    public function listVideos(Request $request)
    {
        $page       = max(1, intval($request->input('page', 1)));
        $perPage    = max(1, min(50, intval($request->input('per_page', 20))));
        $search     = $request->input('q', $request->input('search', ''));
        $brandId    = intval($request->input('brand_id'));
        $categoryId = intval($request->input('category_id'));
        $sort       = $request->input('sort', 'newest'); // newest | trending | price_asc | price_desc

        $query = Video::where('status', 'publish');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($brandId > 0) {
            $query->where('brand_id', $brandId);
        }

        if ($categoryId > 0) {
            $query->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)
                    ->orWhere('child_category_id', $categoryId);
            });
        }

        // Sorting
        match ($sort) {
            'trending'   => $query->orderBy('views', 'desc'),
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default      => $query->orderBy('id', 'desc'),
        };

        $total      = $query->count();
        $videos     = $query->skip(($page - 1) * $perPage)->take($perPage)->get();
        $userId     = $request->user()?->id ?: 0;

        // Instantiate VideoController dynamically to reuse its buildVideoDataPublic method
        $videoController = new VideoController();

        $data = [];
        foreach ($videos as $video) {
            $data[] = $videoController->buildVideoDataPublic($video, $userId);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Videos retrieved.',
            'data'    => [
                'items'        => $data,
                'total'        => $total,
                'pages'        => (int) ceil($total / $perPage),
                'current_page' => $page,
            ],
        ], 200);
    }

    /**
     * GET /customer/categories/{id}
     */
    public function showCategory(Request $request, $id)
    {
        $category = Category::find(intval($id));

        if (!$category) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Category not found.',
            ], 404);
        }

        // Sub-categories
        $children = Category::where('parent', $category->id)->get()->map(function ($child) {
            return [
                'id'    => $child->id,
                'name'  => $child->name,
                'slug'  => $child->slug,
                'image' => $child->image ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'icon'  => $child->icon  ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
            ];
        });

        // Count published videos and approved brands in this category
        $videoCount = Video::where('status', 'publish')
            ->where(function ($q) use ($category) {
                $q->where('category_id', $category->id)
                    ->orWhere('child_category_id', $category->id);
            })->count();

        $brandIds = Video::where('status', 'publish')
            ->where(function ($q) use ($category) {
                $q->where('category_id', $category->id)
                    ->orWhere('child_category_id', $category->id);
            })
            ->whereNotNull('brand_id')
            ->pluck('brand_id')
            ->unique()
            ->values();

        $brands = Brand::whereIn('id', $brandIds)
            ->where('status', 'publish')
            ->get()
            ->map(fn($b) => [
                'brand_id'   => $b->id,
                'name'       => $b->name,
                'avatar_url' => $b->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($b->name))),
            ]);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'          => $category->id,
                'name'        => $category->name,
                'slug'        => $category->slug,
                'description' => $category->description,
                'image'       => $category->image ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'icon'        => $category->icon  ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'video_count' => $videoCount,
                'brand_count' => $brands->count(),
                'children'    => $children,
                'brands'      => $brands,
            ],
        ], 200);
    }

    /**
     * POST /customer/contact (Public contact us form)
     */
    public function contactUs(Request $request)
    {
        $name    = trim($request->input('name', ''));
        $email   = trim($request->input('email', ''));
        $subject = trim($request->input('subject', 'Contact Us Enquiry'));
        $message = trim($request->input('message', ''));

        if (empty($name) || empty($email) || empty($message)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'name, email, and message are required.',
            ], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_email',
                'message' => 'Please provide a valid email address.',
            ], 422);
        }

        $userId = null;
        try {
            $authUser = $request->user();
            if ($authUser) {
                $userId = $authUser->id;
            }
        } catch (\Exception $e) {
            // no-op
        }

        $ticket = SupportTicket::create([
            'user_id' => $userId,
            'name'    => $name,
            'email'   => $email,
            'phone'   => $request->input('phone', ''),
            'subject' => $subject,
            'message' => $message,
            'status'  => 'Open',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Your message has been sent. We\'ll get back to you shortly.',
            'data'    => [
                'ticket_id'  => $ticket->id,
                'reference'  => 'SHNOUP-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT),
            ],
        ], 201);
    }

    /**
     * POST /customer/chatbot (FAQ bot)
     */
    public function chatbot(Request $request)
    {
        $userMessage = strtolower(trim($request->input('message', '')));

        if (empty($userMessage)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_message',
                'message' => 'Please provide a message.',
            ], 400);
        }

        // Initialize structured data return containers
        $brands = [];
        $categories = [];
        $videos = [];
        $sellers = [];
        $orders = [];

        // Check query matching
        $hasMatchedData = false;

        // Resolve authenticated user ID or passed user_id/sender_id
        $userId = 0;
        try {
            $authUser = $request->user();
            if (!$authUser && auth('api')->check()) {
                $authUser = auth('api')->user();
            }
            if (!$authUser && $request->bearerToken()) {
                $authUser = \App\Services\JwtService::parseToken($request->bearerToken());
            }
            if ($authUser) {
                $userId = $authUser->id;
            }
        } catch (\Exception $e) {
        }

        if (!$userId && $request->filled('user_id')) {
            $userId = intval($request->input('user_id'));
        }
        if (!$userId && $request->filled('sender_id')) {
            $userId = intval($request->input('sender_id'));
        }

        if (str_contains($userMessage, 'brand')) {
            $hasMatchedData = true;
            $brands = Brand::where('status', 'publish')->get()->map(fn($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'slug' => $b->slug,
                'description' => $b->description,
                'image_url' => $b->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($b->name))),
            ]);
        }

        if (str_contains($userMessage, 'categor')) {
            $hasMatchedData = true;
            $categories = Category::all()->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'parent' => $c->parent,
            ]);
        }

        if (str_contains($userMessage, 'video')) {
            $hasMatchedData = true;
            $videoController = new VideoController();
            $videos = Video::where('status', 'publish')->take(10)->get()->map(fn($v) => $videoController->buildVideoDataPublic($v, $userId));
        }

        if (str_contains($userMessage, 'seller')) {
            $hasMatchedData = true;
            $sellers = User::whereIn('role', ['seller', 'vendor'])
                ->where('pw_user_status', 'approved')
                ->get()
                ->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'email' => $s->email,
                    'store_name' => $s->business_name ?: ($s->dokan_store_name ?: $s->name),
                ]);
        }

        if (str_contains($userMessage, 'order')) {
            $hasMatchedData = true;
            if ($userId > 0) {
                $orders = \App\Models\Order::where('user_id', $userId)->orderBy('id', 'desc')->get();
            }
        }

        $reply = null;
        $quickReplies = [];

        // 1. Try matching against dynamic database SupportFaqs
        $dbFaqs = SupportFaq::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        if ($dbFaqs->count() > 0) {
            foreach ($dbFaqs as $fItem) {
                $kwList = $fItem->keywords_array;
                foreach ($kwList as $kw) {
                    if (!empty($kw) && str_contains($userMessage, strtolower($kw))) {
                        $reply        = $fItem->reply;
                        $quickReplies = $fItem->quick_replies_array;
                        break 2;
                    }
                }
            }
        }

        // 2. Fallback to hardcoded knowledge base if no DB match found
        if (!$reply) {
            $faqs = [
                [
                    'keywords' => ['how to use', 'how shnoup works', 'about shnoup', 'what is shnoup', 'how it works', 'guide', 'tutorial', 'use shnoup'],
                    'reply'    => "SHNOUP is a video discovery platform where you can discover exciting products from top brands and sellers!\n\n- Swipe **left** to add a video item to your Wishlist.\n- Swipe **right** to add it to your Basket.\n\n*Note: Purchases are made directly with the respective brand or seller.*",
                    'quick_replies' => ['Finding deals', 'Browse Brands', 'Contact Support']
                ],
                [
                    'keywords' => ['deal', 'deals', 'finding deals', 'discount', 'coupon', 'promo', 'offer', 'shnoupon', 'bargain'],
                    'reply'    => "Sellers post exclusive **Shnoupon** discount codes and special offers on their videos!\n\nLook for the 🎟 discount icon on videos to reveal promo codes you can use when purchasing directly from sellers.",
                    'quick_replies' => ['How to use SHNOUP', 'Browse Videos', 'Contact Support']
                ],
                [
                    'keywords' => ['report seller', 'reporting a seller', 'report vendor', 'fake seller', 'fraud seller', 'seller issue', 'bad seller', 'vendor issue'],
                    'reply'    => "We take seller integrity very seriously. If you encounter a seller violating guidelines or acting suspiciously, tap **Contact Support** or email support@shnoup.com with the seller's name so our team can investigate immediately.",
                    'quick_replies' => ['Reporting inappropriate content', 'Contact Support']
                ],
                [
                    'keywords' => ['report content', 'reporting inappropriate content', 'inappropriate', 'abuse', 'offensive', 'fake video', 'flag video', 'report video', 'bad content'],
                    'reply'    => "If you see a video or content that violates community guidelines (offensive, misleading, or inappropriate), please tap **Contact Support** or flag the video. Our team reviews all content reports within 24 hours.",
                    'quick_replies' => ['Reporting a seller', 'Contact Support']
                ],
                [
                    'keywords' => ['account', 'account help', 'login', 'sign in', 'password', 'forgot password', 'reset', 'profile', 'email change'],
                    'reply'    => "For account help, profile updates, or password resets, visit your profile settings. If you forgot your password, tap **Forgot Password** on the login screen or contact our support team.",
                    'quick_replies' => ['Contact Support', 'How to use SHNOUP']
                ],
                [
                    'keywords' => ['order', 'orders', 'track', 'tracking', 'where is my order', 'delivery', 'shipping', 'ship', 'return', 'refund', 'cancel order'],
                    'reply'    => "Purchases and orders are made directly with individual brands and sellers, not processed directly through SHNOUP.\n\nFor order status, tracking, shipping times, or returns, please reach out directly to the brand or seller where you completed your purchase.",
                    'quick_replies' => ['How to use SHNOUP', 'Reporting a seller', 'Contact Support']
                ],
                [
                    'keywords' => ['payment', 'pay', 'stripe', 'credit card', 'debit', 'checkout'],
                    'reply'    => "SHNOUP helps you discover products and save items to your Basket. Final payments and checkouts are handled directly by the individual seller or brand.",
                    'quick_replies' => ['Finding deals', 'Contact Support']
                ],
                [
                    'keywords' => ['brand', 'shop', 'store'],
                    'reply'    => "Here is the list of approved brands on SHNOUP. You can follow your favourite brands to get their latest videos and offers in your feed.",
                    'quick_replies' => ['Finding deals', 'Contact Support']
                ],
                [
                    'keywords' => ['seller', 'vendor'],
                    'reply'    => "Here is the list of registered sellers on SHNOUP.",
                    'quick_replies' => ['Reporting a seller', 'Contact Support']
                ],
                [
                    'keywords' => ['video', 'shnoup', 'swipe', 'watch', 'content'],
                    'reply'    => "Explore video SHNOUPs! Swipe **left** to save a video to your Wishlist, or swipe **right** to add it to your Basket.",
                    'quick_replies' => ['How to use SHNOUP', 'Finding deals']
                ],
                [
                    'keywords' => ['category', 'categories'],
                    'reply'    => "Here is the list of available categories.",
                    'quick_replies' => ['Browse Categories', 'Finding deals']
                ],
                [
                    'keywords' => ['wishlist', 'saved', 'favourite', 'favorite'],
                    'reply'    => "Your **Wishlist** stores items you swiped left on. Go to your profile → Wishlist to view and manage saved items.",
                    'quick_replies' => ['View Wishlist', 'Contact Support']
                ],
                [
                    'keywords' => ['basket', 'cart', 'bag'],
                    'reply'    => "Your **Basket** contains items you swiped right on. Go to your profile → Basket to review saved items.",
                    'quick_replies' => ['View Basket', 'How to use SHNOUP']
                ],
                [
                    'keywords' => ['create support ticket', 'create ticket', 'submit ticket', 'open ticket', 'new ticket'],
                    'reply'    => "To submit a support ticket to our team, please choose a category (Account, Technical Issue, Business/Seller, SHNOUP Video, Basket/Wishlist, Report a Problem, Other) and enter your subject and description.\n\nYour support ticket will be submitted successfully and our support team will get back to you as soon as possible.",
                    'quick_replies' => ['Contact Support', 'How to use SHNOUP'],
                    'action' => 'open_create_ticket_form',
                ],
                [
                    'keywords' => ['contact', 'help', 'support', 'human', 'agent', 'talk'],
                    'reply'    => "You can reach our support team by:\n- **Email:** " . (\App\Models\Setting::get('site_email', 'support@shnoup.com')) . "\n- **Phone:** " . (\App\Models\Setting::get('invoice_company_phone', '+91 98765 43210')) . "\n\nOr submit a support ticket and we'll assist you promptly.",
                    'quick_replies' => ['Create Support Ticket', 'How to use SHNOUP']
                ],
                [
                    'keywords' => ['hi', 'hello', 'hey', 'greet', 'good morning', 'good evening'],
                    'reply'    => "Hello! 👋 Welcome to **SHNOUP Assistant**. How can I help you today?\n\nYou can ask me about:\n- How to use SHNOUP\n- Finding deals\n- Reporting a seller\n- Reporting inappropriate content\n- Account help",
                    'quick_replies' => ['How to use SHNOUP', 'Finding deals', 'Account help', 'Contact Support']
                ],
            ];

            foreach ($faqs as $faq) {
                foreach ($faq['keywords'] as $keyword) {
                    if (str_contains($userMessage, $keyword)) {
                        $reply        = $faq['reply'];
                        $quickReplies = $faq['quick_replies'] ?? [];
                        break 2;
                    }
                }
            }
        }

        if (!$reply) {
            if ($hasMatchedData) {
                $reply = "Here are the matching resources you requested:";
            } else {
                $reply = "I'm sorry, I didn't quite understand that. 🤔\n\nYou can ask me about:\n- **How to use SHNOUP**\n- **Finding deals**\n- **Reporting a seller**\n- **Reporting inappropriate content**\n- **Account help**\n\nOr tap **Contact Support** to speak with our team.";
            }
            $quickReplies = ['How to use SHNOUP', 'Finding deals', 'Account help', 'Contact Support'];
        }

        // Persist support chat history
        $conversationId = $request->input('conversation_id');
        $conversation = null;

        if ($conversationId) {
            $conversation = SupportChatConversation::find(intval($conversationId));
        }

        if ($conversation) {
            if (!$userId && $conversation->user_id) {
                $userId = $conversation->user_id;
            }
        } else {
            if ($userId > 0) {
                $conversation = SupportChatConversation::where('user_id', $userId)
                    ->orderBy('updated_at', 'desc')
                    ->first();
            }

            if (!$conversation) {
                if (!$userId) {
                    $firstUser = User::first();
                    $userId = $firstUser ? $firstUser->id : 1;
                }

                $rawMsg = $request->input('message', 'Support Chat');
                $titleSnippet = \Illuminate\Support\Str::limit(trim($rawMsg), 40, '...');
                $conversation = SupportChatConversation::create([
                    'user_id' => $userId,
                    'title'   => ucfirst($titleSnippet ?: 'Support Chat'),
                    'status'  => 'active',
                ]);
            }
        }

        if ($conversation) {
            // Save user message log
            SupportChatMessage::create([
                'conversation_id' => $conversation->id,
                'sender'          => 'user',
                'sender_id'       => $userId ?: null,
                'message'         => $request->input('message'),
            ]);

            // Save bot message log
            SupportChatMessage::create([
                'conversation_id' => $conversation->id,
                'sender'          => 'bot',
                'sender_id'       => null,
                'message'         => $reply,
                'payload'         => [
                    'quick_replies' => $quickReplies,
                    'brands'        => $brands,
                    'categories'    => $categories,
                    'videos'        => $videos,
                    'sellers'       => $sellers,
                    'orders'        => $orders,
                ],
            ]);

            $conversation->touch();
        }

        return response()->json([
            'status'       => 'success',
            'data'         => [
                'conversation_id' => $conversation ? $conversation->id : null,
                'user_message'    => $request->input('message'),
                'reply'           => $reply,
                'quick_replies'   => $quickReplies,
                'bot_name'        => 'SHNOUP Assistant',
                'timestamp'       => now()->toIso8601String(),
                'brands'          => $brands,
                'categories'      => $categories,
                'videos'          => $videos,
                'sellers'         => $sellers,
                'orders'          => $orders,
            ],
        ], 200);
    }

    /**
     * GET /customer/support-chat/conversations (or /customer/chatbot/conversations)
     * List all previous support chat conversations for the authenticated user (ChatGPT style)
     */
    public function getSupportChatConversations(Request $request)
    {
        $user = $request->user();
        if (!$user && auth('api')->check()) {
            $user = auth('api')->user();
        }
        if (!$user && $request->bearerToken()) {
            $user = \App\Services\JwtService::parseToken($request->bearerToken());
        }
        if (!$user && $request->filled('user_id')) {
            $user = User::find(intval($request->input('user_id')));
        }
        $deviceId = $request->input('device_id');
        
        if (!$user && !$deviceId) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated or missing device_id.'
            ], 401);
        }

        $query = SupportChatConversation::with('latestMessage');
        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('device_id', $deviceId);
        }

        $conversations = $query->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($c) {
                $lastMsg = $c->latestMessage;
                return [
                    'id'           => $c->id,
                    'title'        => $c->title,
                    'status'       => $c->status,
                    'last_message' => $lastMsg ? $lastMsg->message : '',
                    'last_sender'  => $lastMsg ? $lastMsg->sender : '',
                    'last_sent_at' => $lastMsg ? $lastMsg->created_at->format('Y-m-d H:i:s') : $c->updated_at->format('Y-m-d H:i:s'),
                    'created_at'   => $c->created_at->format('Y-m-d H:i:s'),
                    'updated_at'   => $c->updated_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status'  => 'success',
            'message' => 'Support chat conversations retrieved successfully.',
            'data'    => $conversations,
        ], 200);
    }

    /**
     * GET /customer/support-chat/conversations/{id} (or /customer/chatbot/conversations/{id})
     * Retrieve complete chat message history for a specific support chat session
     */
    public function getSupportChatMessages(Request $request, $id)
    {
        $user = $request->user();
        if (!$user && auth('api')->check()) {
            $user = auth('api')->user();
        }
        if (!$user && $request->bearerToken()) {
            $user = \App\Services\JwtService::parseToken($request->bearerToken());
        }
        if (!$user && $request->filled('user_id')) {
            $user = User::find(intval($request->input('user_id')));
        }

        $deviceId = $request->input('device_id');

        $conversation = SupportChatConversation::where('id', intval($id));
        if ($user) {
            $conversation->where('user_id', $user->id);
        } elseif ($deviceId) {
            $conversation->where('device_id', $deviceId);
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated or missing device_id.'
            ], 401);
        }
        $conversation = $conversation->first();

        if (!$conversation) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'not_found',
                'message' => 'Support chat conversation not found.',
            ], 404);
        }

        $messages = SupportChatMessage::where('conversation_id', $conversation->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id'         => $msg->id,
                    'sender'     => $msg->sender,
                    'sender_id'  => $msg->sender_id,
                    'message'    => $msg->message,
                    'payload'    => $msg->payload,
                    'created_at' => $msg->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status'  => 'success',
            'message' => 'Support chat messages retrieved successfully.',
            'data'    => [
                'conversation_id' => $conversation->id,
                'title'           => $conversation->title,
                'status'          => $conversation->status,
                'created_at'      => $conversation->created_at->format('Y-m-d H:i:s'),
                'messages'        => $messages,
            ],
        ], 200);
    }

    /**
     * POST /customer/support-chat/conversations (or /customer/chatbot/conversations)
     * Create a new support chat conversation session
     */
    public function createSupportChatConversation(Request $request)
    {
        $user = $request->user();
        if (!$user && auth('api')->check()) {
            $user = auth('api')->user();
        }
        if (!$user && $request->bearerToken()) {
            $user = \App\Services\JwtService::parseToken($request->bearerToken());
        }
        if (!$user && $request->filled('user_id')) {
            $user = User::find(intval($request->input('user_id')));
        }
        
        $deviceId = $request->input('device_id');

        if (!$user && !$deviceId) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated or missing device_id.'
            ], 401);
        }

        $title = $request->input('title', 'New Support Chat');

        $conversation = SupportChatConversation::create([
            'user_id'   => $user ? $user->id : null,
            'device_id' => $deviceId,
            'title'     => $title,
            'status'  => 'active',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Support chat conversation created.',
            'data'    => [
                'conversation_id' => $conversation->id,
                'title'           => $conversation->title,
                'status'          => $conversation->status,
                'created_at'      => $conversation->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * DELETE /customer/support-chat/conversations/{id} (or /customer/chatbot/conversations/{id})
     * Delete/clear a support chat conversation session
     */
    public function deleteSupportChatConversation(Request $request, $id)
    {
        $user = $request->user();
        if (!$user && auth('api')->check()) {
            $user = auth('api')->user();
        }
        if (!$user && $request->bearerToken()) {
            $user = \App\Services\JwtService::parseToken($request->bearerToken());
        }
        if (!$user && $request->filled('user_id')) {
            $user = User::find(intval($request->input('user_id')));
        }
        
        $deviceId = $request->input('device_id');

        if (!$user && !$deviceId) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated or missing device_id.'
            ], 401);
        }

        $query = SupportChatConversation::where('id', intval($id));
        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('device_id', $deviceId);
        }
        
        $conversation = $query->first();

        if (!$conversation) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'not_found',
                'message' => 'Support chat conversation not found.',
            ], 404);
        }

        $conversation->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Support chat conversation deleted successfully.'
        ], 200);
    }

    /**
     * GET /chatbot/{type}/{id} (Public/Auth — Fetch single chatbot resource detail)
     */
    public function chatbotSingleResource(Request $request, $type, $id)
    {
        $supportedTypes = ['brands', 'categories', 'videos', 'seller', 'order'];

        if (!in_array($type, $supportedTypes)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid type. Supported types are: brands, categories, videos, seller, order.'
            ], 400);
        }

        $userId = 0;
        try {
            $authUser = $request->user();
            if ($authUser) {
                $userId = $authUser->id;
            }
        } catch (\Exception $e) {
        }

        $targetId = intval($id);
        $resource = null;

        switch ($type) {
            case 'brands':
                $brand = Brand::where('id', $targetId)->where('status', 'publish')->first();
                if ($brand) {
                    $resource = [
                        'id' => $brand->id,
                        'name' => $brand->name,
                        'slug' => $brand->slug,
                        'description' => $brand->description,
                        'image_url' => $brand->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($brand->name))),
                    ];
                }
                break;

            case 'categories':
                $category = Category::find($targetId);
                if ($category) {
                    $resource = [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'parent' => $category->parent,
                    ];
                }
                break;

            case 'videos':
                $video = Video::where('id', $targetId)->where('status', 'publish')->first();
                if ($video) {
                    $videoController = new VideoController();
                    $resource = $videoController->buildVideoDataPublic($video, $userId);
                }
                break;

            case 'seller':
                $s = User::where('id', $targetId)
                    ->whereIn('role', ['seller', 'vendor'])
                    ->where('pw_user_status', 'approved')
                    ->first();
                if ($s) {
                    $resource = [
                        'id' => $s->id,
                        'name' => $s->name,
                        'email' => $s->email,
                        'store_name' => $s->business_name ?: ($s->dokan_store_name ?: $s->name),
                    ];
                }
                break;

            case 'order':
                if ($userId > 0) {
                    $o = \App\Models\Order::where('id', $targetId)->where('user_id', $userId)->first();
                    if ($o) {
                        $itemsData = [];
                        foreach ($o->items as $item) {
                            $itemsData[] = [
                                'product_id' => $item->product_id,
                                'name'       => 'Product #' . $item->product_id,
                                'quantity'   => $item->quantity,
                                'price'      => $item->price,
                            ];
                        }
                        $resource = [
                            'id' => $o->id,
                            'status' => $o->status,
                            'total' => $o->total,
                            'currency' => $o->currency,
                            'created_at' => $o->created_at->toIso8601String(),
                            'items' => $itemsData,
                        ];
                    }
                } else {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Authentication required to fetch orders.'
                    ], 401);
                }
                break;
        }

        if (!$resource) {
            return response()->json([
                'status'  => false,
                'message' => 'No data found.',
                'type'    => $type,
                'id'      => $targetId
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data fetched successfully.',
            'type'    => $type,
            'data'    => $resource
        ], 200);
    }

    public function chatbotSingleResourceVideoDirect(Request $request, $id)
    {
        return $this->chatbotSingleResource($request, 'videos', $id);
    }

    public function chatbotSingleResourceSellerDirect(Request $request, $id)
    {
        return $this->chatbotSingleResource($request, 'seller', $id);
    }

    public function chatbotSingleResourceOrderDirect(Request $request, $id)
    {
        return $this->chatbotSingleResource($request, 'order', $id);
    }

    /**
     * GET /app-mode (Public — Get App mode: live or test)
     */
    public function getAppMode(Request $request)
    {
        $appMode = Setting::get('app_mode', 'live');
        return response()->json([
            'status'  => true,
            'message' => 'App mode retrieved successfully.',
            'data'    => [
                'app_mode' => $appMode,
                'is_live'  => $appMode === 'live'
            ]
        ], 200);
    }
}
