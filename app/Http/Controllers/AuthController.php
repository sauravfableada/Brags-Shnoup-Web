<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.',
            ], 401);
        }

        // Prevent non-admin and non-seller from logging into the admin portal
        if (!in_array($user->role, ['administrator', 'seller'])) {
            return response()->json([
                'success' => false,
                'message' => 'User not validate: You do not have permission to access the admin portal.',
            ], 403);
        }

        // Check seller approval status
        if ($user->role === 'seller' && $user->seller_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }

        // For business users (sellers): require email OTP verification
        if ($user->role === 'seller') {
            // Generate 6-digit code
            $code = strval(rand(100000, 999999));
            $cacheData = [
                'code'     => $code,
                'user_id'  => $user->id,
                'remember' => $request->boolean('remember'),
                'expiry'   => time() + 600,
            ];

            \Illuminate\Support\Facades\Cache::put('shnoup_web_login_2fa_' . md5($user->email), $cacheData, 600);
            \Illuminate\Support\Facades\Cache::put('shnoup_web_otp_' . md5($user->email), $cacheData, 600);

            try {
                if (function_exists('configureMailSettings')) {
                    configureMailSettings();
                }
                $username = $user->name ?: strstr($user->email, '@', true);
                $requestedOn = now()->timezone('Asia/Kolkata')->format('d M Y, h:i A');

                \Illuminate\Support\Facades\Mail::send('emails.otp_login_seller', [
                    'code'         => $code,
                    'username'     => $username,
                    'device'       => 'Web Browser',
                    'location'     => 'Web Panel',
                    'requested_on' => $requestedOn,
                ], function ($message) use ($user) {
                    $message->to($user->email)->subject('Your SHNOUP Access Code');
                });
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::info("Web Login 2FA Mail send failed: " . $e->getMessage());
            }

            return response()->json([
                'success'      => true,
                'requires_otp' => true,
                'email'        => $user->email,
                'csrf_token'   => csrf_token(),
                'message'      => 'A 6-digit verification code has been sent to ' . $user->email . '.',
                'debug_code'   => config('app.debug') ? $code : null,
            ]);
        }

        // For administrator: log in directly
        Auth::login($user, $request->boolean('remember'));

            $request->session()->regenerate();

            // Create a login notification visible only to this user
            $ip        = $request->ip();
            $browser   = $this->parseBrowser($request->userAgent());
            $loginTime = now()->format('d M Y, h:i A');

            \App\Models\Notification::create([
                'user_id'      => $user->id,
                'type'         => 'info',
                'title'        => 'New Login Detected',
                'message'      => "You logged in on {$loginTime} from IP {$ip} using {$browser}.",
                'icon'         => 'fa-solid fa-right-to-bracket',
                'action_url'   => null,
                'action_label' => null,
                'is_read'      => false,
            ]);

            $token = $user->createToken('authToken')->accessToken;

            return response()->json([
                'success'  => true,
                'message'  => 'Login successful',
                'redirect' => '/dashboard',
                'token'    => $token,
            ]);
    }

    public function socialLogin(Request $request)
    {
        $socialProvider = $request->input('social_provider', '');
        $socialId = $request->input('social_id', '');
        $email = $request->input('email', '');
        $fullName = $request->input('full_name', '');

        if (empty($socialProvider) || empty($socialId) || empty($email)) {
            return response()->json([
                'success' => false,
                'message' => 'social_provider, social_id, and email are required.',
            ], 400);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            // Create a new seller if they don't exist
            $user = User::create([
                'name' => $fullName ?: explode('@', $email)[0],
                'email' => $email,
                'password' => Hash::make(\Illuminate\Support\Str::random(16)),
                'role' => 'seller',
                'seller_status' => 'approved',
                'dokan_custom_account_type' => 'individual',
                'registration_stage' => 1,
            ]);
            $user->assignRole('seller');
        }

        // Restrict login to only sellers and administrators
        if (!in_array($user->role, ['seller', 'administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only sellers and administrators can login here.',
            ], 403);
        }

        // Check seller approval status
        if ($user->role === 'seller' && $user->seller_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }

        Auth::login($user, true); // login and remember
        $request->session()->regenerate();

        // Create a login notification visible only to this user
        $ip        = $request->ip();
        $browser   = $this->parseBrowser($request->userAgent());
        $loginTime = now()->format('d M Y, h:i A');

        \App\Models\Notification::create([
            'user_id'      => $user->id,
            'type'         => 'info',
            'title'        => 'New Social Login Detected',
            'message'      => "You logged in via {$socialProvider} on {$loginTime} from IP {$ip} using {$browser}.",
            'icon'         => 'fa-solid fa-right-to-bracket',
            'action_url'   => null,
            'action_label' => null,
            'is_read'      => false,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Login successful',
            'redirect' => '/dashboard',
        ]);
    }

    public function showOtpLoginForm()
    {
        return view('auth.login_otp');
    }

    public function requestLoginOtp(Request $request)
    {
        $email = $request->input('email', '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'A valid email address is required.',
            ], 400);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with that email address.',
            ], 404);
        }

        // Restrict login to only sellers and administrators
        if (!in_array($user->role, ['seller', 'administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only sellers and administrators can login here.',
            ], 403);
        }

        // Check seller approval status
        if ($user->role === 'seller' && $user->seller_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is pending admin approval. You do not have permission to login yet.',
            ], 403);
        }

        // Generate 6-digit code
        $code = strval(rand(100000, 999999));
        $cacheData = [
            'code'   => $code,
            'expiry' => time() + 600,
        ];

        // Store in cache for 10 minutes
        \Illuminate\Support\Facades\Cache::put('shnoup_web_otp_' . md5($email), $cacheData, 600);
        \Illuminate\Support\Facades\Cache::put('shnoup_web_login_2fa_' . md5($email), $cacheData, 600);

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            $username = $user->name ?: strstr($email, '@', true);
            $agent = $request->header('User-Agent', 'Unknown Device');
            $requestedOn = now()->timezone('Asia/Kolkata')->format('d M Y, h:i A');

            // Send HTML email
            \Illuminate\Support\Facades\Mail::send('emails.otp_login_seller', [
                'code' => $code,
                'username' => $username,
                'device' => 'Web Browser',
                'location' => 'Web Panel',
                'requested_on' => $requestedOn
            ], function ($message) use ($email) {
                $message->to($email)->subject('Your SHNOUP Access Code');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::info("Web OTP Mail send failed: " . $e->getMessage());
        }

        return response()->json([
            'success'    => true,
            'message'    => 'Access code sent successfully to ' . $email,
            'csrf_token' => csrf_token(),
            'debug_code' => $code,
        ], 200);
    }

    public function verifyLoginOtp(Request $request)
    {
        $email = trim($request->input('email', ''));
        $code = trim($request->input('code', ''));

        if (empty($email) || empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Email and code are required.',
            ], 400);
        }

        $cacheKey = 'shnoup_web_login_2fa_' . md5($email);
        $cachedData = \Illuminate\Support\Facades\Cache::get($cacheKey);

        if (!$cachedData) {
            $cacheKey = 'shnoup_web_otp_' . md5($email);
            $cachedData = \Illuminate\Support\Facades\Cache::get($cacheKey);
        }

        if (!$cachedData) {
            return response()->json([
                'success' => false,
                'message' => 'Login code expired or invalid. Please request a new one.',
            ], 400);
        }

        if ($cachedData['code'] !== $code || (isset($cachedData['expiry']) && $cachedData['expiry'] < time())) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired login code.',
            ], 400);
        }

        // Clear the codes after successful verification
        \Illuminate\Support\Facades\Cache::forget('shnoup_web_otp_' . md5($email));
        \Illuminate\Support\Facades\Cache::forget('shnoup_web_login_2fa_' . md5($email));

        $user = User::where('email', $email)->first();

        if (!$user || !in_array($user->role, ['seller', 'administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found or invalid role.',
            ], 404);
        }

        if ($user->role === 'seller' && $user->seller_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is pending admin approval.',
            ], 403);
        }

        $remember = isset($cachedData['remember']) ? (bool) $cachedData['remember'] : $request->boolean('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $ip        = $request->ip();
        $browser   = $this->parseBrowser($request->userAgent());
        $loginTime = now()->format('d M Y, h:i A');

        \App\Models\Notification::create([
            'user_id'      => $user->id,
            'type'         => 'info',
            'title'        => 'New OTP Login Detected',
            'message'      => "You logged in via OTP on {$loginTime} from IP {$ip} using {$browser}.",
            'icon'         => 'fa-solid fa-right-to-bracket',
            'action_url'   => null,
            'action_label' => null,
            'is_read'      => false,
        ]);

        $token = $user->createToken('authToken')->accessToken;

        return response()->json([
            'success'    => true,
            'message'    => 'Login successful',
            'redirect'   => '/dashboard',
            'token'      => $token,
            'csrf_token' => csrf_token(),
        ]);
    }

    /**
     * Extract a short, human-readable browser name from a User-Agent string.
     */
    private function parseBrowser(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'Unknown Browser';
        }

        $browsers = [
            'Edg'     => 'Microsoft Edge',
            'OPR'     => 'Opera',
            'Chrome'  => 'Chrome',
            'Firefox' => 'Firefox',
            'Safari'  => 'Safari',
            'MSIE'    => 'Internet Explorer',
            'Trident' => 'Internet Explorer',
        ];

        foreach ($browsers as $key => $name) {
            if (str_contains($userAgent, $key)) {
                return $name;
            }
        }

        return 'Unknown Browser';
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:255', 'unique:users'],
            'country' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $countryCode = (strtolower($request->country) === 'united kingdom' || strtolower($request->country) === 'uk') ? 'GB' : substr(strtoupper($request->country), 0, 2);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'seller',
            'phone' => $request->phone,
            'billing_phone' => $request->phone,
            'dokan_store_phone' => $request->phone,
            'country' => $request->country,
            'country_code' => $countryCode,
            'pw_user_status' => 'pending',
            'seller_status' => 'pending_verification',
            'dokan_enable_selling' => 'no',
            'registration_stage' => 1,
        ]);

        $user->assignRole('seller');

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Please log in.',
            'redirect' => '/'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with that email address.',
            ], 404);
        }

        // Restrict password resets to sellers and administrators
        if (!in_array($user->role, ['seller', 'administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. You do not have permission to reset password for this portal.',
            ], 403);
        }

        // Generate token
        $token = \Illuminate\Support\Str::random(64);

        // Store or update in password_reset_tokens
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => \Illuminate\Support\Facades\Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);
        $username = $user->name ?: strstr($email, '@', true);

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }

            \Illuminate\Support\Facades\Mail::send('emails.password_reset', [
                'resetUrl' => $resetUrl,
                'username' => $username,
                'email' => $email,
                'requestedOn' => now()->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            ], function ($message) use ($email) {
                $message->to($email)->subject('Reset Your SHNOUP Password');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Password reset mail failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send password reset email: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Password reset link has been sent to your email address.',
        ]);
    }

    public function showResetPasswordForm(Request $request)
    {
        $token = $request->query('token', '');
        $email = $request->query('email', '');
        return view('auth.reset_password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $tokenData = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$tokenData) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired password reset link.',
            ], 400);
        }

        if (!\Illuminate\Support\Facades\Hash::check($request->token, $tokenData->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired password reset link.',
            ], 400);
        }

        // 60 minutes expiry check
        if (\Carbon\Carbon::parse($tokenData->created_at)->addMinutes(60)->isPast()) {
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'success' => false,
                'message' => 'This password reset link has expired. Please request a new one.',
            ], 400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        // Update password
        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        // Delete token
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Security Notification
        $ip = $request->ip();
        $browser = $this->parseBrowser($request->userAgent());
        $resetTime = now()->format('d M Y, h:i A');

        \App\Models\Notification::create([
            'user_id' => $user->id,
            'type' => 'warning',
            'title' => 'Password Changed',
            'message' => "Your password was successfully reset on {$resetTime} from IP {$ip} using {$browser}.",
            'icon' => 'fa-solid fa-key',
            'action_url' => null,
            'action_label' => null,
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully! Redirecting to login...',
            'redirect' => route('login'),
        ]);
    }
}
