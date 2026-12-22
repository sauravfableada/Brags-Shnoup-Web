<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureGrowthPartner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'unauthenticated',
                    'message' => 'Authentication required.',
                ], 401);
            }

            return redirect()->route('partner.login')->with('error', 'Please log in to access your partner portal.');
        }

        $user = Auth::user();

        // Check if user has growth partner profile
        $partner = $user->growthPartner;

        if (!$partner) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'not_a_partner',
                    'message' => 'Access denied. You do not have a Growth Partner profile.',
                ], 403);
            }

            Auth::logout();
            return redirect()->route('partner.login')->with('error', 'Access denied. You do not have a Growth Partner profile.');
        }

        if ($partner->status !== 'active') {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('wp-json/*')) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'partner_inactive',
                    'message' => 'Your Growth Partner account is currently disabled. Please contact administration.',
                ], 403);
            }

            Auth::logout();
            return redirect()->route('partner.login')->with('error', 'Your Growth Partner account is currently disabled. Please contact administration.');
        }

        return $next($request);
    }
}
