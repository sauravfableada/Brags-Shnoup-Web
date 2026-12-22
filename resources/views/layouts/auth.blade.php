<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>SHNOUP App - Login</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ public_asset('css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ public_asset('css/auth.css') }}?v={{ time() }}">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ public_asset('js/auth.js') }}?v={{ time() }}"></script>
    
    <style>
        body.auth-page {
            background-color: var(--color-bg-dark);
            color: white;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            font-family: var(--font-main);
        }
        .auth-header {
            padding: 20px;
            display: flex;
            justify-content: flex-start;
        }
        .auth-header .menu-icon {
            color: white;
            font-size: 1.8rem;
            background: none;
            border: none;
            cursor: pointer;
        }
        .auth-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            padding-bottom: 80px; /* Offset to push it slightly up from center */
        }
        .auth-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 60px;
        }
        .auth-logo-text {
            font-family: 'Outfit', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            color: var(--color-primary-blue);
            letter-spacing: -2px;
            line-height: 1;
        }
        .auth-logo-icon {
            font-size: 5rem;
            color: var(--color-primary-blue);
            margin-top: -10px;
        }
        .auth-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            max-width: 250px;
        }
        .btn-auth {
            padding: 12px 20px;
            border-radius: 25px;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            width: 100%;
        }
        .btn-auth-primary {
            background-color: var(--color-primary-blue);
            color: var(--color-bg-dark); /* Using dark color for text to match mockup if needed, but mockup looks like black/dark text on blue */
            color: #111;
        }
        .btn-auth-secondary {
            background-color: var(--color-accent-orange);
            color: #111;
        }
    </style>
</head>
<body class="auth-page">
    @yield('content')
</body>
</html>
