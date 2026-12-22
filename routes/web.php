<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminSellerController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminBrandController;
use App\Http\Controllers\AdminVideoController;
use App\Http\Controllers\AdminSupportController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminDatabaseController;
use App\Http\Controllers\CmsPageController;
use App\Http\Controllers\CmsPublicPageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminSubscriptionPackageController;
use App\Http\Controllers\AdminBoostPlanController;
use App\Http\Controllers\SellerVideoController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AdminPartnerController;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'partner' || $user->hasRole('partner') || $user->growthPartner) {
            return redirect()->route('partner.dashboard');
        }
        return redirect('/dashboard');
    }
    return view('auth.login');
})->name('login');

// Route::get('/register', function () {
Route::get('/register', function (\Illuminate\Http\Request $request) {
    if (auth()->check()) {
        $user = auth()->user();
        // If a growth partner is previewing/testing registration, allow them to view the page directly
        if ($user->role === 'partner' || $user->hasRole('partner') || $user->growthPartner) {
            return view('auth.register');
        }
        // If logged-in admin or seller visits with ref parameter, allow viewing/testing
        if ($request->has('ref') || $request->has('partner_code')) {
            return view('auth.register');
        }
        return redirect('/dashboard');
    }
    return view('auth.register');
})->name('register');

Route::get('/vendor/register', function (\Illuminate\Http\Request $request) {
    $queryString = $request->getQueryString();
    return redirect('/register' . ($queryString ? '?' . $queryString : ''));
});

