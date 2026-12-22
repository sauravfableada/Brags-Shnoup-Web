<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'SHNOUP'),
            'site_email' => Setting::get('site_email', 'info@shnoup.com'),
            'mail_host' => Setting::get('mail_host', ''),
            'mail_port' => Setting::get('mail_port', ''),
            'mail_username' => Setting::get('mail_username', ''),
            'mail_password' => Setting::get('mail_password', ''),
            'mail_encryption' => Setting::get('mail_encryption', 'tls'),
            'mail_from_address' => Setting::get('mail_from_address', ''),
            'mail_from_name' => Setting::get('mail_from_name', ''),
            'stripe_key' => Setting::get('stripe_key', ''),
            'stripe_secret' => Setting::get('stripe_secret', ''),
            'stripe_webhook_secret' => Setting::get('stripe_webhook_secret', ''),
            'razorpay_key_id' => Setting::get('razorpay_key_id', ''),
            'razorpay_key_secret' => Setting::get('razorpay_key_secret', ''),
            
            // New settings from UI screenshot request
            'fb_pixel_id' => Setting::get('fb_pixel_id', ''),
            'fb_app_id' => Setting::get('fb_app_id', ''),
            'fb_access_token' => Setting::get('fb_access_token', ''),
            'google_conversion_id' => Setting::get('google_conversion_id', ''),
            'google_tag_id' => Setting::get('google_tag_id', ''),
            'instagram_feed_token' => Setting::get('instagram_feed_token', ''),
            'whatsapp_api_key' => Setting::get('whatsapp_api_key', ''),
            'whatsapp_phone_number_id' => Setting::get('whatsapp_phone_number_id', ''),
            'enable_push_notifications' => Setting::get('enable_push_notifications', 'yes'),
            'invoice_company_name' => Setting::get('invoice_company_name', 'SHNOUP Ltd.'),
            'invoice_company_address' => Setting::get('invoice_company_address', ''),
            'invoice_vat_number' => Setting::get('invoice_vat_number', ''),
            'invoice_vat_rate' => Setting::get('invoice_vat_rate', '20'),
            'invoice_vat_type' => Setting::get('invoice_vat_type', 'percentage'),
            'site_logo' => Setting::get('site_logo', ''),
            'site_favicon' => Setting::get('site_favicon', ''),
            'firebase_service_account_json' => Setting::get('firebase_service_account_json', ''),
            'app_mode' => Setting::get('app_mode', 'live'),
            'default_growth_partner_commission_percentage' => Setting::get('default_growth_partner_commission_percentage', '50.00'),
            'web_cards_enabled' => Setting::get('web_cards_enabled', '1'),
            'web_search_provider' => Setting::get('web_search_provider', 'openai'),
            'web_search_api_key' => Setting::get('web_search_api_key', ''),
            'web_search_openai_model' => Setting::get('web_search_openai_model', 'gpt-4o-mini'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            'site_name',
            'site_email',
            'mail_host',
            'mail_port',
            'mail_username',
            'mail_password',
            'mail_encryption',
            'mail_from_address',
            'mail_from_name',
            'stripe_key',
            'stripe_secret',
            'stripe_webhook_secret',
            'razorpay_key_id',
            'razorpay_key_secret',
            
            'fb_pixel_id',
            'fb_app_id',
            'fb_access_token',
            'google_conversion_id',
            'google_tag_id',
            'instagram_feed_token',
            'whatsapp_api_key',
            'whatsapp_phone_number_id',
            'enable_push_notifications',
            'invoice_company_name',
            'invoice_company_address',
            'invoice_vat_number',
            'invoice_vat_rate',
            'invoice_vat_type',
            'app_mode',
            'default_growth_partner_commission_percentage',
            'web_cards_enabled',
            'web_search_provider',
            'web_search_api_key',
            'web_search_openai_model',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key) ?? '');
            }
        }

        // Handle Site Logo Upload
        if ($request->hasFile('site_logo_file')) {
            $path = $request->file('site_logo_file')->store('settings', 'public');
            Setting::set('site_logo', public_asset('storage/' . $path));
        }

        // Handle Site Favicon Upload
        if ($request->hasFile('site_favicon_file')) {
            $path = $request->file('site_favicon_file')->store('settings', 'public');
            Setting::set('site_favicon', public_asset('storage/' . $path));
        }

        // Handle Firebase JSON Upload
        if ($request->hasFile('firebase_json_file') && $request->file('firebase_json_file')->isValid()) {
            $jsonContent = file_get_contents($request->file('firebase_json_file')->getRealPath());
            if (json_decode($jsonContent) !== null) {
                Setting::set('firebase_service_account_json', $jsonContent);
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }

    public function clearTable(Request $request)
    {
        $table = $request->input('table');
        if (in_array($table, ['logs', 'sessions', 'content_reports'])) {
            if ($table === 'logs') {
                File::put(storage_path('logs/laravel.log'), '');
            } elseif ($table === 'sessions') {
                DB::table('sessions')->truncate();
            } elseif ($table === 'content_reports') {
                DB::table('content_reports')->truncate();
            }
            return redirect()->route('admin.settings.index')->with('success', 'Table ' . ucfirst($table) . ' cleared successfully.');
        }
        return redirect()->route('admin.settings.index')->with('error', 'Invalid table selected.');
    }
}
