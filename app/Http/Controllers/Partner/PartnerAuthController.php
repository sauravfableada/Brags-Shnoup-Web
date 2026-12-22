<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class PartnerAuthController extends Controller
{
    /**
     * Display the dedicated Growth Partner login view.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->growthPartner && $user->growthPartner->status === 'active') {
                return redirect()->route('partner.dashboard');
            }
        }

        return view('partner.auth.login');
    }

    /**
     * Send email OTP to Growth Partner.
     */
    public function requestOtp(Request $request)
    {
        $email = trim(strtolower($request->input('email', '')));

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid email address.',
            ], 400);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email address.',
            ], 404);
        }

        $partner = $user->growthPartner;

        if (!$partner) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. This login is exclusively for registered Growth Partners.',
            ], 403);
        }

        if ($partner->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your Growth Partner account has been deactivated. Please contact administration.',
            ], 403);
        }

        // Generate 6-digit OTP code
        $code = strval(rand(100000, 999999));
        $cacheData = [
            'code'   => $code,
            'expiry' => time() + 600,
        ];

        // Cache for 10 minutes
        Cache::put('shnoup_partner_otp_' . md5($email), $cacheData, 600);

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }

            $username = $user->name ?: 'Partner';
            $requestedOn = now()->format('d M Y, h:i A');

            Mail::send('emails.partner_otp_login', [
                'code'         => $code,
                'email'        => $email,
                'username'     => $username,
                'requested_on' => $requestedOn,
            ], function ($message) use ($email) {
                $message->to($email)->subject('Your SHNOUP Growth Partner Login Code');
            });
        } catch (\Throwable $e) {
            Log::error('Partner OTP mail send failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'A 6-digit verification code has been sent to ' . $email,
            'debug_code' => config('app.debug') ? $code : null,
        ]);
    }

    /**
     * Verify email OTP and authenticate Growth Partner.
     */
    public function verifyOtp(Request $request)
    {
        $email = trim(strtolower($request->input('email', '')));
        $code = trim($request->input('code', ''));
        $remember = $request->boolean('remember', true);

        if (empty($email) || empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Email and 6-digit verification code are required.',
            ], 400);
        }

        $cacheKey = 'shnoup_partner_otp_' . md5($email);
        $cachedData = Cache::get($cacheKey);

        if (!$cachedData || $cachedData['code'] !== $code || time() > $cachedData['expiry']) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired verification code. Please request a new one.',
            ], 400);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !$user->growthPartner || $user->growthPartner->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Account is not an active Growth Partner.',
            ], 403);
        }

        // Clean up OTP cache
        Cache::forget($cacheKey);

        // Authenticate user
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return response()->json([
            'success'  => true,
            'message'  => 'Verification successful! Redirecting to Partner Portal...',
            'redirect' => route('partner.dashboard'),
        ]);
    }

    /**
     * Handle standard password authentication for Growth Partners (fallback / direct).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            $partner = $user->growthPartner;

            if (!$partner) {
                Auth::logout();
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Access denied. This portal is exclusively for registered Growth Partners.']);
            }

            if ($partner->status !== 'active') {
                Auth::logout();
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Your Growth Partner account has been deactivated. Please contact administration.']);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('partner.dashboard'))
                ->with('success', 'Welcome back, ' . ($user->name ?: 'Partner') . '!');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email address or password.']);
    }

    /**
     * Log the partner out of the web portal.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('partner.login')
            ->with('success', 'You have been logged out successfully.');
    }
}
