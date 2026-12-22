<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private static function base64url_encode($data) {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    public static function getAccessToken()
    {
        $config = null;

        // 1. Try to read from the database setting first
        $dbJson = \App\Models\Setting::get('firebase_service_account_json');
        if ($dbJson) {
            $config = json_decode($dbJson, true);
        }

        // 2. Fall back to on-disk files if DB setting is empty or invalid
        if (empty($config) || !isset($config['private_key']) || !isset($config['client_email'])) {
            $jsonPaths = [
                base_path('brags-swipe-b41435af6ad3.json'),
                base_path('../recepies_veggies/brags-swipe-b41435af6ad3.json'),
                base_path('../brags-swipe-b41435af6ad3.json'),
            ];

            $jsonPath = null;
            foreach ($jsonPaths as $path) {
                if (file_exists($path)) {
                    $jsonPath = $path;
                    break;
                }
            }

            if ($jsonPath) {
                $config = json_decode(file_get_contents($jsonPath), true);
            }
        }

        if (empty($config) || !isset($config['private_key']) || !isset($config['client_email'])) {
            return null;
        }

        $privateKey = $config['private_key'];
        $clientEmail = $config['client_email'];

        $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
        $now = time();
        $payload = json_encode([
            'iss'   => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud'   => 'https://oauth2.googleapis.com/token',
            'exp'   => $now + 3600,
            'iat'   => $now
        ]);

        $encodedHeader = self::base64url_encode($header);
        $encodedPayload = self::base64url_encode($payload);
        $signatureInput = $encodedHeader . '.' . $encodedPayload;

        $signature = '';
        try {
            if (!@openssl_sign($signatureInput, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                return null;
            }
        } catch (\Throwable $e) {
            Log::error("FCM sign error: " . $e->getMessage());
            return null;
        }

        $encodedSignature = self::base64url_encode($signature);
        $jwt = $signatureInput . '.' . $encodedSignature;

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt
        ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json('access_token');
    }

    public static function send(int $userId, string $title, string $bodyText, array $customData = [])
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return false;
        }

        // 1. Create a database notification record for the user
        try {
            \App\Models\Notification::create([
                'user_id' => $userId,
                'title'   => $title,
                'message' => $bodyText,
                'type'    => 'info',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {
            Log::error("Notification: Failed to save DB notification: " . $e->getMessage());
        }

        // 2. Check if push notifications are enabled globally
        if (\App\Models\Setting::get('enable_push_notifications', 'yes') !== 'yes') {
            Log::info("FCM: Push notifications are globally disabled.");
            return false;
        }

        if (empty($user->fcm_token)) {
            return false;
        }

        $accessToken = self::getAccessToken();
        if (!$accessToken) {
            Log::error("FCM: Credentials service account JSON missing or invalid.");
            return false;
        }

        // Try to read project_id from service account config dynamically
        $projectId = 'brags-swipe';
        
        $dbJson = \App\Models\Setting::get('firebase_service_account_json');
        $config = $dbJson ? json_decode($dbJson, true) : null;
        
        if (!empty($config) && isset($config['project_id'])) {
            $projectId = $config['project_id'];
        } else {
            $jsonPaths = [
                base_path('brags-swipe-b41435af6ad3.json'),
                base_path('../recepies_veggies/brags-swipe-b41435af6ad3.json'),
                base_path('../brags-swipe-b41435af6ad3.json'),
            ];
            foreach ($jsonPaths as $path) {
                if (file_exists($path)) {
                    $fileConfig = json_decode(file_get_contents($path), true);
                    if (!empty($fileConfig) && isset($fileConfig['project_id'])) {
                        $projectId = $fileConfig['project_id'];
                        break;
                    }
                }
            }
        }

        $payload = [
            'message' => [
                'token' => $user->fcm_token,
                'notification' => [
                    'title' => $title,
                    'body'  => $bodyText
                ]
            ]
        ];

        if (!empty($customData)) {
            $payload['message']['data'] = array_map('strval', $customData);
        }

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $response = Http::withToken($accessToken)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error("FCM: Push Dispatch failed: " . $response->body());
            return false;
        }

        return true;
    }

    public static function notifySellersForOrder(\App\Models\Order $order)
    {
        $sellerItems = [];
        foreach ($order->items as $item) {
            $video = \App\Models\Video::find($item->product_id);
            if (!$video) {
                $video = \App\Models\Video::whereJsonContains('product_ids', $item->product_id)->first();
            }
            if ($video && $video->seller_id > 0) {
                $sellerItems[$video->seller_id][] = $video;
            }
        }

        foreach ($sellerItems as $sellerId => $videos) {
            $count = count($videos);
            $videoTitle = $videos[0]->caption ?: 'Brag #' . $videos[0]->id;
            $msg = $count > 1 
                ? "A customer ordered {$count} of your items." 
                : "A customer ordered your item '{$videoTitle}'.";
            
            self::send(
                $sellerId,
                'New Order Received',
                $msg,
                [
                    'type'     => 'new_order',
                    'order_id' => (string) $order->id,
                ]
            );
        }
    }
}
