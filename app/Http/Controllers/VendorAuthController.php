<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Models\Brand;
use App\Models\Video;
use App\Models\Order;
use App\Models\ContentReport;
use App\Services\JwtService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VendorAuthController extends Controller
{
    public function checkUsername(Request $request)
    {
        $username = trim($request->input('username', ''));

        if (empty($username)) {
            return response()->json([
                'available' => false,
                'message'   => 'Username is required.',
            ], 200);
        }

        // Regex check: letters, numbers, dashes, underscores, 3-30 chars
        if (!preg_match('/^[a-zA-Z0-9_-]{3,30}$/', $username)) {
            return response()->json([
                'available' => false,
                'message'   => 'Username must be 3-30 characters and can only contain letters, numbers, dashes, and underscores.',
            ], 200);
        }

        // Reserved terms check
        $reserved = ['admin', 'shnoup', 'support', 'official', 'system', 'root', 'help', 'info', 'billing', 'sales', 'contact'];
        if (in_array(strtolower($username), $reserved)) {
            return response()->json([
                'available' => false,
                'message'   => 'This username is reserved and cannot be used.',
            ], 200);
        }

        // DB uniqueness check against username, dokan_store_name, and name
        $exists = User::where('username', $username)
            ->orWhere('dokan_store_name', $username)
            ->orWhere('name', $username)
            ->exists();

        if ($exists) {
            return response()->json([
                'available' => false,
                'message'   => 'This username is already taken.',
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Username is available.',
            'available' => true
        ], 200);
    }

    public function register(Request $request)
    {
        $stage = intval($request->input('stage', 1));

        if ($stage === 1) {
            $userId   = intval($request->input('user_id', 0));
            $username = trim($request->input('username', ''));
            $name     = trim($request->input('name', ''));
            $email    = trim($request->input('email', ''));
            $phone    = trim($request->input('phone', ''));
            $country  = trim($request->input('country', 'United Kingdom'));
            $password = $request->input('password', '');

            if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($username)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'missing_fields',
                    'message' => 'Username, name, email, phone, and password are required for Stage 1.',
                ], 400);
            }

            // Regex check for username
            if (!preg_match('/^[a-zA-Z0-9_-]{3,30}$/', $username)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_username',
                    'message' => 'Username must be 3-30 characters and can only contain letters, numbers, dashes, and underscores.',
                ], 400);
            }

            // Reserved terms check
            $reserved = ['admin', 'shnoup', 'support', 'official', 'system', 'root', 'help', 'info', 'billing', 'sales', 'contact'];
            if (in_array(strtolower($username), $reserved)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'reserved_username',
                    'message' => 'This username is reserved and cannot be used.',
                ], 400);
            }

            // Username uniqueness check
            $existingUsername = User::where('username', $username)
                ->orWhere('dokan_store_name', $username)
                ->orWhere('name', $username)
                ->where('id', '!=', $userId)
                ->first();

            if ($existingUsername) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'username_taken',
                    'message' => 'This username is already taken.',
                ], 409);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_email',
                    'message' => 'Please enter a valid email address.',
                ], 400);
            }

            // Check if user already exists
            $existingUserByEmail = User::where('email', $email)->first();
            $existingUserByPhone = User::where('phone', $phone)->first();

            // Item 4: Fix Stage 1 Back Button Duplicate Error
            // If user exists and registration_stage <= 1 (or matching userId passed), update existing draft user record instead of failing!
            $existingUser = null;
            if ($userId > 0) {
                $existingUser = User::find($userId);
            }
            if (!$existingUser && $existingUserByEmail) {
                if ($existingUserByEmail->registration_stage <= 1 || $existingUserByEmail->seller_status === 'pending_verification') {
                    $existingUser = $existingUserByEmail;
                } else {
                    return response()->json([
                        'status'  => 'error',
                        'code'    => 'email_exists',
                        'message' => 'This email address is already registered.',
                    ], 409);
                }
            }
            if (!$existingUser && $existingUserByPhone) {
                if ($existingUserByPhone->registration_stage <= 1 || $existingUserByPhone->seller_status === 'pending_verification') {
                    $existingUser = $existingUserByPhone;
                } else {
                    return response()->json([
                        'status'  => 'error',
                        'code'    => 'phone_exists',
                        'message' => 'This phone number is already registered by another account.',
                    ], 409);
                }
            }

            $countryCode = (strtolower($country) === 'united kingdom' || strtolower($country) === 'uk') ? 'GB' : substr(strtoupper($country), 0, 2);

            if ($existingUser) {
                $existingUser->update([
                    'username'           => $username,
                    'name'               => $name,
                    'email'              => $email,
                    'password'           => Hash::make($password),
                    'phone'              => $phone,
                    'billing_phone'      => $phone,
                    'country'            => $country ?: 'United Kingdom',
                    'country_code'       => $countryCode,
                    'registration_stage' => 1,
                ]);
                $user = $existingUser;
            } else {
                // Create seller user
                $user = User::create([
                    'username'             => $username,
                    'name'                 => $name,
                    'email'                => $email,
                    'password'             => Hash::make($password),
                    'role'                 => 'seller',
                    'phone'                => $phone,
                    'billing_phone'        => $phone,
                    'country'              => $country ?: 'United Kingdom',
                    'country_code'         => $countryCode,
                    'pw_user_status'       => 'pending',
                    'seller_status'        => 'pending_verification',
                    'dokan_enable_selling' => 'no',
                    'registration_stage'   => 1,
                ]);
                $user->assignRole('seller');
            }

            if ($request->hasFile('passport_upload_individual')) {
                $passportPath = $request->file('passport_upload_individual')->store('passports', 'public');
                $user->update(['dokan_custom_business_registration_proof' => $passportPath]);
            }

            // Attribute to Growth Partner if referral_code, partner_code, or ref provided
            $refInput = $request->input('referral_code') ?: $request->input('partner_code') ?: $request->input('ref');
            if (!empty($refInput)) {
                \App\Services\PartnerCommissionService::attributeUser($user, $refInput);
            }

            try {
                $token = $user->createToken('Personal Access Token')->accessToken;
            } catch (\Throwable $e) {
                $token = JwtService::generateToken($user);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Stage 1 registration completed successfully. Account created.',
                'data'    => [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                    'stage'   => 1,
                    'token'   => $token,
                ]
            ], 200);
        }

        if ($stage === 2) {
            $userId            = intval($request->input('user_id'));
            $accountType       = $request->input('account_type', 'business');
            $businessName      = trim($request->input('business_name', ''));
            $businessType      = trim($request->input('business_type', ''));
            $taxId             = trim($request->input('tax_id', ''));
            $postalAddress     = trim($request->input('postal_address', ''));
            $companyLocation   = trim($request->input('company_location', $request->input('country', '')));
            $productCategories = $request->input('product_categories', '1');
            $tradingConfirm    = filter_var($request->input('trading_confirmation', false), FILTER_VALIDATE_BOOLEAN);
            $vatLocation       = trim($request->input('vat_location', ''));
            $vatNumber         = trim($request->input('vat_number', ''));

            // Item 3: Optional Company Name Field - If businessName is empty, null, or "N/A", default to "N/A"
            if (empty($businessName) || strtolower($businessName) === 'null') {
                $businessName = 'N/A';
            }

            if (empty($userId)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'missing_fields',
                    'message' => 'User ID is required for Stage 2.',
                ], 400);
            }

            $user = User::find($userId);
            if (!$user || $user->role !== 'seller') {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_user',
                    'message' => 'Valid seller account not found.',
                ], 404);
            }

            $categoriesArray = is_array($productCategories) 
                ? $productCategories 
                : explode(',', (string)$productCategories);

            $effectiveCountry = !empty($companyLocation) ? $companyLocation : ($user->country ?: 'United Kingdom');

            $updateData = [
                'dokan_custom_account_type'        => $accountType ?: 'business',
                'dokan_custom_business_name'        => $businessName,
                'dokan_custom_business_type'        => $businessType,
                'dokan_custom_tax_id'               => $taxId,
                'postal_address'                   => $postalAddress,
                'dokan_custom_product_categories' => $categoriesArray,
                'uk_only_shipping'                 => $tradingConfirm ? 'yes' : 'no',
                'dokan_store_name'                 => $businessName !== 'N/A' ? $businessName : '',
                'dokan_profile_settings'           => [
                    'store_name' => $businessName !== 'N/A' ? $businessName : '',
                    'phone'      => $user->phone ?: '',
                    'address'    => [
                        'street_1' => $postalAddress,
                        'street_2' => '',
                        'city'     => '',
                        'zip'      => '',
                        'country'  => $effectiveCountry,
                        'state'    => '',
                    ]
                ],
                'vat_location'                     => $vatLocation,
                'vat_number'                       => $vatNumber,
                'registration_stage'               => 2,
            ];

            if (!empty($companyLocation)) {
                $updateData['country']      = $companyLocation;
                $updateData['country_code'] = (strtolower($companyLocation) === 'united kingdom' || strtolower($companyLocation) === 'uk') ? 'GB' : strtoupper(substr($companyLocation, 0, 2));
            }

            $user->update($updateData);

            if ($request->hasFile('business_registration_proof')) {
                $proofPath = $request->file('business_registration_proof')->store('proofs', 'public');
                $user->update(['dokan_custom_business_registration_proof' => $proofPath]);
            }

            $logoFile = $request->file('store_logo') ?: ($request->file('logo') ?: $request->file('avatar'));
            if ($logoFile) {
                $logoPath = $logoFile->store('store_logos', 'public');
                $logoUrl = asset('storage/' . $logoPath);
                $settings = is_array($user->dokan_profile_settings)
                    ? $user->dokan_profile_settings
                    : (json_decode($user->dokan_profile_settings, true) ?: []);
                $settings['gravatar'] = $logoUrl;
                $user->update([
                    'avatar_url'             => $logoUrl,
                    'dokan_profile_settings' => $settings,
                ]);
            }
            
            // Attribute to Growth Partner if referral_code, partner_code, or ref provided
            $refInput = $request->input('referral_code') ?: $request->input('partner_code') ?: $request->input('ref');
            if (!empty($refInput)) {
                \App\Services\PartnerCommissionService::attributeUser($user, $refInput);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Stage 2 business details submitted successfully.',
                'data'    => [
                    'user_id' => $userId,
                    'stage'   => 2,
                ]
            ], 200);
        }

        if ($stage === 3) {
            $userId           = intval($request->input('user_id'));
            $isUnbranded      = filter_var($request->input('is_unbranded', false), FILTER_VALIDATE_BOOLEAN);
            $sellingBranded   = trim($request->input('selling_branded_products', ''));
            $brandsToSellInput= $request->input('brands_to_sell', '');
            $trademarkNumbers = $request->input('trademark_numbers', []);

            $brandAuthConfirm = filter_var($request->input('brand_authorisation_confirmation', true), FILTER_VALIDATE_BOOLEAN);
            $legalConfirm     = filter_var($request->input('legal_authority_confirm', true), FILTER_VALIDATE_BOOLEAN);
            $rightsConfirm    = filter_var($request->input('rights_to_promote_confirm', true), FILTER_VALIDATE_BOOLEAN);
            $subsConfirm      = filter_var($request->input('acceptance_subscription_confirm', true), FILTER_VALIDATE_BOOLEAN);
            $tcAgree          = filter_var($request->input('tc_agree', true), FILTER_VALIDATE_BOOLEAN);

            if (empty($userId)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'missing_fields',
                    'message' => 'User ID is required for Stage 3.',
                ], 400);
            }

            $user = User::find($userId);
            if (!$user || $user->role !== 'seller') {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_user',
                    'message' => 'Valid seller account not found.',
                ], 404);
            }

            // Parse and clean brands_to_sell input (handles JSON string '["Brand1","Brand2"]', arrays, or comma-separated strings)
            $parsedBrands = [];
            if ($isUnbranded) {
                $parsedBrands = ['Generic'];
            } else {
                $rawInput = $brandsToSellInput;
                if (is_string($rawInput)) {
                    $decoded = json_decode($rawInput, true);
                    if (is_array($decoded)) {
                        $rawInput = $decoded;
                    }
                }

                if (is_array($rawInput)) {
                    foreach ($rawInput as $item) {
                        if (is_string($item)) {
                            // Trim brackets, quotes, whitespace
                            $clean = trim($item, " \t\n\r\0\x0B\"'[]");
                            if ($clean !== '') {
                                $parsedBrands[] = $clean;
                            }
                        }
                    }
                } elseif (!empty($rawInput)) {
                    $parts = explode(',', (string)$rawInput);
                    foreach ($parts as $item) {
                        $clean = trim($item, " \t\n\r\0\x0B\"'[]");
                        if ($clean !== '') {
                            $parsedBrands[] = $clean;
                        }
                    }
                }

                if (empty($parsedBrands)) {
                    $parsedBrands = ['Generic'];
                }
            }
            $parsedBrands = array_values(array_unique(array_slice($parsedBrands, 0, 5)));
            $brandsToSell = implode(', ', $parsedBrands);

            // Parse and clean trademark numbers (handles JSON string, array, or comma-separated)
            $rawTm = $trademarkNumbers;
            if (is_string($rawTm)) {
                $decodedTm = json_decode($rawTm, true);
                if (is_array($decodedTm)) {
                    $rawTm = $decodedTm;
                }
            }
            $trademarksArray = [];
            if (is_array($rawTm)) {
                foreach ($rawTm as $tm) {
                    $cleanTm = trim((string)$tm, " \t\n\r\0\x0B\"'[]");
                    $trademarksArray[] = $cleanTm;
                }
            } elseif (!empty($rawTm)) {
                foreach (explode(',', (string)$rawTm) as $tm) {
                    $cleanTm = trim((string)$tm, " \t\n\r\0\x0B\"'[]");
                    $trademarksArray[] = $cleanTm;
                }
            }
            $trademarksArray = array_slice($trademarksArray, 0, 5);

            $user->update([
                'is_unbranded'                          => $isUnbranded,
                'dokan_custom_selling_branded_products' => $sellingBranded ?: ($isUnbranded ? 'no_brand' : 'own_brand'),
                'dokan_custom_brands_to_sell'           => $brandsToSell,
                'trademark_numbers'                     => $trademarksArray,
                'brand_ownership_tc_agree'              => ($brandAuthConfirm && $legalConfirm && $rightsConfirm) ? 'yes' : 'no',
                'tc_agree'                              => ($tcAgree && $subsConfirm) ? 'yes' : 'no',
                'registration_stage'                    => 3,
                'seller_status'                         => 'pending_verification',
                'pw_user_status'                        => 'pending',
            ]);

            // Save brand proof files if provided
            if ($request->hasFile('brand_ownership_proof')) {
                $proofPaths = [];
                $files = $request->file('brand_ownership_proof');
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $proofPaths[] = $file->store('brand_proofs', 'public');
                    }
                } else {
                    $proofPaths[] = $files->store('brand_proofs', 'public');
                }
                $user->update(['dokan_custom_brand_ownership_proof' => $proofPaths]);
            }

            // Create or Associate each individual Brand record
            foreach ($parsedBrands as $idx => $brandName) {
                if (empty($brandName)) {
                    continue;
                }
                $tmNumber = $trademarksArray[$idx] ?? null;
                if ($tmNumber === '' || $tmNumber === '[]') {
                    $tmNumber = null;
                }

                if (strcasecmp($brandName, 'Generic') === 0) {
                    $brand = Brand::firstOrCreate(
                        ['slug' => 'generic'],
                        ['name' => 'Generic', 'status' => 'publish']
                    );
                } else {
                    $slug = Str::slug($brandName);
                    // Check if this seller already has this brand
                    $brand = Brand::where('name', $brandName)
                        ->where('seller_id', $user->id)
                        ->first();

                    if (!$brand) {
                        // Create unique slug
                        $uniqueSlug = $slug . '-' . $user->id;
                        if (Brand::where('slug', $uniqueSlug)->exists()) {
                            $uniqueSlug = $slug . '-' . $user->id . '-' . time() . '-' . $idx;
                        }

                        $brand = Brand::create([
                            'name'             => $brandName,
                            'slug'             => $uniqueSlug,
                            'trademark_number' => $tmNumber,
                            'status'           => 'pending',
                            'seller_id'        => $user->id,
                        ]);
                    }
                }

                // Associate in brand_seller pivot
                if ($brand) {
                    $existsPivot = DB::table('brand_seller')
                        ->where('brand_id', $brand->id)
                        ->where('seller_id', $user->id)
                        ->exists();

                    if (!$existsPivot) {
                        DB::table('brand_seller')->insert([
                            'brand_id'   => $brand->id,
                            'seller_id'  => $user->id,
                            'status'     => (strcasecmp($brandName, 'Generic') === 0) ? 'approved' : 'pending',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // Log the newly registered vendor into auth session
            try {
                auth()->login($user);
            } catch (\Throwable $e) {
                // Ignore auth session error if API request
            }

            // Calculate registration membership fee and VAT based on Company Location
            $hasPriorSub = \App\Models\Order::where('user_id', $user->id)
                ->where('type', 'subscription')
                ->where('status', 'completed')
                ->exists() || !empty($user->vendor_subscription_plan) || $user->vendor_subscription_active === 'cancelled' || ($user->vendor_subscription_expiry && now()->gt($user->vendor_subscription_expiry));

            $basePrice = $hasPriorSub ? 300.00 : 150.00;
            $planName = $hasPriorSub ? 'SHNOUP Business (Annual Renewal)' : 'SHNOUP Business (Founding Offer)';

            $isUk = isUkBusiness($user);
            $taxRate = $isUk ? 0.20 : 0.0;
            $taxAmount = $basePrice * $taxRate;
            $totalPrice = $basePrice + $taxAmount;

            $checkoutUrl = null;
            try {
                $currency = 'gbp';

                // Explicit line items for Stripe Checkout
                $lineItems = [
                    [
                        'price_data' => [
                            'currency' => $currency,
                            'product_data' => [
                                'name' => $planName,
                                'description' => 'SHNOUP Business Membership Fee',
                            ],
                            'unit_amount' => intval(round($basePrice * 100)),
                        ],
                        'quantity' => 1,
                    ]
                ];

                if ($isUk && $taxAmount > 0) {
                    $lineItems[] = [
                        'price_data' => [
                            'currency' => $currency,
                            'product_data' => [
                                'name' => 'UK VAT (20%)',
                                'description' => '20% UK Value Added Tax',
                            ],
                            'unit_amount' => intval(round($taxAmount * 100)),
                        ],
                        'quantity' => 1,
                    ];
                }

                $successUrl = route('pricing.success') . '?session_id={CHECKOUT_SESSION_ID}';
                $cancelUrl  = route('pricing.cancel') . '?session_id={CHECKOUT_SESSION_ID}';

                $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
                    'line_items' => $lineItems,
                    'mode' => 'payment',
                    'success_url' => $successUrl,
                    'cancel_url' => $cancelUrl,
                    'metadata' => [
                        'wp_user_id' => $user->id,
                        'plan_name'  => $planName,
                        'price'      => $totalPrice,
                    ],
                    'payment_intent_data' => [
                        'metadata' => [
                            'wp_user_id' => $user->id,
                            'plan_name'  => $planName,
                            'price'      => $totalPrice,
                        ],
                    ]
                ]);

                if (isset($sessionRes['url'])) {
                    $checkoutUrl = $sessionRes['url'];
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Stripe session error on registration stage 3: ' . $e->getMessage());
            }

            return response()->json([
                'status'       => 'success',
                'message'      => 'Registration completed successfully. Proceeding to membership payment.',
                'checkout_url' => $checkoutUrl,
                'data'         => [
                    'user_id'      => $userId,
                    'stage'        => 3,
                    'is_verified'  => false,
                    'status'       => 'pending_verification',
                    'checkout_url' => $checkoutUrl,
                ]
            ], 200);
        }

        return response()->json([
            'status'  => 'error',
            'code'    => 'invalid_stage',
            'message' => 'Invalid registration stage number. Supported stages are 1, 2, or 3.',
        ], 400);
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
            $hasSpatieRole = $user->hasRole('seller') || $user->hasRole('administrator');
        } catch (\Exception $e) {
            $hasSpatieRole = false;
        }

        $isVendor = ($user->role === 'seller' || $user->role === 'administrator' || $user->role === 'admin' || $hasSpatieRole);

        if (!$isVendor) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'Access denied. Only vendors can log in here.',
            ], 403);
        }

        if ($user->seller_status === 'banned' || $user->pw_user_status === 'banned') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'account_banned',
                'message' => 'Your account has been permanently banned by administration.' . (!empty($user->ban_reason) ? ' Reason: ' . $user->ban_reason : ''),
            ], 403);
        }

        if ($user->seller_status === 'suspended' || $user->pw_user_status === 'suspended') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'account_suspended',
                'message' => 'Your account has been suspended by administration.' . (!empty($user->suspension_reason) ? ' Reason: ' . $user->suspension_reason : ''),
            ], 403);
        }

        $isVerified = ($user->seller_status === 'approved');

        if ($user->role === 'seller' && !$isVerified) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'pending_approval',
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }
        $subsActive = $user->isSubscriptionActive() || empty($user->vendor_subscription_active);

        $fcmToken = $request->input('fcm_token');
        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller login successful.',
            'data'    => [
                'vendor_id'     => $user->id,
                'username'      => $user->email,
                'business_name' => $user->dokan_custom_business_name ?: $user->name,
                'email'         => $user->email,
                'roles'         => [$user->role],
                'is_verified'   => $isVerified,
                'subscription'  => [
                    'active'  => $subsActive,
                    'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                    'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')),
                ],
                'token' => $token,
            ]
        ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $email = $request->input('email', '');

        if (empty($email)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_email',
                'message' => 'Email address is required.',
            ], 400);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'user_not_found',
                'message' => 'No vendor account found with that email address.',
            ], 404);
        }

        if ($user->role !== 'seller' && $user->role !== 'administrator' && $user->role !== 'admin') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'No vendor account found with that email address.',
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
                'message' => 'User ID, current password, and new password are required.',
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

    public function getProfile(Request $request)
    {
        $user = $request->user();
        $subsActive = $user->isSubscriptionActive() || empty($user->vendor_subscription_active);

        $parts = explode(' ', trim($user->name));
        $firstName = $parts[0] ?? '';
        $lastName = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '';

        $settings = $user->dokan_profile_settings ?: [];
        $avatarUrl = $settings['gravatar'] ?? $settings['avatar_url'] ?? 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($user->email)));

        $categories = $user->dokan_custom_product_categories;
        if (is_array($categories)) {
            $categoriesStr = implode(',', $categories);
        } else {
            $categoriesStr = $categories ?: '';
        }

        $profile = [
            'vendor_id'     => $user->id,
            'username'      => $user->email,
            'email'         => $user->email,
            'first_name'    => $firstName,
            'last_name'     => $lastName,
            'display_name'  => $user->name,
            'phone'         => $user->phone ?: '',
            'country'       => $user->country ?: '',
            'is_verified'   => ($user->pw_user_status === 'approved'),
            'seller_status' => $user->seller_status ?: 'pending_verification',
            'avatar_url'    => $avatarUrl,
            'store' => [
                'store_name'  => $user->dokan_store_name ?: $user->dokan_custom_business_name ?: '',
                'store_phone' => $user->phone ?: ($user->billing_phone ?: ''),
                'store_bio'   => $user->dokan_profile_settings['store_seo']['store_meta_description'] ?? '',
                'address'     => $user->dokan_profile_settings['address'] ?? [
                    'street_1' => '',
                    'street_2' => '',
                    'city'     => '',
                    'zip'      => '',
                    'country'  => $user->country ?: 'United Kingdom',
                    'state'    => '',
                ],
                'avatar_url'  => $avatarUrl,
            ],
            'business' => [
                'account_type'  => $user->dokan_custom_account_type ?: 'individual',
                'business_name' => $user->dokan_custom_business_name ?: '',
                'business_type' => $user->dokan_custom_business_type ?: '',
                'tax_id'        => $user->dokan_custom_tax_id ?: '',
                'categories'    => $categoriesStr,
            ],
            'subscription' => [
                'active'  => $subsActive,
                'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')),
            ],
        ];

        return response()->json([
            'status'  => 'success',
            'message' => 'Vendor profile retrieved successfully.',
            'data'    => $profile,
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $settings = $user->dokan_profile_settings ?: [];

        if ($request->has('store_name')) {
            $user->dokan_store_name = $request->input('store_name');
            $user->dokan_custom_business_name = $request->input('store_name');
            $settings['store_name'] = $request->input('store_name');
        }

        if ($request->has('phone')) {
            $user->phone = $request->input('phone');
            $user->billing_phone = $request->input('phone');
            $settings['phone'] = $request->input('phone');
        }

        if ($request->has('store_bio')) {
            $settings['store_seo']['store_meta_description'] = $request->input('store_bio');
        }

        $addressFields = ['street_1', 'street_2', 'city', 'zip', 'country', 'state'];
        $currentAddress = $settings['address'] ?? [];
        foreach ($addressFields as $field) {
            if ($request->has($field)) {
                $currentAddress[$field] = $request->input($field);
            }
        }
        $settings['address'] = $currentAddress;
        $fileKey = null;
        if ($request->hasFile('store_logo')) {
            $fileKey = 'store_logo';
        } elseif ($request->hasFile('avatar')) {
            $fileKey = 'avatar';
        } elseif ($request->hasFile('logo')) {
            $fileKey = 'logo';
        }

        if ($fileKey) {
            $file = $request->file($fileKey);
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('store_logos', $file, $filename);
            $logoUrl = asset('storage/' . $path);
            $settings['store_logo'] = $logoUrl;
            $settings['avatar_url'] = $logoUrl;
            $user->avatar = $logoUrl; // sync to main avatar/logo field if useful

            // Sync with associated Brand model
            $brand = \App\Models\Brand::where('seller_id', $user->id)->first();
            if ($brand) {
                $brand->image_url = $logoUrl;
                $brand->save();
            }
        }


        if ($request->has('first_name') || $request->has('last_name')) {
            $firstName = $request->input('first_name', explode(' ', $user->name)[0] ?? '');
            $lastName = $request->input('last_name', explode(' ', $user->name)[1] ?? '');
            $user->name = trim($firstName . ' ' . $lastName);
        }

        $user->dokan_profile_settings = $settings;
        $user->save();

        return $this->getProfile($request);
    }


    public function updateDeviceToken(Request $request)
    {
        $user = $request->user();
        $deviceToken = $request->input('device_token', '');

        if (empty($deviceToken)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_token',
                'message' => 'device_token is required.',
            ], 400);
        }

        $user->update(['fcm_token' => $deviceToken]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Device token updated successfully.',
        ], 200);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'seller') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized',
                'message' => 'This endpoint only permits deleting vendor accounts.',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Vendor account successfully deleted.',
        ], 200);
    }

    public function getDashboard(Request $request)
    {
        $user = $request->user();
        $subsActive = $user->isSubscriptionActive() || empty($user->vendor_subscription_active);
        $isVerified = ($user->pw_user_status === 'approved');

        $publishedCount = Video::where('seller_id', $user->id)->where('status', 'publish')->count();
        $draftsCount = Video::where('seller_id', $user->id)->where('status', 'draft')->count();

        // Count mock/custom products
        $totalProducts = 0; // We can stub products count or map to orders/videos
        $publishedProducts = 0;

        $followerCount = $user->followed_brands ? count($user->followed_brands) : 0; // or similar
        $supportCasesCount = $user->supportTickets()->count();

        $accountHealth = ($isVerified && $subsActive) ? 'good' : 'action_required';
        if ($user->seller_status === 'suspended') {
            $accountHealth = 'suspended';
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Dashboard data retrieved successfully.',
            'data'    => [
                'vendor_id'           => $user->id,
                'display_name'        => $user->name,
                'is_verified'         => $isVerified,
                'seller_status'       => $user->seller_status ?: 'pending_verification',
                'account_health'      => $accountHealth,
                'follower_count'      => $followerCount,
                'support_cases_count' => $supportCasesCount,
                'brags' => [
                    'published' => $publishedCount,
                    'drafts'    => $draftsCount,
                    'total'     => $publishedCount + $draftsCount,
                ],
                'products' => [
                    'published' => $publishedProducts,
                    'total'     => $totalProducts,
                ],
                'subscription' => [
                    'active'  => $subsActive,
                    'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                    'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')),
                ],
            ],
        ], 200);
    }

    public function getAccountHealth(Request $request)
    {
        $user = $request->user();
        $subsActive = $user->isSubscriptionActive() || empty($user->vendor_subscription_active);
        $isVerified = ($user->pw_user_status === 'approved');

        $healthScore = is_null($user->health_score) ? 100 : (int)$user->health_score;
        $officialWarningsCount = (int)($user->warnings_count ?? 0);

        $videoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();

        $reports = ContentReport::where(function($query) use ($user, $videoIds) {
            $query->where(function($q) use ($videoIds) {
                $q->where('reportable_type', Video::class)
                  ->whereIn('reportable_id', $videoIds);
            })
            ->orWhere(function($q) use ($user) {
                $q->where('reportable_type', User::class)
                  ->where('reportable_id', $user->id);
            });
        })->get();

        $pendingReportsCount = $reports->where('status', 'pending')->count();
        $approvedReportsCount = $reports->where('status', 'approved')->count();

        $sellerStatus = $user->seller_status ?: ($user->pw_user_status ?: 'pending_verification');

        $healthLabel = 'Good Standing';
        if ($sellerStatus === 'banned') {
            $healthLabel = 'Banned';
        } elseif ($sellerStatus === 'suspended') {
            $healthLabel = 'Suspended';
        } elseif ($healthScore >= 90) {
            $healthLabel = 'Good Standing';
        } elseif ($healthScore >= 50) {
            $healthLabel = 'At Risk';
        } else {
            $healthLabel = 'Critical';
        }

        $accountHealth = 'active';
        if ($sellerStatus === 'banned') {
            $accountHealth = 'banned';
        } elseif ($sellerStatus === 'suspended') {
            $accountHealth = 'suspended';
        } elseif (!$isVerified || !$subsActive || $healthScore < 70) {
            $accountHealth = 'action_required';
        }

        $alerts = [];

        if ($sellerStatus === 'banned') {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Account Terminated',
                'message' => 'Your seller account has been permanently banned by administration.' . (!empty($user->ban_reason) ? ' Reason: ' . $user->ban_reason : ''),
            ];
        } elseif ($sellerStatus === 'suspended') {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Account Suspended',
                'message' => 'Your seller account has been suspended by administration.' . (!empty($user->suspension_reason) ? ' Reason: ' . $user->suspension_reason : ''),
            ];
        }

        if (!$isVerified) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Verification Pending',
                'message' => 'Your account is pending identity verification.',
            ];
        }
        if (!$subsActive) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Subscription Inactive',
                'message' => 'Your subscription has expired or is inactive.',
            ];
        }

        // Include official warnings and notifications issued by Admin
        $userNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->whereIn('type', ['warning', 'error', 'danger'])
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        foreach ($userNotifications as $notif) {
            $alerts[] = [
                'id' => $notif->id,
                'type' => $notif->type === 'error' ? 'danger' : $notif->type,
                'title' => $notif->title,
                'message' => $notif->message,
                'created_at' => $notif->created_at ? $notif->created_at->format('Y-m-d') : null,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Account health metrics retrieved successfully.',
            'data'    => [
                'vendor_id'               => $user->id,
                'account_health'          => $accountHealth,
                'health_score'            => $healthScore,
                'health_status_label'     => $healthLabel,
                'is_verified'             => $isVerified,
                'verification_status'     => $sellerStatus,
                'seller_status'           => $sellerStatus,
                'suspension_reason'       => $user->suspension_reason,
                'ban_reason'              => $user->ban_reason,
                'official_warnings_count' => $officialWarningsCount,
                'subscription'            => [
                    'active'  => $subsActive,
                    'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                    'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')),
                ],
                'policy_violations'       => $approvedReportsCount,
                'warnings'                => $officialWarningsCount,
                'under_review_count'      => $pendingReportsCount,
                'total_reports'           => $reports->count(),
                'alerts'                  => $alerts,
            ],
        ], 200);
    }

    public function getAnalytics(Request $request)
    {
        $user = $request->user();
        $filter = $request->input('filter') ?: 'all_time';
        
        $startDate = null;
        $endDate = Carbon::now()->endOfDay();
        
        if ($filter === 'custom') {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
                $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
            }
        } elseif ($filter === 'today') {
            $startDate = Carbon::now()->startOfDay();
        } elseif ($filter === 'yesterday') {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
        } elseif ($filter === 'last_7_days') {
            $startDate = Carbon::now()->subDays(6)->startOfDay();
        } elseif ($filter === 'last_30_days') {
            $startDate = Carbon::now()->subDays(29)->startOfDay();
        } elseif ($filter === 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
        } elseif ($filter === 'last_month') {
            $startDate = Carbon::now()->subMonth()->startOfMonth();
            $endDate = Carbon::now()->subMonth()->endOfMonth();
        } elseif ($filter === 'ytd') {
            $startDate = Carbon::now()->startOfYear();
        }

        $isAdmin = $user->role === 'administrator';

        if ($isAdmin) {
            $videoIds = Video::pluck('id')->toArray();
            $brandIds = \App\Models\Brand::pluck('id')->toArray();
        } else {
            $videoIds = Video::where('seller_id', $user->id)->pluck('id')->toArray();
            $brandIds = \App\Models\Brand::where('seller_id', $user->id)->pluck('id')->toArray();
        }

        // 1. Time-Series Base Queries
        $viewsQuery = \App\Models\VideoView::whereIn('video_id', $videoIds);
        $uniqueViewsQuery = \App\Models\VideoView::whereIn('video_id', $videoIds)->distinct('ip_address');
        $profileVisitsQuery = \App\Models\ProfileVisit::whereIn('brand_id', $brandIds);
        $linkClicksQuery = \App\Models\VideoLinkClick::whereIn('video_id', $videoIds);
        $likesQuery = \App\Models\VideoLike::whereIn('video_id', $videoIds);
        $sharesQuery = \App\Models\VideoShare::whereIn('video_id', $videoIds);
        $claimsQuery = \App\Models\ShnouponClaim::whereIn('video_id', $videoIds);
        $commentsQuery = \App\Models\VideoComment::whereIn('video_id', $videoIds);
        
        // Followers (current total, not time-series)
        $followersCount = 0;
        if (!empty($brandIds)) {
            $usersWithFollows = \App\Models\User::whereNotNull('followed_brands')->get();
            foreach ($usersWithFollows as $u) {
                $followed = is_string($u->followed_brands) ? json_decode($u->followed_brands, true) : $u->followed_brands;
                if (is_array($followed) && count(array_intersect($followed, $brandIds)) > 0) {
                    $followersCount++;
                }
            }
        }
        
        // Saves (current total from users table shnoup_wishlist)
        $totalSaves = 0;
        if (!empty($videoIds)) {
            $usersWithSaves = \App\Models\User::whereNotNull('shnoup_wishlist')->get(['shnoup_wishlist']);
            foreach ($usersWithSaves as $u) {
                $saved = is_string($u->shnoup_wishlist) ? json_decode($u->shnoup_wishlist, true) : $u->shnoup_wishlist;
                if (is_array($saved)) {
                    $totalSaves += count(array_intersect($saved, $videoIds));
                }
            }
        }

        // Apply Date Filters to Queries
        if ($startDate) {
            $viewsQuery->whereBetween('created_at', [$startDate, $endDate]);
            $uniqueViewsQuery->whereBetween('created_at', [$startDate, $endDate]);
            $profileVisitsQuery->whereBetween('created_at', [$startDate, $endDate]);
            $linkClicksQuery->whereBetween('created_at', [$startDate, $endDate]);
            $likesQuery->whereBetween('created_at', [$startDate, $endDate]);
            $sharesQuery->whereBetween('created_at', [$startDate, $endDate]);
            $claimsQuery->whereBetween('created_at', [$startDate, $endDate]);
            $commentsQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        if (!$startDate) {
            // All Time - Use aggregated columns from videos table for historical accuracy
            $totalViews = Video::whereIn('id', $videoIds)->sum('views');
            $totalUniqueViews = Video::whereIn('id', $videoIds)->sum('unique_views');
            $totalProfileVisits = $profileVisitsQuery->count(); // only in profile_visits
            $totalLinkClicks = Video::whereIn('id', $videoIds)->sum('link_clicks'); // Using new link_clicks column
            $totalLikes = Video::whereIn('id', $videoIds)->sum('likes');
            $totalShares = Video::whereIn('id', $videoIds)->sum('shares');
            $totalClaims = Video::whereIn('id', $videoIds)->sum('shnoupon_claims_count');
            $totalComments = Video::whereIn('id', $videoIds)->sum('comments_count');
        } else {
            // Date Range - Count time-series tables
            $totalViews = $viewsQuery->count();
            $totalUniqueViews = $uniqueViewsQuery->count('ip_address');
            $totalProfileVisits = $profileVisitsQuery->count();
            $totalLinkClicks = $linkClicksQuery->count();
            $totalLikes = $likesQuery->count();
            $totalShares = $sharesQuery->count();
            $totalClaims = $claimsQuery->count();
            $totalComments = $commentsQuery->count();
        }

        // 2. Link Clicks Breakdown
        $linksBreakdownQuery = \App\Models\VideoLinkClick::whereIn('video_id', $videoIds)
            ->select('destination_link', DB::raw('count(*) as click_count'))
            ->groupBy('destination_link')
            ->orderByDesc('click_count');
            
        if ($startDate) {
            $linksBreakdownQuery->whereBetween('created_at', [$startDate, $endDate]);
        }
        $linksBreakdown = $linksBreakdownQuery->get();

        // 3. Campaign Metrics (Active during the timeframe)
        $campaignsQuery = \App\Models\Campaign::query();
        if (!$isAdmin) {
            $campaignsQuery->where('seller_id', $user->id);
        }
        if ($startDate) {
            $campaignsQuery->where(function($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function($subQ) use ($startDate, $endDate) {
                      $subQ->where('start_date', '<=', $startDate)
                           ->where('end_date', '>=', $endDate);
                  });
            });
        }
        $campaigns = $campaignsQuery->get();
        
        $campaignSpend = $campaigns->sum('budget');
        
        $campaignViews = 0;
        $campaignClicks = 0;
        foreach ($campaigns as $camp) {
            if (empty($camp->video_ids)) continue;
            
            $cStart = $camp->start_date;
            $cEnd = $camp->end_date;
            
            $effStart = ($startDate && $startDate > $cStart) ? $startDate : $cStart;
            $effEnd = ($endDate && $endDate < $cEnd) ? $endDate : $cEnd;
            
            $campaignViews += \App\Models\VideoView::whereIn('video_id', $camp->video_ids)
                ->whereBetween('created_at', [$effStart, $effEnd])
                ->count();
                
            $campaignClicks += \App\Models\VideoLinkClick::whereIn('video_id', $camp->video_ids)
                ->whereBetween('created_at', [$effStart, $effEnd])
                ->count();
        }
        
        $ctr = $campaignViews > 0 ? round(($campaignClicks / $campaignViews) * 100, 2) : 0;

        // 4. Time-series data for Charts
        $chartData = [
            'labels' => [],
            'views' => [],
            'clicks' => [],
            'likes' => [],
        ];
        
        $chartStartDate = $startDate ?: Carbon::now()->subMonths(6);
        $chartEndDate = $endDate ?: Carbon::now();
        
        $periodDays = $chartStartDate->diffInDays($chartEndDate);
        if ($periodDays <= 31) {
            $dateMap = [];
            for ($i = 0; $i <= $periodDays; $i++) {
                $d = $chartStartDate->copy()->addDays($i)->format('Y-m-d');
                $dateMap[$d] = ['views' => 0, 'clicks' => 0, 'likes' => 0];
            }
            
            $dailyViews = (clone $viewsQuery)
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('date')
                ->pluck('count', 'date');
                
            $dailyClicks = (clone $linkClicksQuery)
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('date')
                ->pluck('count', 'date');
                
            $dailyLikes = (clone $likesQuery)
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('date')
                ->pluck('count', 'date');
                
            foreach ($dailyViews as $date => $count) { if (isset($dateMap[$date])) $dateMap[$date]['views'] = $count; }
            foreach ($dailyClicks as $date => $count) { if (isset($dateMap[$date])) $dateMap[$date]['clicks'] = $count; }
            foreach ($dailyLikes as $date => $count) { if (isset($dateMap[$date])) $dateMap[$date]['likes'] = $count; }
            
            foreach ($dateMap as $date => $metrics) {
                $chartData['labels'][] = Carbon::parse($date)->format('M d');
                $chartData['views'][] = $metrics['views'];
                $chartData['clicks'][] = $metrics['clicks'];
                $chartData['likes'][] = $metrics['likes'];
            }
        } else {
            $periodMonths = $chartStartDate->diffInMonths($chartEndDate);
            $dateMap = [];
            for ($i = 0; $i <= $periodMonths; $i++) {
                $m = $chartStartDate->copy()->addMonths($i)->format('Y-m');
                $dateMap[$m] = ['views' => 0, 'clicks' => 0, 'likes' => 0];
            }
            
            $monthlyViews = (clone $viewsQuery)
                ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('month')
                ->pluck('count', 'month');
                
            $monthlyClicks = (clone $linkClicksQuery)
                ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('month')
                ->pluck('count', 'month');
                
            $monthlyLikes = (clone $likesQuery)
                ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('month')
                ->pluck('count', 'month');
                
            foreach ($monthlyViews as $month => $count) { if (isset($dateMap[$month])) $dateMap[$month]['views'] = $count; }
            foreach ($monthlyClicks as $month => $count) { if (isset($dateMap[$month])) $dateMap[$month]['clicks'] = $count; }
            foreach ($monthlyLikes as $month => $count) { if (isset($dateMap[$month])) $dateMap[$month]['likes'] = $count; }
            
            foreach ($dateMap as $month => $metrics) {
                $chartData['labels'][] = Carbon::parse($month . '-01')->format('M Y');
                $chartData['views'][] = $metrics['views'];
                $chartData['clicks'][] = $metrics['clicks'];
                $chartData['likes'][] = $metrics['likes'];
            }
        }
        // 5. Video Performance Table Data
        $videoViewsMap = [];
        $videoLikesMap = [];
        $videoClicksMap = [];

        if ($startDate) {
            $videoViewsMap = (clone $viewsQuery)->select('video_id', DB::raw('count(*) as count'))->groupBy('video_id')->pluck('count', 'video_id')->toArray();
            $videoLikesMap = (clone $likesQuery)->select('video_id', DB::raw('count(*) as count'))->groupBy('video_id')->pluck('count', 'video_id')->toArray();
            $videoClicksMap = (clone $linkClicksQuery)->select('video_id', DB::raw('count(*) as count'))->groupBy('video_id')->pluck('count', 'video_id')->toArray();
        }

        $videosQueryForList = Video::query();
        if (!$isAdmin) {
            $videosQueryForList->where('seller_id', $user->id);
        }

        $videosList = $videosQueryForList->orderBy('id', 'desc')->get()->map(function($v) use ($startDate, $videoViewsMap, $videoLikesMap, $videoClicksMap) {
            $thumbnailUrl = $v->thumbnail_url ?: '';
            if (empty($thumbnailUrl) && $v->thumbnail_media_id) {
                $thumbMedia = \App\Models\MediaUpload::find($v->thumbnail_media_id);
                if ($thumbMedia && $thumbMedia->url) {
                    $thumbnailUrl = $thumbMedia->url;
                }
            }
            return [
                'id' => $v->id,
                'title' => $v->caption ?: 'SHNOUP #' . $v->id,
                'thumbnail_url' => $thumbnailUrl,
                'views' => $startDate ? ($videoViewsMap[$v->id] ?? 0) : $v->views,
                'likes' => $startDate ? ($videoLikesMap[$v->id] ?? 0) : $v->likes,
                'link_clicks' => $startDate ? ($videoClicksMap[$v->id] ?? 0) : ($v->link_clicks ?: $v->clicks),
                'status' => $v->status,
                'created_at' => $v->created_at ? $v->created_at->format('M d, Y') : '',
            ];
        })->toArray();

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'filter' => $filter,
                'start_date' => $startDate ? $startDate->format('Y-m-d') : null,
                'end_date' => $endDate ? $endDate->format('Y-m-d') : null,
                
                // KPIs
                'total_views' => $totalViews,
                'unique_views' => $totalUniqueViews,
                'profile_visits' => $totalProfileVisits,
                'followers' => $followersCount,
                'link_clicks' => $totalLinkClicks,
                'likes' => $totalLikes,
                'shares' => $totalShares,
                'saves' => $totalSaves,
                'claims' => $totalClaims,
                'comments' => $totalComments,
                
                // Link Breakdown
                'links_breakdown' => $linksBreakdown,
                
                // Campaigns
                'campaign_views' => $campaignViews,
                'campaign_clicks' => $campaignClicks,
                'campaign_spend' => $campaignSpend,
                'campaign_ctr' => $ctr,
                
                // Chart
                'chart_data' => $chartData,
                
                // Video List for Table
                'videos_list' => $videosList,
            ],
        ], 200);
    }

    public function getPaymentHistory(Request $request)
    {
        $user = $request->user();
        
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [];
        foreach ($orders as $order) {
            $data[] = [
                'order_id' => $order->id,
                'type'     => $order->type, // e.g. 'subscription', 'boost', 'product'
                'status'   => $order->status,
                'total'    => $order->total,
                'currency' => $order->currency,
                'date'     => $order->created_at->format('Y-m-d H:i:s'),
                'invoice_url' => url('/invoices/' . $order->id . '?download=1'),
            ];
        }

        return response()->json([
            'status'  => 'success',
            'data'    => $data,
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

        // Resolve user if exists
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_credentials',
                'message' => 'No seller account found with that email address.',
            ], 404);
        }

        // Check if they have the seller / admin role
        try {
            $hasSpatieRole = $user->hasRole('seller') || $user->hasRole('administrator');
        } catch (\Exception $e) {
            $hasSpatieRole = false;
        }

        $isVendor = ($user->role === 'seller' || $user->role === 'administrator' || $user->role === 'admin' || $hasSpatieRole);

        if (!$isVendor) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'Access denied. Only vendors can log in here.',
            ], 403);
        }

        // Check if seller is approved/verified
        $isVerified = ($user->pw_user_status === 'approved' || $user->seller_status === 'approved');

        if ($user->role === 'seller' && !$isVerified) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'pending_approval',
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }

        // Generate 6-digit code
        $code = strval(rand(100000, 999999));
        
        // Store in cache for 10 minutes (600 seconds) using a unique prefix for vendors
        $cacheKey = 'shnoup_vendor_otp_' . md5($email);
        Cache::put($cacheKey, [
            'code' => $code,
            'expiry' => time() + 600
        ], 600);

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }

            $username = $user->name ?: strstr($email, '@', true);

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
            Mail::send('emails.otp_login_seller', [
                'code' => $code,
                'username' => $username,
                'device' => $device,
                'location' => 'Surat, Gujarat, India',
                'requested_on' => $requestedOn
            ], function ($message) use ($email) {
                $message->to($email)->subject('Your SHNOUP Seller Access Code');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::info("Vendor Mail send failed: " . $e->getMessage());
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

        $cacheKey = 'shnoup_vendor_otp_' . md5($email);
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

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_user',
                'message' => 'No seller account found with that email address.',
            ], 404);
        }

        try {
            $hasSpatieRole = $user->hasRole('seller') || $user->hasRole('administrator');
        } catch (\Exception $e) {
            $hasSpatieRole = false;
        }

        $isVendor = ($user->role === 'seller' || $user->role === 'administrator' || $user->role === 'admin' || $hasSpatieRole);

        if (!$isVendor) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'unauthorized_role',
                'message' => 'Access denied. Only vendors can log in here.',
            ], 403);
        }

        $isVerified = ($user->pw_user_status === 'approved' || $user->seller_status === 'approved');

        if ($user->role === 'seller' && !$isVerified) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'pending_approval',
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }

        $subsActive = $user->isSubscriptionActive() || empty($user->vendor_subscription_active);

        $fcmToken = $request->input('fcm_token');
        if (!empty($fcmToken)) {
            $user->update(['fcm_token' => $fcmToken]);
        }

        $token = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Seller login successful.',
            'data'    => [
                'vendor_id'     => $user->id,
                'username'      => $user->email,
                'business_name' => $user->dokan_custom_business_name ?: $user->name,
                'email'         => $user->email,
                'roles'         => [$user->role],
                'is_verified'   => $isVerified,
                'subscription'  => [
                    'active'  => $subsActive,
                    'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                    'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')),
                ],
                'token' => $token,
            ]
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

    public function updateProfileImage(Request $request)
    {
        $user = $request->user();

        if (!$request->hasFile('image')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No image file provided.',
            ], 400);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB limit
        ]);

        $path = $request->file('image')->store('avatars', 'public');
        $settings = $user->dokan_profile_settings ?: [];
        $settings['avatar_url'] = url('storage/' . $path);
        
        $user->dokan_profile_settings = $settings;
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Profile image updated successfully.',
            'data'    => [
                'avatar_url' => $settings['avatar_url'],
            ],
        ], 200);
    }
}
