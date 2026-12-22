<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Setting;

class StripeService
{
    public static function request(string $endpoint, array $params = [], string $method = 'POST')
    {
        // Priority: settings DB table → env → config
        $secretKey = Setting::get('stripe_secret', '');
        if (empty($secretKey)) {
            $secretKey = env('SHNOUP_STRIPE_SECRET_KEY', '');
        }
        if (empty($secretKey)) {
            $secretKey = config('services.stripe.secret', '');
        }

        $url = 'https://api.stripe.com' . $endpoint;
        $headers = [
            'Authorization' => 'Bearer ' . $secretKey,
        ];

        $response = Http::withHeaders($headers);

        if (strtoupper($method) === 'POST') {
            $response = $response->asForm()->post($url, $params);
        } elseif (strtoupper($method) === 'GET') {
            $response = $response->get($url, $params);
        } elseif (strtoupper($method) === 'DELETE') {
            $response = $response->delete($url, $params);
        }

        if ($response->failed()) {
            $body = $response->json();
            $errorMsg = $body['error']['message'] ?? 'Unknown Stripe error.';
            return [
                'error' => true,
                'message' => $errorMsg,
                'status' => $response->status(),
                'raw' => $body
            ];
        }

        return $response->json();
    }
}