use App\Http\Controllers\PricingController;
use App\Http\Controllers\VendorAuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/verify-otp', [AuthController::class, 'verifyLoginOtp']);
Route::post('/login/resend-otp', [AuthController::class, 'requestLoginOtp']);
Route::get('/login-otp', [AuthController::class, 'showOtpLoginForm'])->name('login.otp');
Route::post('/login-otp/request', [AuthController::class, 'requestLoginOtp']);
Route::post('/login-otp/verify', [AuthController::class, 'verifyLoginOtp']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/social-login', [AuthController::class, 'socialLogin']);
Route::post('/register', [VendorAuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// Customer Web App Landing & Auth
Route::view('/app', 'customer.landing')->name('customer.landing');
Route::view('/app/search', 'customer.search-wizard')->name('customer.search');
Route::view('/app/categories', 'customer.categories')->name('customer.categories');
Route::view('/app/feed', 'customer.feed')->name('customer.feed');
Route::view('/app/wishlist', 'customer.wishlist')->name('customer.wishlist');
Route::view('/app/basket', 'customer.basket')->name('customer.basket');
Route::view('/app/discover', 'customer.discover')->name('customer.discover');
Route::view('/app/profile', 'customer.profile')->name('customer.profile');
Route::view('/app/purchases', 'customer.purchases')->name('customer.purchases');
Route::view('/app/change-password', 'customer.change-password')->name('customer.change-password');
Route::view('/app/report-seller', 'customer.report-seller')->name('customer.report.seller');
Route::view('/app/support-cases', 'customer.support-cases')->name('customer.support.cases');
Route::view('/app/support-chat', 'customer.support-chat')->name('customer.support.chat');
Route::view('/app/submit-case', 'customer.submit-case')->name('customer.submit.case');
Route::view('/app/followed-brands', 'customer.followed-brands')->name('customer.followed.brands');
Route::view('/app/seller/{id}', 'customer.seller-profile')->name('customer.seller.profile');
Route::view('/customer/login', 'customer.login')->name('customer.login');
Route::view('/customer/register-options', 'customer.register-options')->name('customer.register.options');
Route::view('/customer/register', 'customer.register')->name('customer.register');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::post('/pricing/checkout', [PricingController::class, 'checkout'])->name('pricing.checkout')->middleware('auth');
Route::get('/pricing/success', [PricingController::class, 'success'])->name('pricing.success');
Route::get('/pricing/cancel', [PricingController::class, 'cancel'])->name('pricing.cancel');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('terms-and-conditions');

Route::get('/join', function (\Illuminate\Http\Request $request) {
    $ref = trim(strtoupper((string) ($request->input('ref') ?: $request->input('partner_code', ''))));
    $partner = null;
    if (!empty($ref)) {
        $partner = \App\Models\GrowthPartner::with('user')
            ->whereRaw('UPPER(partner_code) = ?', [$ref])
            ->where('status', 'active')
            ->first();
    }
    return view('pages.join', compact('partner'));
})->name('join');
Route::get('/pages/{slug}', [CmsPublicPageController::class, 'show'])
    ->name('pages.cms.show');

Route::get('/support-api-docs', function () {
    return file_get_contents(base_path('support-api-docs.html'));
});

// Social Share Preview Route
Route::get('/video/{id}', [\App\Http\Controllers\VideoShareController::class, 'show'])->name('video.share');


// Route::any('/share/{any?}', function ($any = null) {
//     require public_path('share/index.php');
//     exit;
// })->where('any', '.*');

Route::get('/share/{id}', [\App\Http\Controllers\VideoShareController::class, 'show'])->name('video.share.alt');

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $user = auth()->user();
    if ($user->role === 'partner' || $user->hasRole('partner') || $user->growthPartner) {
        return redirect()->route('partner.dashboard');
    }
    if ($user->hasRole('administrator') || $user->hasRole('seller') || in_array($user->role, ['administrator', 'seller'])) {
        return app(\App\Http\Controllers\DashboardController::class)->index($request);
    }
    abort(403, 'User does not have the right roles.');
})->middleware('auth')->name('dashboard');


Route::middleware(['auth', 'role:administrator|seller'])->group(function () {
    // Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Shared Admin & Seller Routes
    Route::get('videos', [AdminVideoController::class, 'index'])->name('admin.videos.index');
    Route::get('videos/create', [SellerVideoController::class, 'create'])->name('admin.videos.create');

    // Admin Reports Module
    Route::get('reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::get('reports/{id}', [AdminReportController::class, 'show'])->name('admin.reports.show');
    Route::post('reports/{id}/status', [AdminReportController::class, 'updateStatus'])->name('admin.reports.update-status');
    Route::delete('reports/{id}', [AdminReportController::class, 'destroy'])->name('admin.reports.destroy');
    Route::post('reports/bulk-status', [AdminReportController::class, 'bulkUpdateStatus'])->name('admin.reports.bulk-status');
    Route::get('reports/export/csv', [AdminReportController::class, 'export'])->name('admin.reports.export');
    Route::post('reports/{id}/unpublish', [AdminReportController::class, 'unpublishVideo'])->name('admin.reports.unpublish');
    Route::post('reports/{id}/delete-video', [AdminReportController::class, 'deleteVideo'])->name('admin.reports.delete-video');
    Route::post('reports/{id}/issue-warning', [AdminReportController::class, 'issueWarning'])->name('admin.reports.issue-warning');
    Route::post('reports/{id}/reduce-health', [AdminReportController::class, 'reduceHealth'])->name('admin.reports.reduce-health');
    Route::post('reports/{id}/suspend-seller', [AdminReportController::class, 'suspendSellerFromReport'])->name('admin.reports.suspend-seller');
    Route::post('reports/{id}/ban-seller', [AdminReportController::class, 'banSellerFromReport'])->name('admin.reports.ban-seller');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('admin.analytics.index');

    // Admin Comment Moderation & Reports
    Route::get('comment-reports', [\App\Http\Controllers\AdminCommentReportController::class, 'index'])->name('admin.comment-reports.index');
    Route::delete('comment-reports/{id}', [\App\Http\Controllers\AdminCommentReportController::class, 'destroyComment'])->name('admin.comment-reports.destroy-comment');
    Route::post('comment-reports/{id}/dismiss', [\App\Http\Controllers\AdminCommentReportController::class, 'dismissReport'])->name('admin.comment-reports.dismiss');
});

Route::middleware(['auth', 'role:administrator|seller'])->group(function () {
    Route::resource('sellers', AdminSellerController::class);

    Route::resource('customers', AdminCustomerController::class, ['as' => 'admin']);

    // Admin Coupons
    Route::resource('coupons', AdminCouponController::class, ['as' => 'admin']);
    Route::patch('coupons/{id}/status', [AdminCouponController::class, 'updateStatus'])->name('admin.coupons.update-status');

    // Admin Categories
    Route::resource('categories', AdminCategoryController::class, ['as' => 'admin']);

    // Admin Subscription Packages
    Route::resource('subscription-packages', AdminSubscriptionPackageController::class, ['as' => 'admin']);

    // Admin Brands
    Route::resource('brands', AdminBrandController::class, ['as' => 'admin']);
    Route::post('brands/{id}/approve', [AdminBrandController::class, 'approve'])->name('admin.brands.approve');
    Route::post('brands/{id}/reject', [AdminBrandController::class, 'reject'])->name('admin.brands.reject');
    Route::patch('brands/{id}/status', [AdminBrandController::class, 'updateStatus'])->name('admin.brands.update-status');

    // Admin Video Moderation actions
    // Admin Videos & Moderation reports
    Route::get('videos', [AdminVideoController::class, 'index'])->name('admin.videos.index');
    Route::get('videos/create', [AdminVideoController::class, 'create'])->name('admin.videos.create');
    Route::post('videos', [AdminVideoController::class, 'store'])->name('admin.videos.store');
    Route::get('videos/{id}', [AdminVideoController::class, 'show'])->name('admin.videos.show');
    Route::get('videos/{id}/edit', [AdminVideoController::class, 'edit'])->name('admin.videos.edit');
    Route::put('videos/{id}', [AdminVideoController::class, 'update'])->name('admin.videos.update');
    Route::delete('videos/{id}', [AdminVideoController::class, 'destroy'])->name('admin.videos.destroy');
    Route::patch('videos/{id}/status', [AdminVideoController::class, 'updateStatus'])->name('admin.videos.update-status');
    Route::post('videos/{id}/onboarding-demo', [AdminVideoController::class, 'setOnboardingDemo'])->name('admin.videos.set-onboarding-demo');

    Route::post('videos/upload', [\App\Http\Controllers\VideoController::class, 'upload'])->name('videos.upload');
    Route::post('videos/draft', [\App\Http\Controllers\VideoController::class, 'saveDraft'])->name('videos.draft');
    Route::post('videos/publish', [\App\Http\Controllers\VideoController::class, 'publish'])->name('videos.publish');

    // Help Topics / FAQs Management
    Route::get('support/faqs', [\App\Http\Controllers\AdminSupportFaqController::class, 'index'])->name('admin.support.faqs.index');
    Route::get('support/faqs/create', [\App\Http\Controllers\AdminSupportFaqController::class, 'create'])->name('admin.support.faqs.create');
    Route::post('support/faqs', [\App\Http\Controllers\AdminSupportFaqController::class, 'store'])->name('admin.support.faqs.store');
    Route::get('support/faqs/{id}/edit', [\App\Http\Controllers\AdminSupportFaqController::class, 'edit'])->name('admin.support.faqs.edit')->whereNumber('id');
    Route::put('support/faqs/{id}', [\App\Http\Controllers\AdminSupportFaqController::class, 'update'])->name('admin.support.faqs.update')->whereNumber('id');
    Route::delete('support/faqs/{id}', [\App\Http\Controllers\AdminSupportFaqController::class, 'destroy'])->name('admin.support.faqs.destroy')->whereNumber('id');
    Route::post('support/faqs/{id}/toggle', [\App\Http\Controllers\AdminSupportFaqController::class, 'toggleActive'])->name('admin.support.faqs.toggle')->whereNumber('id');

    // Support Tickets Management
    Route::get('support', [AdminSupportController::class, 'index'])->name('admin.support.index');
    Route::get('support/create', [AdminSupportController::class, 'create'])->name('admin.support.create');
    Route::post('support', [AdminSupportController::class, 'store'])->name('admin.support.store');
    Route::get('support/{id}', [AdminSupportController::class, 'show'])->name('admin.support.show')->whereNumber('id');
    Route::post('support/{id}/reply', [AdminSupportController::class, 'reply'])->name('admin.support.reply')->whereNumber('id');

    // Seller Subscription Module
    Route::get('seller/subscription', [\App\Http\Controllers\SellerSubscriptionController::class, 'index'])->name('seller.subscription.index');
    Route::get('seller/subscription/billing-history', [\App\Http\Controllers\SellerSubscriptionController::class, 'billingHistory'])->name('seller.subscription.billing_history');
    Route::post('seller/subscription/cancel-web', [\App\Http\Controllers\SellerSubscriptionController::class, 'cancel'])->name('seller.subscription.cancel');

    // Subscription Data Routes (AJAX via Web session)
    Route::get('seller/subscription/data', [\App\Http\Controllers\SubscriptionController::class, 'getSubscription']);
    Route::get('seller/subscription/packs', [\App\Http\Controllers\SubscriptionController::class, 'getPacks']);
    Route::post('seller/subscription/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancelMembership']);
    Route::get('seller/subscription/history-data', [\App\Http\Controllers\SubscriptionController::class, 'history']);
    Route::get('seller/subscription/invoice/{id}', [\App\Http\Controllers\SubscriptionController::class, 'getInvoice']);

    // Seller Brands
    Route::get('seller/brands', [\App\Http\Controllers\SellerBrandController::class, 'index'])->name('seller.brands.index');
    Route::get('seller/brands/create', [\App\Http\Controllers\SellerBrandController::class, 'create'])->name('seller.brands.create');
    Route::get('seller/brands/{id}', [\App\Http\Controllers\SellerBrandController::class, 'show'])->name('seller.brands.show');
    Route::post('seller/brands', [\App\Http\Controllers\SellerBrandController::class, 'store'])->name('seller.brands.store');
    Route::get('seller/brands/{id}/edit', [\App\Http\Controllers\SellerBrandController::class, 'edit'])->name('seller.brands.edit');
    Route::put('seller/brands/{id}', [\App\Http\Controllers\SellerBrandController::class, 'update'])->name('seller.brands.update');
    Route::delete('seller/brands/{id}', [\App\Http\Controllers\SellerBrandController::class, 'destroy'])->name('seller.brands.destroy');

    // Seller Campaigns & Boost
    Route::get('campaigns', [\App\Http\Controllers\CampaignController::class, 'webIndex'])->name('seller.campaigns.index');
    Route::get('campaigns/create', [\App\Http\Controllers\CampaignController::class, 'webCreate'])->name('seller.campaigns.create');
    Route::post('campaigns', [\App\Http\Controllers\CampaignController::class, 'webStore'])->name('seller.campaigns.store');
    Route::get('campaigns/{id}/edit', [\App\Http\Controllers\CampaignController::class, 'webEdit'])->name('seller.campaigns.edit');
    Route::put('campaigns/{id}', [\App\Http\Controllers\CampaignController::class, 'webUpdate'])->name('seller.campaigns.update');
    Route::post('campaigns/{id}/toggle-status', [\App\Http\Controllers\CampaignController::class, 'webToggleStatus'])->name('seller.campaigns.toggle-status');
    Route::delete('campaigns/{id}', [\App\Http\Controllers\CampaignController::class, 'webDestroy'])->name('seller.campaigns.destroy');
    Route::get('campaigns/success', [\App\Http\Controllers\CampaignController::class, 'webSuccess'])->name('seller.campaigns.success');
    Route::get('campaigns/cancel', [\App\Http\Controllers\CampaignController::class, 'webCancel'])->name('seller.campaigns.cancel');
    Route::get('campaigns/{id}/invoice', [\App\Http\Controllers\CampaignController::class, 'downloadInvoice'])->name('seller.campaigns.invoice');

    // Seller Account Health & Analytics
    Route::get('seller/health', [\App\Http\Controllers\SellerReportController::class, 'index'])->name('seller.reports.index');
    Route::get('seller/health/data', [\App\Http\Controllers\VendorAuthController::class, 'getAccountHealth']);
    Route::get('seller/analytics/data', [\App\Http\Controllers\VendorAuthController::class, 'getAnalytics']);
    Route::get('seller/videos/{id}/stats', [\App\Http\Controllers\VideoAnalyticsController::class, 'getVideoStats']);
    Route::get('seller/videos/{id}/analytics', [\App\Http\Controllers\VideoAnalyticsController::class, 'showVideoAnalyticsPage'])->name('seller.video.analytics');
    Route::post('seller/videos/{id}/comments/{comment_id}/reply', [\App\Http\Controllers\SellerCommentController::class, 'reply'])->name('seller.videos.comment.reply');
    Route::post('seller/videos/{id}/shnoupon', [\App\Http\Controllers\VideoController::class, 'updateShnouponCode'])->name('seller.videos.shnoupon.update');

    // Seller Comments & Replies
    Route::get('seller/comments', [\App\Http\Controllers\SellerCommentController::class, 'index'])->name('seller.comments.index');
    Route::post('seller/comments/{id}/reply', [\App\Http\Controllers\SellerCommentController::class, 'reply'])->name('seller.comments.reply');
    Route::post('seller/comments/{id}/report', [\App\Http\Controllers\SellerCommentController::class, 'report'])->name('seller.comments.report');

    // Seller Billing History
    Route::get('seller/billing', [\App\Http\Controllers\SellerBillingController::class, 'index'])->name('seller.billing.index');
    Route::get('seller/billing/data', [\App\Http\Controllers\SubscriptionController::class, 'history']);

    // Seller Tickets
    Route::get('seller/tickets/data', [\App\Http\Controllers\SupportController::class, 'getVendorTickets']);
    Route::post('seller/tickets/create', [\App\Http\Controllers\SupportController::class, 'createVendorTicket']);
    Route::get('seller/tickets/{id}/data', [\App\Http\Controllers\SupportController::class, 'getVendorTicketDetails']);
    Route::post('seller/tickets/{id}/reply', [\App\Http\Controllers\SupportController::class, 'vendorReplyTicket']);

    // Seller Ticket History
    Route::get('seller/tickets', [\App\Http\Controllers\SellerTicketController::class, 'index'])->name('seller.tickets.index');
    Route::get('seller/tickets/{id}', [\App\Http\Controllers\SellerTicketController::class, 'show'])->name('seller.tickets.show');

    // Quick Store Brand & Coupon for Video Publisher Modal
    Route::post('quick-store-brand', [\App\Http\Controllers\SellerBrandController::class, 'quickStoreBrand'])->name('brands.quick-store');
    Route::post('quick-store-coupon', [\App\Http\Controllers\AdminCouponController::class, 'quickStoreCoupon'])->name('coupons.quick-store');

    // Shared Brands
    Route::resource('brands', AdminBrandController::class, ['as' => 'admin']);

    // Orders
    Route::get('orders', [\App\Http\Controllers\AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/{id}', [\App\Http\Controllers\AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('orders/{id}/status', [\App\Http\Controllers\AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
});

Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('admin/payments', [\App\Http\Controllers\AdminOrderController::class, 'paymentHistory'])->name('admin.payments.index');
    Route::get('admin/payments/create', [\App\Http\Controllers\AdminOrderController::class, 'createPayment'])->name('admin.payments.create');
    Route::post('admin/payments', [\App\Http\Controllers\AdminOrderController::class, 'storePayment'])->name('admin.payments.store');
    Route::get('admin/payments/{id}/edit', [\App\Http\Controllers\AdminOrderController::class, 'editPayment'])->name('admin.payments.edit');
    Route::put('admin/payments/{id}', [\App\Http\Controllers\AdminOrderController::class, 'updatePayment'])->name('admin.payments.update');
    Route::delete('admin/payments/{id}', [\App\Http\Controllers\AdminOrderController::class, 'destroyPayment'])->name('admin.payments.destroy');
    Route::resource('sellers', AdminSellerController::class);
    Route::patch('sellers/{id}/status', [AdminSellerController::class, 'updateStatus'])->name('admin.sellers.update-status');
    
    // Growth Partners Module
    Route::resource('partners', AdminPartnerController::class, ['as' => 'admin']);
    Route::post('partners/{id}/payout', [AdminPartnerController::class, 'recordPayout'])->name('admin.partners.payout');
    Route::delete('partners/payout/{id}', [AdminPartnerController::class, 'deletePayout'])->name('admin.partners.payout.delete');
    Route::post('partners/reassign-business', [AdminPartnerController::class, 'reassignBusiness'])->name('admin.partners.reassign-business');
    Route::post('partners/{id}/agreement', [AdminPartnerController::class, 'uploadAgreement'])->name('admin.partners.agreement.upload');
    Route::get('partners/{id}/agreement/view', [AdminPartnerController::class, 'viewAgreement'])->name('admin.partners.agreement.view');
    Route::get('partners/{id}/agreement/download', [AdminPartnerController::class, 'downloadAgreement'])->name('admin.partners.agreement.download');
    Route::delete('partners/{id}/agreement', [AdminPartnerController::class, 'deleteAgreement'])->name('admin.partners.agreement.delete');

    Route::resource('customers', AdminCustomerController::class, ['as' => 'admin']);
    Route::resource('categories', AdminCategoryController::class, ['as' => 'admin']);

    // Admin Subscription Packages
    Route::resource('subscription-packages', AdminSubscriptionPackageController::class, ['as' => 'admin']);
    Route::resource('boost-plans', AdminBoostPlanController::class, ['as' => 'admin']);

    // Admin Campaigns & Boost Moderation
    Route::get('admin/campaigns', [\App\Http\Controllers\CampaignController::class, 'adminIndex'])->name('admin.campaigns.index');
    Route::get('admin/campaigns/create', [\App\Http\Controllers\CampaignController::class, 'adminCreate'])->name('admin.campaigns.create');
    Route::post('admin/campaigns', [\App\Http\Controllers\CampaignController::class, 'adminStore'])->name('admin.campaigns.store');
    Route::get('admin/campaigns/success', [\App\Http\Controllers\CampaignController::class, 'adminSuccess'])->name('admin.campaigns.success');
    Route::get('admin/campaigns/cancel', [\App\Http\Controllers\CampaignController::class, 'adminCancel'])->name('admin.campaigns.cancel');
    Route::get('admin/campaigns/{id}/edit', [\App\Http\Controllers\CampaignController::class, 'adminEdit'])->name('admin.campaigns.edit');
    Route::put('admin/campaigns/{id}', [\App\Http\Controllers\CampaignController::class, 'adminUpdate'])->name('admin.campaigns.update');
    Route::post('admin/campaigns/{id}/status', [\App\Http\Controllers\CampaignController::class, 'adminUpdateStatus'])->name('admin.campaigns.update-status');
    Route::get('admin/campaigns/seller-videos/{sellerId}', [\App\Http\Controllers\CampaignController::class, 'getSellerVideos'])->name('admin.campaigns.seller-videos');

    // Admin Brands
    Route::post('brands/{id}/approve', [AdminBrandController::class, 'approve'])->name('admin.brands.approve');
    Route::post('brands/{id}/reject', [AdminBrandController::class, 'reject'])->name('admin.brands.reject');
    Route::patch('brands/{id}/status', [AdminBrandController::class, 'updateStatus'])->name('admin.brands.update-status');

    // Admin Video Moderation actions
    Route::post('videos/{id}/approve', [AdminVideoController::class, 'approve'])->name('admin.videos.approve');
    Route::post('videos/{id}/reject', [AdminVideoController::class, 'reject'])->name('admin.videos.reject');
    Route::post('reports/{id}/dismiss', [AdminVideoController::class, 'dismissReport'])->name('admin.reports.dismiss');
    Route::post('reports/{id}/resolve', [AdminVideoController::class, 'resolveReport'])->name('admin.reports.resolve');



    // DB Test
    Route::get('admin/db-test', [\App\Http\Controllers\Admin\DbTestController::class, 'index'])->name('admin.db-test.index');

    // Database Viewer
    Route::get('admin/database', [AdminDatabaseController::class, 'index'])->name('admin.database.index');
    Route::get('admin/database/export-all', [AdminDatabaseController::class, 'exportDatabase'])->name('admin.database.export-all');
    Route::get('admin/database/{table}', [AdminDatabaseController::class, 'show'])->name('admin.database.show');
    Route::get('admin/database/{table}/export', [AdminDatabaseController::class, 'exportTable'])->name('admin.database.export-table');
    Route::get('admin/database/{table}/create-record', [AdminDatabaseController::class, 'create'])->name('admin.database.create');
    Route::post('admin/database/{table}', [AdminDatabaseController::class, 'store'])->name('admin.database.store');
    Route::get('admin/database/{table}/{id}/edit', [AdminDatabaseController::class, 'edit'])->name('admin.database.edit');
    Route::put('admin/database/{table}/{id}', [AdminDatabaseController::class, 'update'])->name('admin.database.update');
    Route::delete('admin/database/{table}/{id}', [AdminDatabaseController::class, 'destroy'])->name('admin.database.destroy');

    // Admin Settings
    Route::get('settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
    Route::post('settings/clear', [AdminSettingController::class, 'clearTable'])->name('admin.settings.clear');

    // Admin CMS Pages
    Route::get('admin/cms', [CmsPageController::class, 'index'])->name('admin.cms-pages.index');
    Route::get('admin/cms/create', [CmsPageController::class, 'create'])->name('admin.cms-pages.create');
    Route::post('admin/cms', [CmsPageController::class, 'store'])->name('admin.cms-pages.store');
    Route::get('admin/cms/{id}', [CmsPageController::class, 'show'])->name('admin.cms-pages.show');
    Route::get('admin/cms/{id}/edit', [CmsPageController::class, 'edit'])->name('admin.cms-pages.edit');
    Route::put('admin/cms/{id}', [CmsPageController::class, 'update'])->name('admin.cms-pages.update');
    Route::delete('admin/cms/{id}', [CmsPageController::class, 'destroy'])->name('admin.cms-pages.destroy');
    Route::post('admin/cms/{id}/toggle-status', [CmsPageController::class, 'toggleStatus'])->name('admin.cms-pages.toggle-status');
});

Route::get('invoices/{id}', [InvoiceController::class, 'show'])->name('invoice.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications (must be before parameterized routes)
    Route::get('notifications/dropdown', [NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

Route::get('/subscription/success', function (\Illuminate\Http\Request $request) {
    $scheme = $request->input('scheme', 'shnoup');
    $sessionId = $request->input('session_id');
    $deepLink = "{$scheme}://subscription-success?session_id={$sessionId}";
    return view('subscription.success_fallback', compact('deepLink'));
})->name('subscription.success');

Route::get('/subscription/cancel', function (\Illuminate\Http\Request $request) {
    $scheme = $request->input('scheme', 'shnoup');
    $deepLink = "{$scheme}://subscription-cancel";
    return view('subscription.cancel_fallback', compact('deepLink'));
})->name('subscription.cancel');
Route::get('/test-db', function () {
    try {
        DB::connection('brags')->getPdo();
        return "Connected";
    } catch (\Exception $e) {
        dd($e->getMessage());
    }
});

// ──────────────── Growth Partner Dedicated Web Portal ────────────────
use App\Http\Controllers\Partner\PartnerAuthController;
use App\Http\Controllers\Partner\PartnerDashboardController;

Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('login', [PartnerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [PartnerAuthController::class, 'login'])->name('login.submit');
    Route::post('login-otp/request', [PartnerAuthController::class, 'requestOtp'])->name('login.otp.request');
    Route::post('login-otp/verify', [PartnerAuthController::class, 'verifyOtp'])->name('login.otp.verify');
    Route::post('logout', [PartnerAuthController::class, 'logout'])->name('logout');

    Route::middleware([\App\Http\Middleware\EnsureGrowthPartner::class])->group(function () {
        Route::get('dashboard', [PartnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('agreement/view', [PartnerDashboardController::class, 'viewAgreement'])->name('agreement.view');
        Route::get('agreement/download', [PartnerDashboardController::class, 'downloadAgreement'])->name('agreement.download');
    });
});
