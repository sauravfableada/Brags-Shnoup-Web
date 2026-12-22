<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JwtAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');

        if (empty($authHeader) || stripos($authHeader, 'Bearer ') !== 0) {
            // Check if web auth is available (session)
            if (Auth::guard('web')->check()) {
                Auth::login(Auth::guard('web')->user());
                return $next($request);
            }
            
            return response()->json([
                'status'  => 'error',
                'code'    => 'jwt_missing',
                'message' => 'Authorization header with Bearer token is required.',
            ], 401);
        }

        $token = substr($authHeader, 7);
        
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'jwt_malformed',
                'message' => 'Malformed token.',
            ], 401);
        }

        // Validate token using Passport guard
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'jwt_invalid_signature',
                'message' => 'Token signature is invalid or expired.',
            ], 401);
        }

        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'jwt_no_user',
                'message' => 'User associated with this token was not found.',
            ], 401);
        }

        Auth::login($user);

        return $next($request);
    }
}
