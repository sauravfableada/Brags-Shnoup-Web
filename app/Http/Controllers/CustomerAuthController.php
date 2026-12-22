<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Services\JwtService;

class CustomerAuthController extends Controller
{
    public function register(Request $request)
    {
        $fullName = $request->input('full_name', '');
        $email = $request->input('email', '');
        $phone = $request->input('phone', '');
        $password = $request->input('password', '');
        $accountType = $request->input('account_type', '');

        if (empty($fullName) || empty($email) || empty($phone) || empty($password) || empty($accountType)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'Full name, email, phone, password, and account type are required.',
            ], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_email',
                'message' => 'Please provide a valid email address.',
            ], 400);
        }

        $allowedTypes = ['shopper','business'];
        if (!in_array(strtolower($accountType), $allowedTypes)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_account_type',
                'message' => 'Account type must be "shopper" or "business".',
            ], 400);
        }

        if (User::where('email', $email)->exists()) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'email_exists',
                'message' => 'This email address is already registered.',
            ], 409);
        }

        $user = User::create([
            'name' => $fullName,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'customer',
            'pw_user_status' => 'approved',
            'phone' => $phone,
            'billing_phone' => $phone,
            'dokan_custom_account_type' => strtolower($accountType),
            'fcm_token' => $request->input('fcm_token'),
            'registration_stage' => 1,
        ]);

        $user->assignRole('customer');

        // Attribute to Growth Partner if referral_code, partner_code, or ref provided (Consumer Growth tracking)
        $refInput = $request->input('referral_code') ?: $request->input('partner_code') ?: $request->input('ref');
        if (!empty($refInput)) {
            \App\Services\PartnerCommissionService::attributeUser($user, $refInput);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Customer registered successfully.',
            'data'    => [
                'user_id'      => $user->id,
                'full_name'    => $user->name,
                'email'        => $email,
                'phone'        => $phone,
                'account_type' => strtolower($accountType),
                'token'        => $token,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $username = $request->input('username') ?: $request->input('email', '');
        $password = $request->input('password', '');

        if (empty($username) || empty($password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_credentials',
                'message' => 'Username/email and password are required.',
            ], 400);
        }

        $user = User::where('email', $username)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_credentials',
                'message' => 'Invalid username/email or password.',
            ], 401);
        }

        try {
            $hasSpatieRole = $user->hasRole('customer') || $user->hasRole('administrator');
        } catch (\Exception $e) {
            $hasSpatieRole = false;
        }

        $isCustomer = ($user->role === 'customer' || $user->role === 'administrator' || $user->role === 'admin' || $hasSpatieRole);

        if (!$isCustomer) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'Access denied. Only customers can log in here.',
            ], 403);
        }

        $fcmToken = $request->input('fcm_token');
        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login successful.',
            'data'    => [
                'user_id'      => $user->id,
                'username'     => $user->email,
                'email'        => $user->email,
                'first_name'   => explode(' ', $user->name)[0] ?? '',
                'last_name'    => explode(' ', $user->name)[1] ?? '',
                'display_name' => $user->name,
                'roles'        => [$user->role],
                'account_type' => $user->dokan_custom_account_type ?: 'shopper',
                'is_onboarding_completed' => (bool) $user->is_onboarding_completed,
                'token'        => $token,
            ],
        ], 200);
    }

    public function loginWithBrags(Request $request)
    {
        $username = $request->input('username') ?: $request->input('email', '');
        $password = $request->input('password', '');

        if (empty($username) || empty($password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_credentials',
                'message' => 'Username/email and password are required.',
            ], 400);
        }

        // 1. Check user in WooCommerce database (brags connection)
        $wpUser = \Illuminate\Support\Facades\DB::connection('brags')
            ->table('users')
            ->where('user_login', $username)
            ->orWhere('user_email', $username)
            ->first();

        if (!$wpUser) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_credentials',
                'message' => 'Invalid username/email or password (SHNOUPs).',
            ], 401);
        }

        // 2. Verify password with WordpressHasher
        $wpHasher = new \App\Hashing\WordpressHasher();
        if (!$wpHasher->check($password, $wpUser->user_pass)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_credentials',
                'message' => 'Invalid username/email or password (SHNOUPs).',
            ], 401);
        }

        // 3. Fetch user metadata from WooCommerce
        $usermeta = \Illuminate\Support\Facades\DB::connection('brags')
            ->table('usermeta')
            ->where('user_id', $wpUser->ID)
            ->pluck('meta_value', 'meta_key')
            ->toArray();

        // Determine WooCommerce role (Customer vs Seller)
        // NOTE: WordPress stores capabilities using the table prefix, e.g. 'MLtdM_capabilities'
        $role = 'customer';
        $capabilityKey = env('BRAGS_DB_PREFIX', 'MLtdM_') . 'capabilities';
        $capabilitiesRaw = $usermeta[$capabilityKey] ?? ($usermeta['wp_capabilities'] ?? '');
        if (!empty($capabilitiesRaw) && str_contains($capabilitiesRaw, 'seller')) {
            $role = 'seller';
        }

        $firstName = $usermeta['first_name'] ?? '';
        $lastName = $usermeta['last_name'] ?? '';
        $phone = $usermeta['phone'] ?? ($usermeta['billing_phone'] ?? '');
        $accountType = $usermeta['account_type'] ?? 'shopper';

        $fullName = trim($firstName . ' ' . $lastName);
        if (empty($fullName)) {
            $fullName = $wpUser->display_name ?: $wpUser->user_login;
        }

        // Extract store details if it is a seller
        $businessName = '';
        $address = '';
        $taxId = $usermeta['dokan_custom_tax_id'] ?? ($usermeta['tax_id'] ?? '');

        if ($role === 'seller') {
            if (isset($usermeta['dokan_profile_settings'])) {
                $profile = @unserialize($usermeta['dokan_profile_settings']);
                if (is_array($profile)) {
                    $businessName = $profile['store_name'] ?? '';
                    if (isset($profile['address']) && is_array($profile['address'])) {
                        $addrParts = array_filter([
                            $profile['address']['street_1'] ?? '',
                            $profile['address']['street_2'] ?? '',
                            $profile['address']['city'] ?? '',
                            $profile['address']['zip'] ?? '',
                            $profile['address']['country'] ?? '',
                        ]);
                        $address = implode(', ', $addrParts);
                    }
                }
            }
            if (empty($businessName)) {
                $businessName = $usermeta['dokan_store_name'] ?? ($usermeta['dokan_company_name'] ?? '');
            }
        }

        $sellerStatus = 'approved';
        if ($role === 'seller' && isset($usermeta['dokan_enable_selling']) && $usermeta['dokan_enable_selling'] === 'no') {
            $sellerStatus = 'pending_verification';
        }

        // Find or Create User in Shnoup Database
        $user = User::where('email', $wpUser->user_email)->first();
        $isNewUser = false;

        if (!$user) {
            $isNewUser = true;
            $user = User::create([
                'name'                       => $fullName,
                'email'                      => $wpUser->user_email,
                'password'                   => Hash::make(\Illuminate\Support\Str::random(16)),
                'role'                       => $role,
                'phone'                      => $phone,
                'billing_phone'              => $phone,
                'dokan_custom_account_type'  => strtolower($accountType),
                'dokan_custom_business_name' => $businessName,
                'dokan_custom_address'       => $address,
                'dokan_custom_tax_id'        => $taxId,
                'seller_status'              => $sellerStatus,
                'pw_user_status'             => $sellerStatus,
                'registration_stage'         => 1,
            ]);

            try {
                $user->assignRole($role);
            } catch (\Exception $e) {
                // Ignore Spatie role assignments in case package table is missing
            }
        } else {
            // Update existing user details from WooCommerce
            $user->update([
                'name'                       => $fullName,
                'role'                       => $role,
                'phone'                      => $phone,
                'billing_phone'              => $phone,
                'dokan_custom_account_type'  => strtolower($accountType),
                'dokan_custom_business_name' => $businessName,
                'dokan_custom_address'       => $address,
                'dokan_custom_tax_id'        => $taxId,
                'seller_status'              => $sellerStatus,
                'pw_user_status'             => $sellerStatus,
            ]);
        }

        // 4. Handle Seller Brand Creation/Association
        if ($user->role === 'seller') {
            $brandName = $user->dokan_custom_business_name ?: ($user->name . ' Store');
            $brandSlug = \Illuminate\Support\Str::slug($brandName);
            
            $brand = \App\Models\Brand::where('seller_id', $user->id)->first();
            if (!$brand) {
                $brand = \App\Models\Brand::create([
                    'name' => $brandName,
                    'slug' => $brandSlug,
                    'description' => 'Imported WooCommerce brand for ' . $brandName,
                    'status' => 'publish',
                    'seller_id' => $user->id,
                ]);
            }
            
            if ($brand) {
                $exists = \Illuminate\Support\Facades\DB::table('brand_seller')
                    ->where('brand_id', $brand->id)
                    ->where('seller_id', $user->id)
                    ->exists();
                if (!$exists) {
                    \Illuminate\Support\Facades\DB::table('brand_seller')->insert([
                        'brand_id' => $brand->id,
                        'seller_id' => $user->id,
                        'status' => 'approved',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Update FCM Token if passed
        $fcmToken = $request->input('fcm_token');
        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        // Create passport access token
        $token = $user->createToken('Personal Access Token')->accessToken;

        $nameParts = explode(' ', $user->name);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';

        return response()->json([
            'status'  => 'success',
            'message' => $isNewUser ? 'SHNOUPs user imported and logged in successfully.' : 'Login with SHNOUPs successful.',
            'data'    => [
                'user_id'      => $user->id,
                'username'     => $user->email,
                'email'        => $user->email,
                'first_name'   => $firstName,
                'last_name'    => $lastName,
                'display_name' => $user->name,
                'roles'        => [$user->role],
                'account_type' => $user->dokan_custom_account_type ?: 'shopper',
                'token'        => $token,
            ],
        ], 200);
    }

    public function requestLoginCode(Request $request)

    {
        $email = $request->input('email', '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_email',
                'message' => 'A valid email address is required.',
            ], 400);
        }

        // Generate 6-digit code
        $code = strval(rand(100000, 999999));
        
        // Store in cache for 10 minutes (600 seconds)
        $cacheKey = 'shnoup_otp_' . md5($email);
        Cache::put($cacheKey, [
            'code' => $code,
            'expiry' => time() + 600
        ], 600);

        // Replicate mail delivery
        // Since mail config might not be live, we can log it or let Laravel Mail handle it
        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }

            // Resolve name if user exists
            $existingUser = User::where('email', $email)->first();
            $username = $existingUser ? $existingUser->name : strstr($email, '@', true);

            // Fetch request details for the email grid
            $agent = $request->header('User-Agent', 'Unknown Device');
            $device = 'Web / Mobile Client';
            if (str_contains(strtolower($agent), 'windows')) {
                $device = 'Windows';
            } elseif (str_contains(strtolower($agent), 'macintosh')) {
                $device = 'Mac OS';
            } elseif (str_contains(strtolower($agent), 'iphone') || str_contains(strtolower($agent), 'ipad')) {
                $device = 'iOS Device';
            } elseif (str_contains(strtolower($agent), 'android')) {
                $device = 'Android Device';
            }

            $requestedOn = now()->timezone('Asia/Kolkata')->format('d M Y, h:i A');

            // Send HTML email
            Mail::send('emails.otp_login', [
                'code' => $code,
                'username' => $username,
                'device' => $device,
                'location' => 'Surat, Gujarat, India',
                'requested_on' => $requestedOn
            ], function ($message) use ($email) {
                $message->to($email)->subject('Your SHNOUP Access Code');
            });
        } catch (\Exception $e) {
            // Silently ignore mail sending failures in dev, log it
            \Illuminate\Support\Facades\Log::info("Mail send failed: " . $e->getMessage());
        }



        return response()->json([
            'status'  => 'success',
            'message' => 'Access code sent successfully to ' . $email,
            'debug_code' => $code, // Expose for easy testing/dev client usage
        ], 200);
    }

    public function verifyLoginCode(Request $request)
    {
        $email = $request->input('email', '');
        $code = $request->input('code', '');

        if (empty($email) || empty($code)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'Email and verification code are required.',
            ], 400);
        }

        $cacheKey = 'shnoup_otp_' . md5($email);
        $otpData = Cache::get($cacheKey);

        if (!$otpData || $otpData['code'] !== $code) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_code',
                'message' => 'Invalid or expired verification code.',
            ], 400);
        }

        Cache::forget($cacheKey);

        $user = User::where('email', $email)->first();
        $isNew = false;

        if (!$user) {
            $isNew = true;
            $username = strstr($email, '@', true);
            if (empty($username) || User::where('name', $username)->exists()) {
                $username = $username . rand(100, 9999);
            }
            
            $user = User::create([
                'name' => $username,
                'email' => $email,
                'password' => Hash::make(\Illuminate\Support\Str::random(16)),
                'role' => 'customer',
                'registration_stage' => 1,
            ]);
            $user->assignRole('customer');
        }

        try {
            $hasSpatieRole = $user->hasRole('customer') || $user->hasRole('administrator');
        } catch (\Exception $e) {
            $hasSpatieRole = false;
        }

        $isCustomer = ($user->role === 'customer' || $user->role === 'administrator' || $user->role === 'admin' || $hasSpatieRole);

        if (!$isCustomer) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'Access denied. You do not have customer access rights.',
            ], 403);
        }

        $fcmToken = $request->input('fcm_token');
        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;


        return response()->json([
            'status'  => 'success',
            'message' => $isNew ? 'Account created and logged in.' : 'Login successful.',
            'data'    => [
                'user_id'      => $user->id,
                'username'     => $user->email,
                'email'        => $user->email,
                'first_name'   => explode(' ', $user->name)[0] ?? '',
                'last_name'    => explode(' ', $user->name)[1] ?? '',
                'display_name' => $user->name,
                'roles'        => [$user->role],
                'account_type' => $user->dokan_custom_account_type ?: 'shopper',
                'is_new_user'  => $isNew,
                'is_onboarding_completed' => (bool) $user->is_onboarding_completed,
                'token'        => $token,
            ],
        ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $emailOrUsername = $request->input('email') ?: $request->input('username', '');

        if (empty($emailOrUsername)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_email',
                'message' => 'Email address or username is required.',
            ], 400);
        }

        $user = User::where('email', $emailOrUsername)->first();
        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'user_not_found',
                'message' => 'No user found with that email or username.',
            ], 404);
        }

        if ($user->role !== 'customer' && $user->role !== 'administrator' && $user->role !== 'admin') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_user',
                'message' => 'Access denied for this user type.',
            ], 403);
        }

        // Generate Token
        $token = \Illuminate\Support\Facades\Password::broker()->createToken($user);
        $resetUrl = env('FRONTEND_URL', url('/')) . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);
        $username = $user->name ?: strstr($user->email, '@', true);

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }

            \Illuminate\Support\Facades\Mail::send('emails.password_reset', [
                'resetUrl' => $resetUrl,
                'username' => $username,
                'email'    => $user->email,
            ], function ($message) use ($user) {
                $message->to($user->email)->subject('Reset Your SHNOUP Password');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::info("Forgot password mail send failed: " . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Password reset link has been sent to your email.',
        ], 200);
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();
        $currentPassword = $request->input('current_password', '');
        $newPassword = $request->input('new_password', '');

        if (empty($currentPassword) || empty($newPassword)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'Current password and new password are required.',
            ], 400);
        }

        if (!Hash::check($currentPassword, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'incorrect_password',
                'message' => 'The current password you entered is incorrect.',
            ], 401);
        }

        $user->update(['password' => Hash::make($newPassword)]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Password changed successfully.',
        ], 200);
    }

    public function socialLogin(Request $request)
    {
        $socialProvider = $request->input('social_provider', '');
        $socialId = $request->input('social_id', '');
        $email = $request->input('email', '');
        $fullName = $request->input('full_name', '');
        $fcmToken = $request->input('fcm_token', '');

        // If the frontend accidentally passed a JWT token instead of the raw ID, extract the ID
        if (!empty($socialId) && substr_count($socialId, '.') === 2) {
            $parts = explode('.', $socialId);
            $payload = json_decode(base64_decode($parts[1]), true);
            if (is_array($payload) && !empty($payload['user_id'])) {
                $socialId = $payload['user_id'];
            } elseif (is_array($payload) && !empty($payload['sub'])) {
                $socialId = $payload['sub'];
            }
        }

        if (empty($socialProvider) || empty($socialId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'social_provider and social_id are required.',
            ], 400);
        }

        $user = User::where('social_id', $socialId)->where('social_provider', $socialProvider)->first();
        $isNewUser = false;

        if (!$user && !empty($email)) {
            // Fallback to searching by email if social login wasn't linked yet
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update([
                    'social_provider' => $socialProvider,
                    'social_id' => $socialId
                ]);
            }
        }

        if (!$user) {
            if (empty($email)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'missing_email',
                    'message' => 'Email is required for new account registration. Please ensure email sharing is enabled.',
                ], 400);
            }

            $isNewUser = true;
            $user = User::create([
                'name' => $fullName ?: explode('@', $email)[0],
                'email' => $email,
                'password' => Hash::make(\Illuminate\Support\Str::random(16)),
                'role' => 'customer',
                'dokan_custom_account_type' => 'shopper',
                'registration_stage' => 1,
                'social_provider' => $socialProvider,
                'social_id' => $socialId,
            ]);
            $user->assignRole('customer');
        }

        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'status'  => 'success',
            'message' => $isNewUser ? 'Social account registered and logged in successfully.' : 'Social login successful.',
            'data'    => [
                'user_id'      => $user->id,
                'username'     => $user->email,
                'email'        => $user->email,
                'first_name'   => explode(' ', $user->name)[0] ?? '',
                'last_name'    => explode(' ', $user->name)[1] ?? '',
                'display_name' => $user->name,
                'roles'        => [$user->role],
                'account_type' => $user->dokan_custom_account_type ?: 'shopper',
                'social_login' => [
                    'provider'  => strtolower($socialProvider),
                    'social_id' => $socialId,
                ],
                'token'        => $token,
            ],
        ], $isNewUser ? 201 : 200);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'customer') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized',
                'message' => 'This endpoint only permits deleting customer accounts.',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Customer account successfully deleted.',
        ], 200);
    }

    public function getProfile(Request $request)
    {
        $user = $request->user();

        $parts = explode(' ', trim($user->name));
        $firstName = $parts[0] ?? '';
        $lastName = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '';

        $settings = $user->dokan_profile_settings ?: [];
        $avatarUrl = $settings['customer_avatar'] ?? $settings['avatar_url'] ?? 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($user->email)));

        $billingAddress = $settings['billing_address'] ?? [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'company'    => '',
            'address_1'  => '',
            'address_2'  => '',
            'city'       => '',
            'postcode'   => '',
            'country'    => $user->country ?: '',
            'state'      => '',
            'email'      => $user->email,
            'phone'      => $user->phone ?: '',
        ];

        $shippingAddress = $settings['shipping_address'] ?? [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'company'    => '',
            'address_1'  => '',
            'address_2'  => '',
            'city'       => '',
            'postcode'   => '',
            'country'    => $user->country ?: '',
            'state'      => '',
        ];

        return response()->json([
            'status'  => 'success',
            'message' => 'Customer profile retrieved successfully.',
            'data'    => [
                'user_id'          => $user->id,
                'username'         => $user->email,
                'email'            => $user->email,
                'first_name'       => $firstName,
                'last_name'        => $lastName,
                'display_name'     => $user->name,
                'phone'            => $user->phone ?: '',
                'account_type'     => $user->dokan_custom_account_type ?: 'shopper',
                'avatar_url'       => $avatarUrl,
                'roles'            => [$user->role],
                'is_onboarding_completed' => (bool) $user->is_onboarding_completed,
                'billing_address'  => $billingAddress,
                'shipping_address' => $shippingAddress,
                'meta'             => $settings['meta'] ?? (object)[],
            ]
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $settings = $user->dokan_profile_settings ?: [];

        // Update fields if provided
        if ($request->has('full_name')) {
            $user->name = $request->input('full_name');
        }
        
        if ($request->has('first_name') || $request->has('last_name')) {
            $parts = explode(' ', trim($user->name));
            $firstName = $request->input('first_name', $parts[0] ?? '');
            $lastName = $request->input('last_name', isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '');
            $user->name = trim($firstName . ' ' . $lastName);
        }

        if ($request->has('email')) {
            $email = $request->input('email');
            if (User::where('email', $email)->where('id', '!=', $user->id)->exists()) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'email_exists',
                    'message' => 'This email address is already in use by another account.',
                ], 409);
            }
            $user->email = $email;
        }

        if ($request->has('phone')) {
            $user->phone = $request->input('phone');
            $user->billing_phone = $request->input('phone');
        }

        if ($request->has('account_type')) {
            $user->dokan_custom_account_type = $request->input('account_type');
        }

        // Handle Avatar File Upload
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $settings['customer_avatar'] = public_asset('storage/' . $path);
        } elseif ($request->has('avatar') && filter_var($request->input('avatar'), FILTER_VALIDATE_URL)) {
            $settings['customer_avatar'] = $request->input('avatar');
        }

        // Handle nested addresses
        if ($request->has('billing_address') && is_array($request->input('billing_address'))) {
            $settings['billing_address'] = array_merge($settings['billing_address'] ?? [], $request->input('billing_address'));
        }

        if ($request->has('shipping_address') && is_array($request->input('shipping_address'))) {
            $settings['shipping_address'] = array_merge($settings['shipping_address'] ?? [], $request->input('shipping_address'));
        }

        // Handle arbitrary meta fields
        if ($request->has('meta') && is_array($request->input('meta'))) {
            $settings['meta'] = array_merge($settings['meta'] ?? [], $request->input('meta'));
        }

        $user->dokan_profile_settings = $settings;
        $user->save();

        return $this->getProfile($request);
    }

    public function updateFcmToken(Request $request)
    {
        $user = $request->user();
        $fcmToken = $request->input('fcm_token', '');

        if (empty($fcmToken)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_token',
                'message' => 'fcm_token is required.',
            ], 400);
        }

        $user->update(['fcm_token' => $fcmToken]);

        return response()->json([
            'status'  => 'success',
            'message' => 'FCM token updated successfully.',
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // Clear FCM token
        if ($user) {
            $user->update(['fcm_token' => null]);

            // Revoke current token
            if ($user->token()) {
                $user->token()->revoke();
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Logged out successfully.',
        ], 200);
    }
}
