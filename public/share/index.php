<?php
/**
 * SHNOUP - Dynamic Social Share & Universal Link Web Landing Page
 * Handles https://shnoup.com/share/{videoId} & https://business.shnoup.com/share/{videoId}
 */

// 1. Extract Video ID from URL path or query string
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$videoId = '';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $videoId = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['id']);
} elseif (isset($_GET['videoId']) && !empty($_GET['videoId'])) {
    $videoId = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['videoId']);
} else {
    // Extract from path like /share/12345 or /v/12345
    $path = trim(parse_url($requestUri, PHP_URL_PATH), '/');
    $segments = explode('/', $path);
    if (count($segments) >= 2 && ($segments[0] === 'share' || $segments[0] === 'v' || $segments[0] === 'video')) {
        $videoId = preg_replace('/[^a-zA-Z0-9_-]/', '', $segments[1]);
    } elseif (count($segments) === 1 && is_numeric($segments[0])) {
        $videoId = $segments[0];
    }
}

// 2. Default Meta Details
$appTitle = "SHNOUP - Video Commerce & Local Discovery";
$title = "Watch this video on SHNOUP";
$description = "Discover amazing products, local businesses, and exclusive SHNOUPON discounts on SHNOUP.";
$brandName = "SHNOUP";
$imageUrl = "/uploads/logos/shnoup%20website%20logo%20.png"; // Default branded fallback
$videoUrl = "/uploads/logos/SHNOUP_10s_Promo_With_Logo_001.mp4";
$price = "";
$shnoupon = "";

// 3. Attempt to fetch live video metadata from SHNOUP backend API if videoId exists
if (!empty($videoId)) {
    $apiUrl = "https://business.shnoup.com/wp-json/brags/v1/customer/videos/" . urlencode($videoId);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'User-Agent: SHNOUP-Share-Bot/1.0'
    ]);
    $apiResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && !empty($apiResponse)) {
        $data = json_decode($apiResponse, true);
        $videoData = $data['data'] ?? $data;
        if (!empty($videoData)) {
            if (!empty($videoData['title'])) {
                $title = htmlspecialchars($videoData['title'], ENT_QUOTES, 'UTF-8');
            }
            if (!empty($videoData['brand_name'])) {
                $brandName = htmlspecialchars($videoData['brand_name'], ENT_QUOTES, 'UTF-8');
                $title = $title . " | " . $brandName;
            }
            if (!empty($videoData['caption'])) {
                $description = htmlspecialchars($videoData['caption'], ENT_QUOTES, 'UTF-8');
            }
            if (!empty($videoData['thumbnail_url'])) {
                $imageUrl = $videoData['thumbnail_url'];
            } elseif (!empty($videoData['preview_image'])) {
                $imageUrl = $videoData['preview_image'];
            }
            if (!empty($videoData['video_url'])) {
                $videoUrl = $videoData['video_url'];
            }
            if (!empty($videoData['price'])) {
                $price = $videoData['price'];
            }
            if (!empty($videoData['shnoupon_code'])) {
                $shnoupon = $videoData['shnoupon_code'];
            }
        }
    }
}

