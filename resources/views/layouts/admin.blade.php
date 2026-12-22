<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Start Promoting on SHNOUP | SHNOUP Business</title>
    <meta name="description" content="Join SHNOUP Business and start promoting your products, services and business through video. Reach new customers and get discovered on SHNOUP.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    @if(App\Models\Setting::get('site_favicon'))
    <link rel="icon" type="image/x-icon" href="{{ App\Models\Setting::get('site_favicon') }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ public_asset('css/style.css') }}?v={{ time() }}">
    @yield('styles')
    <style>
        /* Global SweetAlert Confirm Button Override */
        div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm {
            background-color: #1a8ce0 !important;
            border-color: #1a8ce0 !important;
            color: #ffffff !important;
        }
        div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm:focus {
            box-shadow: 0 0 0 3px rgba(26, 140, 224, 0.5) !important;
        }
        
        /* Fix DataTables horizontal scrollbar issue caused by Bootstrap row negative margins */
        div.dataTables_wrapper div.row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        
        /* Global Floating Action Button for Posting Videos */
        .global-fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: var(--color-accent-orange, #f97316);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
            z-index: 9999;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .global-fab:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.6);
            color: #fff;
            text-decoration: none;
        }
    </style>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        @include('partials.sidebar')
        <div class="sidebar-overlay"></div>

        <!-- Main Workspace -->
        <main class="admin-main">
            <!-- Top Navigation -->
            @include('partials.header')

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                @yield('content')
            </div>
        </main>
    </div>

    @if(auth()->check() && in_array(auth()->user()->role, ['seller', 'administrator']))
        <a href="{{ route('admin.videos.create') }}" class="global-fab" title="Post a Video">
            <i class="fa-solid fa-plus"></i>
        </a>
    @endif

    <!-- jQuery (required for Bootstrap modals) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom JS (if any) -->
    <!-- Custom JS (if any) -->
    <script src="{{ public_asset('js/app.js') }}"></script>
    <script src="{{ public_asset('js/admin-ajax-search.js') }}?v={{ time() }}"></script>
    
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