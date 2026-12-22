<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteLogo = \App\Models\Setting::get('site_logo');
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
    @endphp
    @if($siteFavicon)
    <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
    @endif
    <title>@hasSection('meta_title')@yield('meta_title')@else@yield('title', 'Partner Portal') | {{ $siteName }}@endif</title>
    @yield('meta_tags')
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-bg-dark: #1E2836;
            --color-primary-blue: #2B9EF5;
            --color-accent-orange: #FF9C00;
            --color-workspace-bg: #F8FAFC;
            --color-card-bg: #FFFFFF;
            --color-primary-text: #1E2836;
            --color-secondary-text: #64748B;
            --color-border: #E2E8F0;
            --color-success: #10B981;
            --color-warning: #F59E0B;
            --color-danger: #EF4444;
            --font-main: 'Poppins', sans-serif;
            --border-radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--color-workspace-bg);
            color: var(--color-primary-text);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Top Navbar */
        .partner-nav {
            background-color: var(--color-card-bg);
            border-bottom: 1px solid var(--color-border);
            padding: 0 24px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--color-primary-blue);
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .brand-logo img {
            max-height: 42px;
            max-width: 175px;
            object-fit: contain;
            display: block;
        }

        .portal-badge {
            background: rgba(43, 158, 245, 0.1);
            color: var(--color-primary-blue);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid rgba(43, 158, 245, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .btn-view-site {
            background: #F8FAFC;
            color: var(--color-secondary-text);
            border: 1px solid var(--color-border);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-view-site:hover {
            color: var(--color-primary-blue);
            border-color: var(--color-primary-blue);
            background: rgba(43, 158, 245, 0.08);
        }

        .user-nav-section {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .partner-code-chip {
            background: #F1F5F9;
            color: var(--color-bg-dark);
            font-family: monospace;
            font-size: 0.85rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px dashed #CBD5E1;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .user-greeting {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--color-primary-text);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: var(--color-danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            font-family: var(--font-main);
        }

        .btn-logout:hover {
            background: var(--color-danger);
            color: #ffffff;
        }

        /* Content Container */
        .partner-container {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            padding: 24px;
            flex: 1;
        }

        /* Card Utility */
        .card {
            background-color: var(--color-card-bg);
            border-radius: var(--border-radius);
            padding: 24px;
            border: 1px solid var(--color-border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--color-success);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--color-danger);
        }

        /* Footer */
        .partner-footer {
            text-align: center;
            padding: 20px;
            font-size: 0.8rem;
            color: var(--color-secondary-text);
            border-top: 1px solid var(--color-border);
            background: var(--color-card-bg);
        }

        @media (max-width: 768px) {
            .partner-nav {
                padding: 0 12px;
                height: 58px;
                min-height: 58px;
                flex-wrap: nowrap;
                gap: 8px;
            }
            .brand-section {
                gap: 8px;
            }
            .brand-logo img {
                max-height: 30px;
                max-width: 120px;
            }
            .portal-badge {
                font-size: 0.65rem;
                padding: 2px 6px;
                letter-spacing: 0.2px;
            }
            .btn-view-site {
                display: none;
            }
            .user-nav-section {
                gap: 6px;
            }
            .partner-code-chip {
                font-size: 0.74rem;
                padding: 4px 7px;
                gap: 4px;
            }
            .btn-logout {
                padding: 5px 8px;
                font-size: 0.76rem;
                gap: 4px;
            }
            .partner-container {
                padding: 12px;
            }
            .user-greeting {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .partner-nav {
                height: 52px;
                min-height: 52px;
                padding: 0 10px;
            }
            .portal-badge {
                display: none;
            }
            .brand-logo img {
                max-height: 26px;
                max-width: 105px;
            }
            .partner-code-chip {
                font-size: 0.72rem;
                padding: 3px 6px;
            }
            .btn-logout {
                padding: 4px 8px;
                font-size: 0.74rem;
            }
            .partner-container {
                padding: 10px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    @if(Auth::check() && Auth::user()->growthPartner)
    <nav class="partner-nav">
        <div class="brand-section">
            <a href="{{ route('partner.dashboard') }}" class="brand-logo" title="{{ $siteName }} Partner Portal">
                @if($siteLogo)
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}">
                @else
                    <i class="fa-solid fa-handshake-angle"></i> {{ $siteName }}
                @endif
            </a>
            <span class="portal-badge">Growth Partner</span>
        </div>

        <div class="user-nav-section">
            <a href="{{ url('/') }}" target="_blank" class="btn-view-site" title="Visit main site in new tab">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> <span>Visit Site</span>
            </a>
            <span class="partner-code-chip" title="Your Partner Referral Code">
                <i class="fa-solid fa-tag"></i> {{ Auth::user()->growthPartner->partner_code }}
            </span>
            <span class="user-greeting">
                {{ Auth::user()->name }}
            </span>
            <form action="{{ route('partner.logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout" title="Sign Out">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    @endif

    <main class="partner-container">
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="partner-footer">
        &copy; {{ date('Y') }} {{ $siteName }} &bull; Brags & Partners Ltd. All Rights Reserved. &bull; Growth Partner Portal
    </footer>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        window.copyToClipboard = function(text, label) {
            label = label || 'Copied!';
            function showSuccess() {
                Swal.fire({
                    title: label,
                    text: text,
                    icon: 'success',
                    timer: 2200,
                    showConfirmButton: false
                });
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(showSuccess).catch(function() {
                    fallbackCopyText(text, showSuccess);
                });
            } else {
                fallbackCopyText(text, showSuccess);
            }
        };

        function fallbackCopyText(text, callback) {
            let temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            try {
                document.execCommand('copy');
                if (callback) callback();
            } catch (err) {
                console.error('Fallback copy failed', err);
            }
            document.body.removeChild(temp);
        }
    </script>

    @yield('scripts')

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#1a8ce0'
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error!',
                    text: "{{ session('error') }}",
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ef4444'
                });
            });
        </script>
    @endif
</body>
</html>
