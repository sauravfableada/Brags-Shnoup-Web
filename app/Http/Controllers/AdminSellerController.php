<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminSellerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'seller');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('dokan_store_name', 'like', "%{$search}%")
                  ->orWhere('dokan_custom_business_name', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('pw_user_status', $request->input('status'));
        }
        if ($request->filled('seller_status')) {
            $query->where('seller_status', $request->input('seller_status'));
        }
        if ($request->filled('subscription_status')) {
            $subStatus = $request->input('subscription_status');
            if ($subStatus === 'active') {
                $query->whereIn('vendor_subscription_active', ['active', 'yes']);
            } elseif ($subStatus === 'cancelled') {
                $query->where('vendor_subscription_active', 'cancelled');
            } else {
                $query->where(function($q) {
                    $q->whereNotIn('vendor_subscription_active', ['active', 'yes', 'cancelled'])
                      ->orWhereNull('vendor_subscription_active');
                });
            }
        }

        // Sorting
        if ($request->ajax() && $request->has('sort')) {
    session(['seller_sort' => $request->sort]);
}
        $sort = $request->input('sort', 'created_at_desc');
        if ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $query->orderBy('name', 'desc');
        } else {
            // Default: sort by created_at descending
            $query->orderBy('created_at', 'desc');
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.sellers.index', compact('users'));
    }

    public function create()
    {
        return view('admin.sellers.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'role' => 'required|string|in:seller',
            'phone' => 'nullable|string|max:20',
            'billing_phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'pw_user_status' => 'required|string|in:pending,approved',
            'registration_stage' => 'integer',
        ];

        // Conditional validation for seller
        if ($request->input('role') === 'seller') {
            $rules = array_merge($rules, [
                'seller_status' => 'required|string|in:pending_verification,approved,rejected,suspended',
                'suspension_reason' => 'nullable|string|max:1000',
                'dokan_enable_selling' => 'required|string|in:yes,no',
                'dokan_custom_account_type' => 'nullable|string|max:100',
                'dokan_custom_business_name' => 'nullable|string|max:255',
                'dokan_custom_business_type' => 'nullable|string|max:100',
                'dokan_custom_tax_id' => 'nullable|string|max:100',
                'uk_only_shipping' => 'required|string|in:yes,no',
                'dokan_store_name' => 'nullable|string|max:255',
                'dokan_custom_business_registration_proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,avif,bmp|max:51200',
                'dokan_custom_brand_ownership_proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,avif,bmp|max:51200',
                'dokan_custom_selling_branded_products' => 'nullable|string|max:10',
                'dokan_custom_brands_to_sell' => 'nullable|string|max:255',
                'brand_ownership_tc_agree' => 'nullable|string|in:yes,no',
                'tc_agree' => 'nullable|string|in:yes,no',
            ]);
        }

        $validated = $request->validate($rules);

        // Hash password
        $validated['password'] = Hash::make($validated['password']);

        // Handle Categories array
        if ($request->has('dokan_custom_product_categories')) {
            $validated['dokan_custom_product_categories'] = $request->input('dokan_custom_product_categories');
        }

        // Handle File Uploads
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        if ($request->hasFile('dokan_custom_business_registration_proof_file')) {
            $path = $request->file('dokan_custom_business_registration_proof_file')->store('proofs', 'public');
            $validated['dokan_custom_business_registration_proof'] = $path;
        }
        if ($request->hasFile('dokan_custom_brand_ownership_proof_file')) {
            $path = $request->file('dokan_custom_brand_ownership_proof_file')->store('proofs', 'public');
            $validated['dokan_custom_brand_ownership_proof'] = [$path];
        }

        if (isset($validated['seller_status']) && $validated['seller_status'] === 'suspended') {
            $validated['pw_user_status'] = 'suspended';
        }

        $createdUser = User::create($validated);
        try {
            $createdUser->assignRole('seller');
        } catch (\Throwable $e) {}

        if ($createdUser->seller_status === 'suspended') {
            $this->sendSuspensionNotification($createdUser, $createdUser->suspension_reason ?: '');
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Seller created successfully.',
                'redirect' => route('sellers.index')
            ]);
        }

        return redirect()->route('sellers.index')->with('success', 'Seller created successfully.');
    }

    public function show($id)
    {
        // $user = User::where('role', 'seller')->findOrFail($id);
        $user = User::with('referredByPartner.user')->where('role', 'seller')->findOrFail($id);
        return view('admin.sellers.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::where('role', 'seller')->findOrFail($id);
        $packages = \App\Models\SubscriptionPackage::all();
        // return view('admin.sellers.edit', compact('user', 'packages'));
        $partners = \App\Models\GrowthPartner::with('user')->orderBy('partner_code')->get();
        return view('admin.sellers.edit', compact('user', 'packages', 'partners'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role', 'seller')->findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'password_confirmation' => 'required_with:password',
            'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'role' => 'required|string|in:seller',
            'phone' => 'nullable|string|max:20',
            'billing_phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'pw_user_status' => 'required|string|in:pending,approved,suspended',
            'registration_stage' => 'integer',
        ];

        // Conditional validation for seller
        if ($request->input('role') === 'seller') {
            $rules = array_merge($rules, [
                'seller_status' => 'required|string|in:pending_verification,approved,rejected,suspended',
                'suspension_reason' => 'nullable|string|max:1000',
                'dokan_enable_selling' => 'required|string|in:yes,no',
                'dokan_custom_account_type' => 'nullable|string|max:100',
                'dokan_custom_business_name' => 'nullable|string|max:255',
                'dokan_custom_business_type' => 'nullable|string|max:100',
                'dokan_custom_tax_id' => 'nullable|string|max:100',
                'uk_only_shipping' => 'required|string|in:yes,no',
                'dokan_store_name' => 'nullable|string|max:255',
                'dokan_custom_business_registration_proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,avif,bmp|max:51200',
                'dokan_custom_brand_ownership_proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,avif,bmp|max:51200',
                'dokan_custom_selling_branded_products' => 'nullable|string|max:10',
                'dokan_custom_brands_to_sell' => 'nullable|string|max:255',
                'brand_ownership_tc_agree' => 'nullable|string|in:yes,no',
                'tc_agree' => 'nullable|string|in:yes,no',
                'referred_by_partner_id' => 'nullable|exists:growth_partners,id',
            ]);
        }

        $validated = $request->validate($rules);

        // Hash password if set
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Handle Categories array
        if ($request->input('role') === 'seller') {
            $validated['dokan_custom_product_categories'] = $request->input('dokan_custom_product_categories', []);
        } else {
            $validated['dokan_custom_product_categories'] = null;
        }

        // Handle File Uploads
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        if ($request->hasFile('dokan_custom_business_registration_proof_file')) {
            $path = $request->file('dokan_custom_business_registration_proof_file')->store('proofs', 'public');
            $validated['dokan_custom_business_registration_proof'] = $path;
        }
        if ($request->hasFile('dokan_custom_brand_ownership_proof_file')) {
            $path = $request->file('dokan_custom_brand_ownership_proof_file')->store('proofs', 'public');
            $validated['dokan_custom_brand_ownership_proof'] = [$path];
        }

        $oldStatus = $user->seller_status;
        if (isset($validated['seller_status']) && $validated['seller_status'] === 'suspended') {
            $validated['pw_user_status'] = 'suspended';
        } elseif (isset($validated['seller_status']) && $validated['seller_status'] !== 'suspended') {
            $validated['suspension_reason'] = null;
        }

        if ($request->has('referred_by_partner_id')) {
            $partnerId = $request->input('referred_by_partner_id');
            if ($partnerId) {
                $partner = \App\Models\GrowthPartner::find($partnerId);
                $validated['referred_by_partner_id'] = $partnerId;
                $validated['partner_referral_code']  = $partner ? $partner->partner_code : null;
            } else {
                $validated['referred_by_partner_id'] = null;
                $validated['partner_referral_code']  = null;
            }
        }

        $user->update($validated);

        if (!empty($validated['referred_by_partner_id'])) {
            $partner = \App\Models\GrowthPartner::find($validated['referred_by_partner_id']);
            if ($partner && $partner->status === 'active') {
                try {
                    \App\Services\PartnerCommissionService::reconcilePartnerCommissions($partner);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("AdminSellerController@update reconcile error: " . $e->getMessage());
                }
            }
        }
        
        try {
            if ($user->role === 'seller' && !$user->hasRole('seller')) {
                $user->assignRole('seller');
            }
        } catch (\Throwable $e) {}

        if ($validated['seller_status'] === 'suspended' && $oldStatus !== 'suspended') {
            $this->sendSuspensionNotification($user, $user->suspension_reason ?: '');
        } elseif ($validated['seller_status'] === 'approved' && $oldStatus !== 'approved') {
            $this->sendApprovalNotification($user);
        } elseif (($validated['seller_status'] === 'rejected' || $validated['seller_status'] === 'declined') && $oldStatus !== $validated['seller_status']) {
            $this->refundMembershipPayment($user);
            $this->sendDeclineNotification($user);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Seller updated successfully.',
                'redirect' => route('sellers.index')
            ]);
        }

        return redirect()->route('sellers.index')->with('success', 'Seller updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::where('role', 'seller')->findOrFail($id);
        $user->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seller deleted successfully.']);
        }
        return redirect()->route('sellers.index')->with('success', 'Seller deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::where('role', 'seller')->findOrFail($id);
        
        $request->validate([
            'seller_status' => 'required|in:pending_verification,approved,rejected,suspended,banned',
            'suspension_reason' => 'nullable|string|max:1000',
            'ban_reason' => 'nullable|string|max:1000'
        ]);

        $status = $request->input('seller_status');
        $reason = $request->input('ban_reason') ?: $request->input('suspension_reason', '');
        $oldStatus = $user->seller_status;

        if ($status === 'banned') {
            $user->update([
                'seller_status' => 'banned',
                'pw_user_status' => 'banned',
                'ban_reason' => $reason
            ]);

            if ($oldStatus !== 'banned') {
                $this->sendBanNotification($user, $reason);
            }
        } elseif ($status === 'suspended') {
            $user->update([
                'seller_status' => 'suspended',
                'pw_user_status' => 'suspended',
                'suspension_reason' => $reason
            ]);

            if ($oldStatus !== 'suspended') {
                $this->sendSuspensionNotification($user, $reason);
            }
        } else {
            $pwStatus = $status === 'approved' ? 'approved' : ($status === 'rejected' ? 'rejected' : 'pending');
            $dokanEnable = $status === 'approved' ? 'yes' : 'no';
            $user->update([
                'seller_status'        => $status,
                'pw_user_status'       => $pwStatus,
                'dokan_enable_selling' => $dokanEnable,
                'suspension_reason'    => null,
                'ban_reason'           => null,
            ]);

            if ($status === 'approved' && $oldStatus !== 'approved') {
                $this->sendApprovalNotification($user);
            } elseif (($status === 'rejected' || $status === 'declined') && $oldStatus !== $status) {
                $this->refundMembershipPayment($user);
                $this->sendDeclineNotification($user);
            }
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seller status updated successfully.']);
        }
        return redirect()->route('sellers.index')->with('success', 'Seller status updated successfully.');
    }

    private function refundMembershipPayment(User $user)
    {
        try {
            $order = \App\Models\Order::where('user_id', $user->id)
                ->where('type', 'subscription')
                ->whereNotNull('stripe_payment_intent_id')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($order && !empty($order->stripe_payment_intent_id)) {
                $response = \App\Services\StripeService::request('/v1/refunds', [
                    'payment_intent' => $order->stripe_payment_intent_id
                ]);

                if (isset($response['error']) && $response['error'] === true) {
                    \Illuminate\Support\Facades\Log::error('Stripe refund failed for User ' . $user->id . ': ' . ($response['message'] ?? 'Unknown error'));
                    return false;
                }

                \Illuminate\Support\Facades\Log::info('Successfully refunded Stripe PaymentIntent ' . $order->stripe_payment_intent_id . ' for User ' . $user->id);
                $order->update(['status' => 'refunded']);
                return true;
            } else {
                \Illuminate\Support\Facades\Log::warning('No refundable subscription order found for User ' . $user->id);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error processing Stripe refund: ' . $e->getMessage());
        }
        return false;
    }


    private function sendApprovalNotification(User $user)
    {
        try {
            \App\Services\NotificationService::send($user->id, 'Welcome to SHNOUP Business', 'Great news! Your SHNOUP Business application has been approved. You can now log in to the SHNOUP App and start uploading videos.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending approval push notification: ' . $e->getMessage());
        }

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SellerApplicationApprovedMail($user));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending approval email: ' . $e->getMessage());
        }
    }

    private function sendDeclineNotification(User $user)
    {
        try {
            \App\Services\NotificationService::send($user->id, 'SHNOUP Business Application Status', 'Unfortunately your SHNOUP Business application was not approved. Your membership payment will be refunded in full.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending decline push notification: ' . $e->getMessage());
        }

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SellerApplicationDeclinedMail($user));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending decline email: ' . $e->getMessage());
        }
    }

    private function sendSuspensionNotification(User $user, string $reason)
    {
        // 1. In-app DB notification & Push Notification
        try {
            $title = 'Account Suspended';
            $message = 'Your seller account has been suspended by administration.' . (!empty($reason) ? ' Reason: ' . $reason : '');
            \App\Services\NotificationService::send($user->id, $title, $message);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending suspension push notification: ' . $e->getMessage());
        }

        // 2. Email Notification
        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SellerSuspendedMail($user, $reason));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending seller suspension email: ' . $e->getMessage());
        }
    }

    private function sendBanNotification(User $user, string $reason)
    {
        // 1. In-app DB notification & Push Notification
        try {
            $title = 'Account Terminated';
            $message = 'Your seller account has been permanently banned by administration.' . (!empty($reason) ? ' Reason: ' . $reason : '');
            \App\Services\NotificationService::send($user->id, $title, $message);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending ban push notification: ' . $e->getMessage());
        }

        // 2. Email Notification
        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SellerBannedMail($user, $reason));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed sending seller ban email: ' . $e->getMessage());
        }
    }
}
