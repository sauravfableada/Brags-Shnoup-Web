<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class DbTestController extends Controller
{
    public function index()
    {
        $results = [];

        // 1. Test Primary Database
        try {
            $dbName = DB::connection('mysql')->getDatabaseName();
            DB::connection('mysql')->getPdo();
            $results['mysql'] = [
                'label' => 'Primary Database (mysql)',
                'status' => true,
                'message' => "Successfully connected to database: " . $dbName,
            ];
        } catch (\Exception $e) {
            $results['mysql'] = [
                'label' => 'Primary Database (mysql)',
                'status' => false,
                'message' => "Connection failed: " . $e->getMessage(),
            ];
        }

        // 2. Test WooCommerce API
        try {
            $url = env('BRAGS_STORE_URL', 'https://brags.co.uk');
            $key = env('BRAGS_CONSUMER_KEY');
            $secret = env('BRAGS_CONSUMER_SECRET');

            if (empty($key) || empty($secret)) {
                throw new \Exception("WooCommerce API keys are missing in .env file");
            }

            // Call the WooCommerce API
            $response = Http::withoutVerifying()
                            ->withBasicAuth($key, $secret)
                            ->timeout(10)
                            ->get($url . '/wp-json/wc/v3/system_status');

            if ($response->successful()) {
                $siteName = $response->json('environment.site_name') ?? 'Brags';
                $results['brags_api'] = [
                    'label' => 'WooCommerce API (Brags)',
                    'status' => true,
                    'message' => "Successfully connected to WooCommerce API! Site name: " . $siteName,
                ];
            } else {
                throw new \Exception("API Error: HTTP " . $response->status() . " - " . $response->body());
            }
        } catch (\Exception $e) {
            $results['brags_api'] = [
                'label' => 'WooCommerce API (Brags)',
                'status' => false,
                'message' => "Connection failed: " . $e->getMessage(),
            ];
            Log::error("WooCommerce API Test Failed: " . $e->getMessage());
        }

        return view('admin.db-test.index', compact('results'));
    }
}
