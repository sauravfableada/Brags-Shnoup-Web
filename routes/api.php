<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\JwtAuthenticate;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\VendorAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WishlistBasketController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Api\Admin\SubscriptionPackageController;
use App\Http\Controllers\CmsPublicPageController;
use App\Http\Controllers\CustomerApiController;
use App\Http\Controllers\VideoAnalyticsController;
use App\Http\Controllers\AudioController;
use App\Http\Controllers\SellerCommentController;
use App\Http\Controllers\Api\Partner\PartnerApiController;


Route::prefix('wp-json/brags/v1')->group(function () {

    // ──────────────── Public Endpoints ────────────────
    Route::get('customer/videos/filtereds', [VideoController::class, 'filtered']);

    // Stripe Webhooks
    Route::post('stripe', [WebhookController::class, 'stripeWebhook']);
    Route::post('vendor/subscription/stripe-webhook', [WebhookController::class, 'subscriptionStripeWebhook']);
    Route::post('customer/checkout/stripe-webhook', [WebhookController::class, 'checkoutStripeWebhook']);

    // Customer Public Auth & Categories
    Route::post('customer/register', [CustomerAuthController::class, 'register']);
    Route::post('customer/login', [CustomerAuthController::class, 'login']);
    Route::post('customer/login-brags', [CustomerAuthController::class, 'loginWithBrags']);
    Route::post('customer/login-code/request', [CustomerAuthController::class, 'requestLoginCode']);

    Route::post('customer/login-code/verify', [CustomerAuthController::class, 'verifyLoginCode']);
    Route::post('customer/forgot-password', [CustomerAuthController::class, 'forgotPassword']);
    Route::post('customer/social-login', [CustomerAuthController::class, 'socialLogin']);
    Route::get('customer/categories', [CategoryController::class, 'index']);
    Route::post('customer/categories/clear', [CategoryController::class, 'clearUserCategories']);
    Route::get('customer/categories/search', [CategoryController::class, 'search']);
    Route::get('customer/interests', [InterestController::class, 'index']);
    Route::get('app-mode', [CustomerApiController::class, 'getAppMode']);

    // Vendor Public Auth
    Route::post('vendor/register', [VendorAuthController::class, 'register']);
    Route::post('vendor/login', [VendorAuthController::class, 'login']);
    Route::post('vendor/login-code/request', [VendorAuthController::class, 'requestLoginCode']);
    Route::post('vendor/login-code/verify', [VendorAuthController::class, 'verifyLoginCode']);
    Route::post('vendor/forgot-password', [VendorAuthController::class, 'forgotPassword']);
    Route::post('seller/check-username', [VendorAuthController::class, 'checkUsername']);

    // Growth Partner Public Auth
    Route::post('partner/login', [PartnerApiController::class, 'login']);
    Route::get('partner/validate-code', function (\Illuminate\Http\Request $request) {
        $code = trim(strtoupper((string) ($request->input('code') ?: $request->input('ref') ?: $request->input('partner_code') ?: $request->input('referral_code', ''))));
        if (empty($code)) {
            return response()->json([
                'status'  => 'error',
                'valid'   => false,
                'message' => 'Partner code parameter is required.',
            ], 400);
        }
        $partner = \App\Models\GrowthPartner::with('user')
            ->whereRaw('UPPER(partner_code) = ?', [$code])
            ->where('status', 'active')
            ->first();

        if (!$partner) {
            return response()->json([
                'status'  => 'error',
                'valid'   => false,
                'message' => 'Invalid or inactive partner code.',
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'valid'  => true,
            'data'   => [
                'partner_id'   => $partner->id,
                'partner_code' => $partner->partner_code,
                'partner_name' => $partner->user ? $partner->user->name : $partner->partner_code,
            ],
        ], 200);
    });

    // Public Discover Routes
    Route::get('customer/videos', [CustomerApiController::class, 'listVideos']);
    Route::get('customer/videos/search', [VideoController::class, 'search']);
    Route::get('customer/videos/trending', [VideoController::class, 'trending']);
    Route::get('customer/brands', [BrandController::class, 'browseBrands']);
    Route::get('customer/sellers', [BrandController::class, 'browseSellers']);
    Route::get('customer/sellers/list', [BrandController::class, 'browseSellers']);
    Route::get('customer/sellers/{id}', [BrandController::class, 'getBrandSeller']);
    Route::get('customer/categories/{id}', [CustomerApiController::class, 'showCategory']);

    // Audio & Music Routes (Public / Royalty-Free Library)
    Route::get('audio/categories', [AudioController::class, 'getCategories']);
    Route::get('audio/royalty-free', [AudioController::class, 'listRoyaltyFree']);
    Route::get('audio/royalty-free/{id}', [AudioController::class, 'showRoyaltyFree']);




    // Public Contact, FAQs & Chatbot
    Route::get('customer/faqs', [CustomerApiController::class, 'getAllFaqs']);
    Route::get('customer/faqs/list', [CustomerApiController::class, 'getAllFaqs']);
    Route::post('customer/contact', [CustomerApiController::class, 'contactUs']);
    Route::post('customer/chatbot', [CustomerApiController::class, 'chatbot']);
    Route::get('customer/chatbot/list', [CustomerApiController::class, 'chatbotList']);
    Route::get('customer/chatbot/{type}', [CustomerApiController::class, 'chatbotDetail']);
    Route::get('customer/chatbot/{type}/{id}', [CustomerApiController::class, 'chatbotSingleResource']);

    // Direct mappings for chatbot shortcuts
    Route::get('customer/video/{id}', [CustomerApiController::class, 'chatbotSingleResourceVideoDirect']);
    Route::get('customer/seller/{id}', [CustomerApiController::class, 'chatbotSingleResourceSellerDirect']);
    Route::get('customer/order/{id}', [CustomerApiController::class, 'chatbotSingleResourceOrderDirect']);


    // ─── Public Analytics Tracking ───────────────────────────────────────────────
    // Track a video view (guest or authenticated user)
    Route::post('customer/videos/{id}/view', [VideoAnalyticsController::class, 'trackView']);
    // Track a brand/seller profile visit
    Route::post('customer/sellers/{id}/visit', [VideoAnalyticsController::class, 'trackProfileVisit']);
    // Track a click on a destination link in a video
    Route::post('customer/videos/{id}/link-click', [VideoAnalyticsController::class, 'trackLinkClick']);
    // Track a video share
    Route::post('customer/videos/{id}/share', [VideoAnalyticsController::class, 'trackShare']);
    // List approved comments on a published video
    Route::get('customer/videos/{id}/comments', [VideoAnalyticsController::class, 'listComments']);





    // Customer Support Chat History & Chatbot Sessions (Public)
    Route::get('customer/support-chat/conversations', [CustomerApiController::class, 'getSupportChatConversations']);
    Route::get('customer/chatbot/conversations', [CustomerApiController::class, 'getSupportChatConversations']);
    Route::post('customer/support-chat/conversations', [CustomerApiController::class, 'createSupportChatConversation']);
    Route::post('customer/chatbot/conversations', [CustomerApiController::class, 'createSupportChatConversation']);
    Route::get('customer/support-chat/conversations/{id}', [CustomerApiController::class, 'getSupportChatMessages']);
    Route::get('customer/chatbot/conversations/{id}', [CustomerApiController::class, 'getSupportChatMessages']);
    Route::delete('customer/support-chat/conversations/{id}', [CustomerApiController::class, 'deleteSupportChatConversation']);
    Route::delete('customer/chatbot/conversations/{id}', [CustomerApiController::class, 'deleteSupportChatConversation']);

    // ──────────────── Protected Endpoints ────────────────

    Route::middleware([JwtAuthenticate::class])->group(function () {
        
        // Support Ticket / Case Log APIs
        Route::get('support/cases', [\App\Http\Controllers\SupportController::class, 'getAuthCases']);
        Route::get('support/cases/{id}', [\App\Http\Controllers\SupportController::class, 'getAuthCaseDetails']);
        Route::post('support/cases', [\App\Http\Controllers\SupportController::class, 'createAuthCase']);

        // Customer Auth Actions
        Route::post('customer/change-password', [CustomerAuthController::class, 'changePassword']);
        Route::match(['post', 'delete'], 'customer/delete-account', [CustomerAuthController::class, 'deleteAccount']);
        Route::get('customer/profile', [CustomerAuthController::class, 'getProfile']);
        Route::post('customer/profile', [CustomerAuthController::class, 'updateProfile']);
        Route::put('customer/profile', [CustomerAuthController::class, 'updateProfile']);
        Route::post('customer/fcm-token', [CustomerAuthController::class, 'updateFcmToken']);
        Route::post('customer/logout', [CustomerAuthController::class, 'logout']);

        // Customer Interests
        Route::post('customer/interests', [InterestController::class, 'save']);
        Route::get('customer/interests/saved', [InterestController::class, 'getSaved']);
        Route::delete('customer/interests', [InterestController::class, 'delete']);

        // Customer Onboarding APIs
        Route::post('customer/onboarding/complete', [VideoController::class, 'completeOnboarding']);
        Route::get('customer/onboarding/videos', [VideoController::class, 'getOnboardingVideos']);

        // Customer Suggested Videos & Actions
        Route::get('customer/videos/suggested', [VideoController::class, 'suggested']);
        Route::get('customer/videos/filtered', [VideoController::class, 'filtered']);
        Route::get('customer/videos/match', [VideoController::class, 'matchProduct']);
        Route::post('customer/basket/checkout', [WishlistBasketController::class, 'basketCheckout']);
        Route::post('customer/videos/swipe', [VideoController::class, 'swipe']);

        // Customer Wishlist & Basket
        Route::post('customer/wishlist', [WishlistBasketController::class, 'addToWishlist']);
        Route::get('customer/wishlist', [WishlistBasketController::class, 'getWishlist']);
        Route::delete('customer/wishlist', [WishlistBasketController::class, 'removeWishlist']);
        Route::get('customer/basket', [WishlistBasketController::class, 'getBasket']);
        Route::delete('customer/basket', [WishlistBasketController::class, 'removeBasket']);

        // Customer Purchased Items (My SHNOUPs)
        Route::post('customer/purchased-items', [WishlistBasketController::class, 'addPurchasedItem']);
        Route::get('customer/purchased-items', [WishlistBasketController::class, 'getPurchasedItems']);
        Route::delete('customer/purchased-items', [WishlistBasketController::class, 'removePurchasedItem']);

        // Customer Video Analytics Actions (auth)
        Route::post('customer/videos/{id}/claim-shnoupon', [VideoAnalyticsController::class, 'claimShnoupon']);
        Route::post('customer/videos/{id}/comments', [VideoAnalyticsController::class, 'postComment']);
        Route::delete('customer/videos/{id}/comments/{comment_id}', [VideoAnalyticsController::class, 'deleteComment']);
        // Like / Unlike a video — returns is_liked (true/false) + likes_count
        Route::post('customer/videos/{id}/like', [VideoAnalyticsController::class, 'likeVideo']);
        Route::delete('customer/videos/{id}/like', [VideoAnalyticsController::class, 'unlikeVideo']);



        // Customer Brands / Chat
        Route::post('customer/brands/follow', [BrandController::class, 'followChat']);
        Route::post('customer/brands/unfollow', [BrandController::class, 'unfollowChat']);
        Route::get('customer/brands/followed', [BrandController::class, 'getFollowedChat']);

        // Customer Sellers (Saved list)
        Route::post('customer/sellers', [BrandController::class, 'saveSeller']);
        Route::get('customer/sellers/list', [BrandController::class, 'browseSellers']);
        Route::get('customer/sellers', [BrandController::class, 'getSavedSellers']);
        Route::delete('customer/sellers', [BrandController::class, 'deleteSeller']);


        Route::post('customer/chat/send', [BrandController::class, 'sendChatMessage']);
        Route::get('customer/chat/messages', [BrandController::class, 'getChatMessages']);
        Route::get('customer/chat/conversations', [BrandController::class, 'getConversations']);
        Route::post('customer/report', [BrandController::class, 'report']);
        Route::get('customer/brands/{id}', [BrandController::class, 'getBrandProfile']);
        Route::get('customer/brands/{id}/videos', [BrandController::class, 'getBrandVideos']);
        Route::get('customer/brands/{id}/seller', [BrandController::class, 'getBrandSeller']);
        Route::post('customer/brands/{id}/follow', [BrandController::class, 'followBrand']);
        Route::delete('customer/brands/{id}/follow', [BrandController::class, 'unfollowBrand']);
        Route::post('customer/brands/{id}/report', [BrandController::class, 'reportBrand']);
        Route::post('customer/videos/{id}/report', [VideoController::class, 'reportVideo']);
        Route::post('customer/comments/{id}/report', [VideoAnalyticsController::class, 'reportComment']);

        // Customer Discover
        // Removed old placeholder routes

        // Customer Checkout
        Route::get('customer/coupons', [CheckoutController::class, 'listCoupons']);
        Route::post('customer/checkout/create-order', [CheckoutController::class, 'createOrder']);
        Route::post('customer/checkout/create-payment-link', [CheckoutController::class, 'createPaymentLink']);
        Route::post('customer/checkout/verify-payment', [CheckoutController::class, 'verifyPayment']);
        Route::post('customer/checkout/verify-session', [CheckoutController::class, 'verifySession']);
        Route::get('customer/checkout/order/{order_id}', [CheckoutController::class, 'getOrder']);
        Route::get('customer/checkout/order/{order_id}/pdf', [CheckoutController::class, 'downloadInvoicePdf']);
        Route::get('customer/checkout/orders', [CheckoutController::class, 'listOrders']);
        Route::get('customer/checkout/order', [CheckoutController::class, 'listOrders']);
        Route::get('customer/checkout/config', [CheckoutController::class, 'config']);
        Route::post('customer/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon']);
        Route::post('checkout/apply-coupon', [CheckoutController::class, 'applyCoupon']); // Alias for what the app requested
        Route::post('customer/checkout/remove-coupon', [CheckoutController::class, 'removeCoupon']);
        Route::post('checkout/remove-coupon', [CheckoutController::class, 'removeCoupon']);
        Route::delete('customer/checkout/remove-coupon', [CheckoutController::class, 'removeCoupon']);
        Route::delete('checkout/remove-coupon', [CheckoutController::class, 'removeCoupon']);
        Route::post('customer/checkout/shipping-address', [CheckoutController::class, 'saveShippingAddress']);

        // Sellers and Brands browse for logged-in user
        Route::get('customer/brands', [BrandController::class, 'browseBrands']);
        Route::get('customer/sellers/saved', [BrandController::class, 'getSavedSellers']);


        // Customer Membership
        Route::get('customer/membership', [CheckoutController::class, 'getMembership']);
        Route::post('customer/membership/cancel', [CheckoutController::class, 'cancelMembership']);

        // Customer Support Cases & Tickets
        Route::get('customer/support-categories', [SupportController::class, 'getCategories']);
        Route::get('customer/support-cases', [SupportController::class, 'getCustomerTickets']);
        Route::post('customer/support-cases', [SupportController::class, 'createCustomerTicket']);
        Route::get('customer/support-cases/{id}', [SupportController::class, 'getCustomerTicketDetails']);
        Route::post('customer/support-cases/{id}/reply', [SupportController::class, 'customerReplyTicket']);
        Route::get('customer/support-tickets', [SupportController::class, 'getCustomerTickets']);
        Route::post('customer/support-tickets', [SupportController::class, 'createCustomerTicket']);

        // Vendor Actions
        Route::post('vendor/change-password', [VendorAuthController::class, 'changePassword']);
        Route::match(['post', 'delete'], 'vendor/delete-account', [VendorAuthController::class, 'deleteAccount']);
        Route::get('vendor/profile', [VendorAuthController::class, 'getProfile']);
        Route::post('vendor/profile', [VendorAuthController::class, 'updateProfile']);
        Route::put('vendor/profile', [VendorAuthController::class, 'updateProfile']);
        Route::post('vendor/profile/image', [VendorAuthController::class, 'updateProfileImage']);
        Route::post('vendor/device-token', [VendorAuthController::class, 'updateDeviceToken']);
        Route::post('vendor/logout', [VendorAuthController::class, 'logout']);

        // Vendor Dashboard & Analytics
        Route::get('vendor/dashboard', [VendorAuthController::class, 'getDashboard']);
        Route::get('vendor/categories/search', [CategoryController::class, 'search']);
        Route::get('vendor/account-health', [VendorAuthController::class, 'getAccountHealth']);
        Route::get('vendor/analytics', [VendorAuthController::class, 'getAnalytics']);
        Route::get('vendor/payment-history', [VendorAuthController::class, 'getPaymentHistory']);
        
        // Vendor Notifications
        Route::get('vendor/notifications', [VendorAuthController::class, 'getNotifications']);
        Route::post('vendor/notifications/read-all', [VendorAuthController::class, 'markAllNotificationsRead']);
        Route::post('vendor/notifications/{id}/read', [VendorAuthController::class, 'markNotificationRead']);

        // Vendor Video Analytics (new endpoints)
        Route::get('vendor/analytics/overview', [VideoAnalyticsController::class, 'getOverallStats']);
        Route::get('vendor/videos/{id}/stats', [VideoAnalyticsController::class, 'getVideoStats']);
        Route::post('vendor/videos/{id}/comments-toggle', [VideoAnalyticsController::class, 'toggleComments']);
        Route::patch('vendor/videos/{id}/comments-toggle', [VideoAnalyticsController::class, 'toggleComments']);
        // Vendor Brands
        Route::get('vendor/brands', [BrandController::class, 'getVendorBrands']);
        Route::post('vendor/brands/request-existing', [BrandController::class, 'requestExistingBrand']);
        Route::post('vendor/brands/request-new', [BrandController::class, 'requestNewBrand']);

        // Vendor Videos
        Route::post('vendor/videos/upload', [VideoController::class, 'upload']);
        Route::post('vendor/videos/draft', [VideoController::class, 'saveDraft']);
        Route::put('vendor/videos/draft/{id}', [VideoController::class, 'updateDraft']);
        Route::post('vendor/videos/publish', [VideoController::class, 'publish']);
        Route::get('vendor/videos', [VideoController::class, 'getVendorVideos']);
        Route::get('vendor/videos/drafts', [VideoController::class, 'getVendorDrafts']);
        Route::get('vendor/videos/{id}', [VideoController::class, 'getVendorVideo']);
        Route::put('vendor/videos/{id}', [VideoController::class, 'updateVideo']);
        Route::patch('vendor/videos/{id}/edit', [VideoController::class, 'updateUploadedVideo']);
        Route::delete('vendor/videos/{id}', [VideoController::class, 'deleteVideo']);
        Route::get('vendor/videos/{id}/analytics', [VideoController::class, 'getVideoAnalytics']);
        Route::get('vendor/comments', [SellerCommentController::class, 'getComments']);
        Route::post('vendor/comments/{id}/reply', [SellerCommentController::class, 'reply']);
        Route::post('vendor/comments/{id}/report', [SellerCommentController::class, 'report']);
        Route::post('vendor/videos/{id}/comments/{comment_id}/reply', [SellerCommentController::class, 'reply']);
        Route::post('vendor/comments/{id}/report-comment', [SellerCommentController::class, 'report']);
        Route::post('vendor/videos/{id}/shnoupon', [VideoController::class, 'updateShnouponCode']);
        Route::patch('vendor/videos/{id}/shnoupon', [VideoController::class, 'updateShnouponCode']);

        // Vendor Audio & Voiceover Uploads
        Route::post('vendor/audio/upload', [AudioController::class, 'uploadCustomAudio']);
        Route::post('vendor/audio/voiceover', [AudioController::class, 'uploadVoiceover']);

        // Vendor Campaigns
        Route::get('vendor/boost-plans', [CampaignController::class, 'getBoostPlansApi']);
        Route::get('vendor/campaigns/redirect-success', [CampaignController::class, 'redirectSuccess']);
        Route::get('vendor/campaigns/redirect-cancel', [CampaignController::class, 'redirectCancel']);
        Route::match(['get', 'post'], 'vendor/campaigns/verify-session', [CampaignController::class, 'verifySessionApi']);
        Route::get('vendor/campaigns', [CampaignController::class, 'index']);
        Route::post('vendor/campaigns', [CampaignController::class, 'create']);
        Route::get('vendor/campaigns/{id}', [CampaignController::class, 'show']);
        Route::put('vendor/campaigns/{id}', [CampaignController::class, 'update']);
        Route::post('vendor/campaigns/{id}/pause', [CampaignController::class, 'pause']);
        Route::post('vendor/campaigns/{id}/resume', [CampaignController::class, 'resume']);
        Route::delete('vendor/campaigns/{id}', [CampaignController::class, 'delete']);
        Route::post('vendor/campaigns/update', [CampaignController::class, 'bulkUpdate']);

        // Vendor Support Cases & Tickets
        Route::get('vendor/support-categories', [SupportController::class, 'getCategories']);
        Route::get('vendor/support-cases', [SupportController::class, 'getVendorTickets']);
        Route::post('vendor/support-cases', [SupportController::class, 'createVendorTicket']);
        Route::get('vendor/support-cases/{id}', [SupportController::class, 'getVendorTicketDetails']);
        Route::post('vendor/support-cases/{id}/reply', [SupportController::class, 'vendorReplyTicket']);
        Route::get('vendor/support-tickets', [SupportController::class, 'getVendorTickets']);
        Route::post('vendor/support-tickets', [SupportController::class, 'createVendorTicket']);

        // Vendor Subscriptions
        Route::get('vendor/subscription', [SubscriptionController::class, 'getSubscription']);
        Route::get('vendor/subscription/packs', [SubscriptionController::class, 'getPacks']);
        Route::post('vendor/subscription/checkout', [SubscriptionController::class, 'checkout']);
        Route::get('vendor/subscription/verify-session', [SubscriptionController::class, 'verifySession']);
        Route::post('vendor/subscription/verify-receipt', [SubscriptionController::class, 'verifyReceipt']);
        Route::post('vendor/subscription/cancel', [SubscriptionController::class, 'cancel']);
        Route::get('vendor/subscription/history', [SubscriptionController::class, 'history']);
        Route::get('vendor/subscription/invoice/{order_id}', [SubscriptionController::class, 'getInvoice']);
        Route::get('vendor/membership', [SubscriptionController::class, 'getMembership']);
        Route::post('vendor/membership/cancel', [SubscriptionController::class, 'cancelMembership']);

        // Admin Subscriptions
        Route::get('admin/subscription-packages', [SubscriptionPackageController::class, 'index']);
        Route::post('admin/subscription-packages', [SubscriptionPackageController::class, 'store']);
        Route::get('admin/subscription-packages/{id}', [SubscriptionPackageController::class, 'show']);
        Route::put('admin/subscription-packages/{id}', [SubscriptionPackageController::class, 'update']);
        Route::delete('admin/subscription-packages/{id}', [SubscriptionPackageController::class, 'destroy']);
                
        // Growth Partner Portal APIs
        Route::prefix('partner')->group(function () {
            Route::get('dashboard', [PartnerApiController::class, 'dashboard']);
            Route::get('businesses', [PartnerApiController::class, 'businesses']);
            Route::get('commissions', [PartnerApiController::class, 'commissions']);
            Route::get('profile', [PartnerApiController::class, 'profile']);
            Route::get('agreement', [PartnerApiController::class, 'agreement']);
            Route::get('agreement/download', [PartnerApiController::class, 'downloadAgreement']);
            Route::post('logout', [PartnerApiController::class, 'logout']);
        });
    });

    // Public Video Details (placed after protected static routes to avoid route shadowing)
    Route::get('customer/videos/{id}', [VideoController::class, 'show']);
    Route::post('customer/videos/{id}/watch', [VideoController::class, 'watch']);
});


Route::get('cms-pages/{slug}', [CmsPublicPageController::class, 'api']);