// 4. App Links and Custom Scheme URLs
$host = $_SERVER['HTTP_HOST'] ?? 'business.shnoup.com';
$canonicalUrl = "https://" . $host . "/share/" . urlencode($videoId);
$appCustomSchemeUrl = "shnoup://share/" . urlencode($videoId);
$playStoreUrl = "https://play.google.com/store/apps/details?id=com.snhoups.snhoup";
$appStoreUrl = "https://apps.apple.com/in/app/shnoup/id6792732671";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $title; ?> - SHNOUP</title>
    
    <!-- Open Graph / Facebook / WhatsApp / iMessage / LinkedIn -->
    <meta property="og:type" content="video.other">
    <meta property="og:site_name" content="SHNOUP">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:title" content="<?php echo $title; ?>">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:secure_url" content="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <?php if (!empty($videoUrl)): ?>
    <meta property="og:video" content="<?php echo htmlspecialchars($videoUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:video:secure_url" content="<?php echo htmlspecialchars($videoUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:video:type" content="video/mp4">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@SHNOUP">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $description; ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Mobile Deep Linking Meta Tags -->
    <meta property="al:ios:url" content="<?php echo htmlspecialchars($appCustomSchemeUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="al:ios:app_store_id" content="6792732671">
    <meta property="al:ios:app_name" content="SHNOUP">
    <meta property="al:android:url" content="<?php echo htmlspecialchars($appCustomSchemeUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="al:android:package" content="com.snhoups.snhoup">
    <meta property="al:android:app_name" content="SHNOUP">
    <meta property="al:web:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Modern Typography & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0052D4;
            --secondary: #4364F7;
            --accent: #FFB800;
            --text-main: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.75);
            --card-bg: rgba(255, 255, 255, 0.1);
            --card-border: rgba(255, 255, 255, 0.2);
        }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #0047FF 100%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }
        .wrapper {
            max-width: 1000px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .logo-container {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .main-logo {
            height: 120px;
            max-width: 100%;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.15));
        }
        .main-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2rem;
            width: 100%;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 24px 48px rgba(0,0,0,0.2);
        }
        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }
        @media (min-width: 800px) {
            .content-grid {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }
        }
        
        .promo-image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            order: -1; /* Mobile: image on top */
        }
        @media (min-width: 800px) {
            .promo-image-container {
                order: 2; /* Desktop: image on right */
                margin-right: 150px;
            }
        }
        .promo-image {
            width: 100%;
            max-width: 320px;
            height: auto;
            border-radius: 20px;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.4));
            transition: transform 0.4s ease;
        }
        .promo-image:hover {
            transform: translateY(-10px) scale(1.02);
        }

        /* Video Section */
        .video-wrapper {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            background: #000;
            aspect-ratio: 9/16;
            max-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .video-player {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 64px;
            height: 64px;
            background: rgba(0, 118, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        .play-overlay:hover {
            transform: translate(-50%, -50%) scale(1.1);
        }
        .play-overlay svg {
            width: 24px;
            height: 24px;
            fill: white;
            margin-left: 4px;
        }
        /* Content Section */
        .content-section {
            margin-top: 1.5rem;
            padding: 10px;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .badge svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }
        .title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }
        .title span {
            color: #b3d4ff;
        }
        .description {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }
        .price-tag {
            font-size: 22px;
            font-weight: 800;
            color: #FFD700;
            margin-bottom: 1.5rem;
        }
        .btn-main {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 16px;
            background: linear-gradient(90deg, #1A73E8 0%, #0052D4 100%);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 1.5rem;
        }
        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(0,0,0,0.25);
        }
        .store-buttons {
            display: flex;
            gap: 12px;
            width: 100%;
        }
        .store-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #000;
            color: white;
            border-radius: 12px;
            padding: 10px;
            text-decoration: none;
            gap: 10px;
            transition: transform 0.2s;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .store-btn:hover {
            transform: translateY(-2px);
            background: #111;
        }
        .store-btn svg {
            width: 24px;
            height: 24px;
            fill: white;
        }
        .store-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .store-text-small {
            font-size: 10px;
            line-height: 1;
            opacity: 0.8;
            margin-bottom: 2px;
        }
        .store-text-large {
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
        }
        /* Trust Bar */
        .trust-bar {
            margin-top: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem;
            width: 100%;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .trust-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
            flex: 1;
            justify-content: center;
            text-align: center;
        }
        .trust-item svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
        .footer {
            margin-top: 1.5rem;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            text-align: center;
        }
        
        @media (max-width: 600px) {
            body {
                padding: 1rem;
            }
            .main-card {
                padding: 0.25rem;
            }
            .trust-bar {
                padding: 1rem 0.5rem;
                gap: 5px;
            }
            .trust-item {
                flex-direction: column;
                font-size: 10px;
                gap: 8px;
            }
            .trust-item svg {
                width: 20px;
                height: 20px;
            }
        }

        @media (max-width: 767px) {
    .btn-main {
        width: 90%;
       margin-bottom: 10px;
        display: block;
    }
}
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="logo-container">
            <img src="/uploads/logos/shnoup%20website%20logo%20.png" alt="SHNOUP" class="main-logo">
        </div>

        <div class="main-card">
            <div class="content-grid">
                <!-- Left Column: Video and Info -->
                <div class="left-column">
                    <div class="video-wrapper">
                        <?php if (!empty($videoUrl)): ?>
                            <video class="video-player" id="videoElement" poster="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>" playsinline controls preload="metadata">
                                <source src="<?php echo htmlspecialchars($videoUrl, ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4">
                            </video>
                        <?php else: ?>
                            <img class="video-player" src="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $title; ?>">
                            <div class="play-overlay" onclick="openApp()">
                                <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <?php if (!empty($brandName)): ?>
                            <div class="badge">
                                <svg viewBox="0 0 24 24"><path d="M11 15H6L13 1V9H18L11 23V15Z"/></svg>
                                <?php echo $brandName; ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="title">
                            Watch this video <br>on <span>SHNOUP</span>
                        </h2>
                        <p class="description">
                            <?php echo $description; ?>
                        </p>

                        <?php if (!empty($price)): ?>
                            <div class="price-tag">£<?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($shnoupon)): ?>
                            <div class="badge" style="background: rgba(255,215,0,0.2); border-color: #FFD700; color: #FFD700;">
                                Use Code: <?php echo htmlspecialchars($shnoupon, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>

                        <a href="<?php echo htmlspecialchars($appCustomSchemeUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn-main" onclick="openApp(event)">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="#FFD700"><path d="M11 15H6L13 1V9H18L11 23V15Z"/></svg>
                            Watch in SHNOUP App
                        </a>

                        <div class="store-buttons">
                            <a href="<?php echo $appStoreUrl; ?>" class="store-btn">
                                <svg viewBox="0 0 24 24"><path d="M16.36,14c.08,2.09,1.3,3.05,1.32,3.06a7.18,7.18,0,0,1-1.08,2.2c-.73,1.06-1.55,2.2-2.71,2.2-1.12,0-1.5-.72-2.8-.72s-1.74.71-2.79.74c-1.13.04-1.92-1.1-2.67-2.17A10.74,10.74,0,0,1,3.4,12.15c-.21-3.66,2.15-5.63,4.06-5.65,1.15-.02,2.17.78,2.83.78.69,0,1.93-.89,3.27-.78,1.44.06,2.54.54,3.24,1.42A4.26,4.26,0,0,0,14.64,10C14.59,12.2,16.51,12.92,16.36,14ZM14.15,5.19A4.18,4.18,0,0,0,15,2,4.09,4.09,0,0,0,11.83,3.7,4.05,4.05,0,0,0,11,6.85,3.94,3.94,0,0,0,14.15,5.19Z"/></svg>
                                <div class="store-text">
                                    <span class="store-text-small">Download on the</span>
                                    <span class="store-text-large">App Store</span>
                                </div>
                            </a>
                            <a href="<?php echo $playStoreUrl; ?>" class="store-btn">
                                <svg viewBox="0 0 24 24"><path d="M19.16,11.39L4.62,2.69C4.31,2.5 3.92,2.49 3.6,2.67C3.26,2.87 3.05,3.22 3.05,3.61V20.39C3.05,20.78 3.26,21.13 3.6,21.33C3.76,21.43 3.94,21.48 4.12,21.48C4.29,21.48 4.47,21.43 4.62,21.33L19.16,12.63C19.46,12.45 19.65,12.11 19.65,11.75C19.65,11.39 19.46,11.05 19.16,11.39Z"/></svg>
                                <div class="store-text">
                                    <span class="store-text-small">GET IT ON</span>
                                    <span class="store-text-large">Google Play</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Promo Image -->
                <div class="promo-image-container">
                    <img src="/uploads/logos/SHNOUP%20PROMO%20APP.png" alt="SHNOUP Promo" class="promo-image">
                </div>
            </div>
        </div>

        <div class="trust-bar">
            <div class="trust-item">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V5L12 1ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z"/></svg>
                <span>100% Safe & Secure</span>
            </div>
            <div class="trust-item">
                <svg viewBox="0 0 24 24"><path d="M12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM8.9 6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8H8.9V6Z"/></svg>
                <span>Your Data is Protected</span>
            </div>
            <div class="trust-item">
                <svg viewBox="0 0 24 24"><path d="M16 11C17.66 11 18.99 9.66 18.99 8C18.99 6.34 17.66 5 16 5C14.34 5 13 6.34 13 8C13 9.66 14.34 11 16 11ZM8 11C9.66 11 10.99 9.66 10.99 8C10.99 6.34 9.66 5 8 5C6.34 5 5 6.34 5 8C5 9.66 6.34 11 8 11ZM8 13C5.67 13 1 14.17 1 16.5V19H15V16.5C15 14.17 10.33 13 8 13ZM16 13C15.71 13 15.38 13.02 15.03 13.05C16.19 13.89 17 15.02 17 16.5V19H23V16.5C23 14.17 18.33 13 16 13Z"/></svg>
                <span>Trusted by Thousands</span>
            </div>
        </div>

        <div class="footer">
            &copy; <?php echo date('Y'); ?> SHNOUP. All rights reserved.
        </div>
    </div>

    <script>
        const appSchemeUrl = "<?php echo $appCustomSchemeUrl; ?>";
        const playStoreUrl = "<?php echo $playStoreUrl; ?>";
        const appStoreUrl = "<?php echo $appStoreUrl; ?>";

        function getMobileOperatingSystem() {
            const userAgent = navigator.userAgent || navigator.vendor || window.opera;
            if (/android/i.test(userAgent)) return "Android";
            if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) return "iOS";
            return "unknown";
        }

        function openApp(e) {
            if (e) e.preventDefault();
            const os = getMobileOperatingSystem();
            const start = Date.now();

            // Attempt to launch native app
            window.location.href = appSchemeUrl;

            // Fallback to respective Store if app is not installed
            setTimeout(() => {
                if (Date.now() - start < 2000) {
                    if (os === "Android") {
                        window.location.href = playStoreUrl;
                    } else if (os === "iOS") {
                        window.location.href = appStoreUrl;
                    }
                }
            }, 1200);
        }

        // Auto-redirect on mobile browsers if recipient clicks the link
        window.addEventListener('DOMContentLoaded', () => {
            const os = getMobileOperatingSystem();
            if (os === "Android" || os === "iOS") {
                // If loaded directly from shared link in browser, smoothly try app scheme
                const hasTried = sessionStorage.getItem('shnoup_app_redirect_attempt');
                if (!hasTried) {
                    sessionStorage.setItem('shnoup_app_redirect_attempt', 'true');
                    setTimeout(() => {
                        window.location.href = appSchemeUrl;
                    }, 300);
                }
            }
        });
    </script>
</body>
</html>
