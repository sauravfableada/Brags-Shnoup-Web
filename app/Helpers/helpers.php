<?php

if (!function_exists('public_asset')) {
    function public_asset($path) {
        $publicPath = env('PUBLIC_PATH');
        $prefix = $publicPath ? rtrim($publicPath, '/') . '/' : '';
        return url($prefix . ltrim($path, '/'));
    }
}

if (!function_exists('storage_asset')) {
    function storage_asset($path) {
        if (app()->environment('local')) {
            return asset('storage/' . ltrim($path, '/'));
        } else {
            return asset('public/storage/' . ltrim($path, '/'));
        }
    }
}

if (!function_exists('configureMailSettings')) {
    function configureMailSettings() {
        $host       = \App\Models\Setting::get('mail_host');
        $port       = \App\Models\Setting::get('mail_port');
        $username   = \App\Models\Setting::get('mail_username');
        $password   = \App\Models\Setting::get('mail_password');
        $encryption = \App\Models\Setting::get('mail_encryption', 'tls');
        $fromName   = \App\Models\Setting::get('mail_from_name', 'SHNOUP');

        // IMPORTANT: Many SMTP providers (e.g. Hostinger) require the FROM address
        // to exactly match the authenticated SMTP username.
        // Using any other address (e.g. noreply@shnoup.com) causes a 553 rejection.
        // So we ALWAYS use mail_username as the actual sender address.
        $fromAddress = !empty($username) ? $username : \App\Models\Setting::get('mail_from_address', 'support@shnoup.com');

        if (!empty($host)) {
            config([
                'mail.default'                  => 'smtp',
                'mail.mailers.smtp.host'        => $host,
                'mail.mailers.smtp.port'        => $port,
                'mail.mailers.smtp.username'    => $username,
                'mail.mailers.smtp.password'    => $password,
                'mail.mailers.smtp.encryption'  => $encryption,
            ]);
        }

        if (!empty($fromAddress)) {
            config([
                'mail.from.address' => $fromAddress,
                'mail.from.name'    => $fromName,
            ]);
        }
    }
}

if (!function_exists('isUkBusiness')) {
    function isUkBusiness($user) {
        if (!$user) {
            return false;
        }

        $country = strtolower(trim(is_object($user) ? ($user->country ?? '') : ($user['country'] ?? '')));
        $vatLoc  = strtolower(trim(is_object($user) ? ($user->vat_location ?? '') : ($user['vat_location'] ?? '')));
        $cCode   = strtolower(trim(is_object($user) ? ($user->country_code ?? '') : ($user['country_code'] ?? '')));

        $ukTerms = ['united kingdom', 'uk', 'gb', 'great britain', 'england', 'scotland', 'wales', 'northern ireland'];

        if (in_array($country, $ukTerms) || in_array($vatLoc, $ukTerms) || in_array($cCode, ['gb', 'uk'])) {
            return true;
        }

        if (is_object($user) && !empty($user->dokan_profile_settings['address']['country'])) {
            $addrCountry = strtolower(trim($user->dokan_profile_settings['address']['country']));
            if (in_array($addrCountry, $ukTerms)) {
                return true;
            }
        }

        return false;
    }
}
