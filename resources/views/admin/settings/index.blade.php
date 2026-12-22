@extends('layouts.admin')

@section('content')
    <style>
        /* General Settings Styles matching Screenshot */
        .settings-header-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .settings-header-card h2 {
            font-size: 1.6rem;
            color: #0f172a;
            margin: 0 0 6px 0;
            font-weight: 700;
        }

        .settings-header-card p {
            margin: 0;
            color: #64748b;
            font-size: 0.95rem;
        }

        /* Top Pill Main Navigation Tabs */
        .settings-nav-pills {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            overflow-x: auto;
            padding-bottom: 4px;
        }

        .settings-nav-pill {
            background-color: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .settings-nav-pill:hover {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .settings-nav-pill.active {
            background-color: #0f2957; /* Dark blue active */
            color: #ffffff;
            border-color: #0f2957;
        }

        /* Main Rounded Card Panel */
        .settings-main-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 30px;
            color: #1e293b;
        }

        .settings-main-card-header {
            margin-bottom: 25px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 15px;
        }

        .settings-main-card-header h3 {
            margin: 0;
            font-size: 1.25rem;
            color: #0f172a;
            font-weight: 700;
        }

        /* Inner Sub-Navigation (Integrations Page Only) */
        .settings-sub-nav {
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        .settings-sub-tab {
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 15px 0;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            background: none;
            border-top: none;
            border-left: none;
            border-right: none;
        }

        .settings-sub-tab:hover {
            color: #0f172a;
        }

        .settings-sub-tab.active {
            color: #0f2957;
            border-bottom-color: #3b82f6; /* Blue underline */
        }

        /* Form styling */
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .form-group-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 20px 0;
            padding-bottom: 8px;
        }

        .form-input {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 8px !important;
            font-size: 0.9rem !important;
            padding: 10px 14px !important;
            height: auto !important;
            width: 100%;
            box-sizing: border-box;
        }

        .form-select {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 8px !important;
            font-size: 0.9rem !important;
            padding: 10px 40px 10px 14px !important;
            height: auto !important;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input:focus, .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .form-label {
            color: #334155 !important;
            font-weight: 600 !important;
            font-size: 0.85rem !important;
            margin-bottom: 6px !important;
        }

        .form-submit-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }

        .btn-save-settings {
            background-color: #0f2957;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-save-settings:hover {
            background-color: #1e3a8a;
        }

        /* Toggle switches */
        .toggle-switch-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toggle-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #334155;
        }

        /* App Mode Selector Styles */
        .app-mode-btn {
            color: #64748b;
            background: transparent;
        }
        .app-mode-btn .indicator-dot {
            background: #64748b;
        }
        .app-mode-btn.active-live {
            background: #10b981 !important;
            color: #ffffff !important;
        }
        .app-mode-btn.active-live .indicator-dot {
            background: #ffffff !important;
        }
        .app-mode-btn.active-test {
            background: #f59e0b !important;
            color: #ffffff !important;
        }
        .app-mode-btn.active-test .indicator-dot {
            background: #ffffff !important;
        }
    </style>

    <!-- Header Card -->
    <div class="settings-header-card">
        <h2>Settings</h2>
        <p>Manage general configurations, email server SMTP setup, payment integrations, and push notifications.</p>
    </div>


    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom: 24px; background-color: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); padding: 12px; border-radius: 6px;">
            <i class="fa-solid fa-circle-xmark"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Top Pill Main Navigation (Table Clear removed, Email and Notifications added as main tabs) -->
    <div class="settings-nav-pills">
        <button class="settings-nav-pill active" id="pill-general" onclick="showMainTab('general')">General</button>
        <button class="settings-nav-pill" id="pill-email" onclick="showMainTab('email')">Email SMTP Settings</button>
        <button class="settings-nav-pill" id="pill-integrations" onclick="showMainTab('integrations')">Integrations</button>
        <button class="settings-nav-pill" id="pill-ai-search" onclick="showMainTab('ai-search')">AI Search & Web Cards</button>
        <button class="settings-nav-pill" id="pill-notifications" onclick="showMainTab('notifications')">Manage Notifications</button>
    </div>

    <!-- TAB 1: GENERAL SECTION -->
    <div class="settings-main-card main-tab-panel" id="panel-general">
        <div class="settings-main-card-header">
            <h3>General Settings</h3>
        </div>
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Platform/Site Name *</label>
                    <input type="text" name="site_name" class="form-input" required value="{{ $settings['site_name'] }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Primary Support Email Address *</label>
                    <input type="email" name="site_email" class="form-input" required value="{{ $settings['site_email'] }}">
                </div>
            </div>

            <div class="form-grid-2" style="margin-top: 15px;">
                <div class="form-group">
                    <label class="form-label">Application Mode *</label>
                    <div class="app-mode-toggle-container" style="display: flex; background: #f1f5f9; border-radius: 10px; padding: 4px; width: fit-content; border: 1px solid #cbd5e1;">
                        <label class="app-mode-btn {{ $settings['app_mode'] === 'live' ? 'active-live' : '' }}" style="margin: 0; padding: 8px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; transition: all 0.2s ease-in-out;">
                            <input type="radio" name="app_mode" value="live" {{ $settings['app_mode'] === 'live' ? 'checked' : '' }} class="app-mode-radio" style="display: none;">
                            <span class="indicator-dot" style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; transition: background 0.2s ease; background: #64748b;"></span>
                            Live Mode
                        </label>
                        <label class="app-mode-btn {{ $settings['app_mode'] === 'test' ? 'active-test' : '' }}" style="margin: 0; padding: 8px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; transition: all 0.2s ease-in-out;">
                            <input type="radio" name="app_mode" value="test" {{ $settings['app_mode'] === 'test' ? 'checked' : '' }} class="app-mode-radio" style="display: none;">
                            <span class="indicator-dot" style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; transition: background 0.2s ease; background: #64748b;"></span>
                            Test Mode
                        </label>
                    </div>
                    <small style="display: block; margin-top: 6px; color: #64748b;">Choose whether the system runs in Live (production) or Test (sandbox) mode.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <i class="fa-solid fa-handshake" style="color: #2B9EF5; margin-right: 4px;"></i> Default Growth Partner Commission (%) *
                    </label>
                    <input type="number" step="0.01" min="0" max="100" name="default_growth_partner_commission_percentage" class="form-input" required value="{{ $settings['default_growth_partner_commission_percentage'] ?? '50.00' }}">
                    <small style="display: block; margin-top: 6px; color: #64748b;">Default commission percentage pre-filled when registering new Growth Partners. Admin can still customize rates per partner individually.</small>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Platform Logo</label>
                    <div id="logo_preview_container" style="margin-bottom: 10px; padding: 10px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; display: {{ $settings['site_logo'] ? 'flex' : 'none' }}; justify-content: center; align-items: center;">
                        <img id="logo_preview" src="{{ $settings['site_logo'] }}" alt="Logo" style="max-height: 50px; max-width: 200px; object-fit: contain;">
                    </div>
                    <input type="file" name="site_logo_file" id="site_logo_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);" onchange="previewImage(this, 'logo_preview', 'logo_preview_container')">
                </div>
                <div class="form-group">
                    <label class="form-label">Browser Favicon</label>
                    <div id="favicon_preview_container" style="margin-bottom: 10px; padding: 10px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; display: {{ $settings['site_favicon'] ? 'flex' : 'none' }}; justify-content: center; align-items: center;">
                        <img id="favicon_preview" src="{{ $settings['site_favicon'] }}" alt="Favicon" style="max-height: 40px; max-width: 40px; object-fit: contain;">
                    </div>
                    <input type="file" name="site_favicon_file" id="site_favicon_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);" onchange="previewImage(this, 'favicon_preview', 'favicon_preview_container')">
                </div>
            </div>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #f1f5f9;">
            <h4 style="margin: 0 0 15px 0; font-size: 1.05rem; font-weight: 700; color: #0f172a;">Invoice Information</h4>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Registered Company Name</label>
                    <input type="text" name="invoice_company_name" class="form-input" value="{{ $settings['invoice_company_name'] }}">
                </div>
                <div class="form-group">
                    <label class="form-label">VAT / Tax Registration Number</label>
                    <input type="text" name="invoice_vat_number" class="form-input" value="{{ $settings['invoice_vat_number'] }}" placeholder="VAT12345678">
                </div>
            </div>
            <div class="form-grid-2" style="margin-top: 15px;">
                <div class="form-group">
                    <label class="form-label">VAT / Tax Rate</label>
                    <input type="number" name="invoice_vat_rate" class="form-input" value="{{ $settings['invoice_vat_rate'] }}" step="0.01" placeholder="20.00">
                </div>
                <div class="form-group">
                    <label class="form-label">VAT / Tax Type</label>
                    <select name="invoice_vat_type" class="form-select">
                        <option value="percentage" {{ $settings['invoice_vat_type'] === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ $settings['invoice_vat_type'] === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-top: 15px;">
                <label class="form-label">Billing Address</label>
                <textarea name="invoice_company_address" class="form-input" rows="3">{{ $settings['invoice_company_address'] }}</textarea>
            </div>
            <div class="form-submit-container">
                <button type="submit" class="btn-save-settings">Save General Settings</button>
            </div>
        </form>
    </div>

    <!-- TAB 2: EMAIL SMTP SETTINGS (Brought out as main tab) -->
    <div class="settings-main-card main-tab-panel" id="panel-email" style="display: none;">
        <div class="settings-main-card-header">
            <h3>Email SMTP Settings</h3>
        </div>
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">SMTP Host</label>
                    <input type="text" name="mail_host" class="form-input" value="{{ $settings['mail_host'] }}" placeholder="smtp.hostinger.com">
                </div>
                <div class="form-group">
                    <label class="form-label">SMTP Port</label>
                    <input type="text" name="mail_port" class="form-input" value="{{ $settings['mail_port'] }}" placeholder="465">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">SMTP Username</label>
                    <input type="text" name="mail_username" class="form-input" value="{{ $settings['mail_username'] }}" placeholder="support@shnoup.com">
                </div>
                <div class="form-group">
                    <label class="form-label">SMTP Password</label>
                    <input type="password" name="mail_password" class="form-input" value="{{ $settings['mail_password'] }}" placeholder="•••••••••••••••">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Encryption</label>
                    <select name="mail_encryption" class="form-select">
                        <option value="ssl" {{ $settings['mail_encryption'] === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="tls" {{ $settings['mail_encryption'] === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="none" {{ $settings['mail_encryption'] === 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">From Name</label>
                    <input type="text" name="mail_from_name" class="form-input" value="{{ $settings['mail_from_name'] }}" placeholder="Fablead CRM">
                </div>
            </div>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">From Email Address</label>
                    <input type="email" name="mail_from_address" class="form-input" value="{{ $settings['mail_from_address'] }}" placeholder="noreply@shnoup.com">
                </div>
            </div>

            <div class="form-submit-container">
                <button type="submit" class="btn-save-settings">Save SMTP Settings</button>
            </div>
        </form>
    </div>

    <!-- TAB 3: INTEGRATIONS SECTION -->
    <div class="settings-main-card main-tab-panel" id="panel-integrations" style="display: none; padding: 0;">
        <div class="settings-main-card-header" style="padding: 24px 30px 10px 30px; border-bottom: none;">
            <h3>Payment Integrations</h3>
        </div>

        <!-- Sub tabs: Stripe vs Razorpay -->
        <div class="settings-sub-nav" style="padding: 0 30px;">
            <button type="button" class="settings-sub-tab active" id="sub-tab-stripe" onclick="showSubTab('stripe')">Stripe Integration</button>
            <button type="button" class="settings-sub-tab" id="sub-tab-razorpay" onclick="showSubTab('razorpay')">Razorpay Integration</button>
        </div>

        <!-- Sub Panel: Stripe -->
        <div class="sub-tab-panel" id="panel-sub-stripe" style="padding: 0 30px 30px 30px;">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                    <i class="fa-brands fa-stripe" style="font-size: 3rem; color: #635bff;"></i>
                    <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: #1e293b;">Stripe configuration parameters</h4>
                </div>
                <div class="form-group">
                    <label class="form-label">Stripe Publishable Key</label>
                    <input type="text" name="stripe_key" class="form-input" value="{{ $settings['stripe_key'] }}" placeholder="pk_test_...">
                </div>
                <div class="form-group">
                    <label class="form-label">Stripe Secret Key</label>
                    <input type="password" name="stripe_secret" class="form-input" value="{{ $settings['stripe_secret'] }}" placeholder="sk_test_...">
                </div>
                <div class="form-group">
                    <label class="form-label">Stripe Webhook Secret</label>
                    <input type="password" name="stripe_webhook_secret" class="form-input" value="{{ $settings['stripe_webhook_secret'] }}" placeholder="whsec_...">
                </div>
                <div class="form-submit-container">
                    <button type="submit" class="btn-save-settings">Save Stripe Settings</button>
                </div>
            </form>
        </div>

        <!-- Sub Panel: Razorpay -->
        <div class="sub-tab-panel" id="panel-sub-razorpay" style="display: none; padding: 0 30px 30px 30px;">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-wallet" style="font-size: 1.5rem; color: #3399cc;"></i>
                    <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: #1e293b;">Razorpay configuration parameters</h4>
                </div>
                <div class="form-group">
                    <label class="form-label">Razorpay Key ID</label>
                    <input type="text" name="razorpay_key_id" class="form-input" value="{{ $settings['razorpay_key_id'] }}" placeholder="rzp_test_...">
                </div>
                <div class="form-group">
                    <label class="form-label">Razorpay Key Secret</label>
                    <input type="password" name="razorpay_key_secret" class="form-input" value="{{ $settings['razorpay_key_secret'] }}" placeholder="Key Secret">
                </div>
                <div class="form-submit-container">
                    <button type="submit" class="btn-save-settings">Save Razorpay Settings</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 4: AI SEARCH & WEB CARDS SECTION -->
    <div class="settings-main-card main-tab-panel" id="panel-ai-search" style="display: none;">
        <div class="settings-main-card-header">
            <h3>SHNOUP Web Cards & AI Search Settings</h3>
        </div>
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            <div style="background: rgba(43, 158, 245, 0.08); border: 1px solid rgba(43, 158, 245, 0.2); border-radius: 10px; padding: 16px 20px; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; color: #0284c7; margin-bottom: 6px;">
                    <i class="fa-solid fa-globe"></i> About SHNOUP Web Cards
                </div>
                <p style="font-size: 0.88rem; color: #475569; margin: 0; line-height: 1.5;">
                    When customers search via AI Search, SHNOUP queries an authorized web search API (OpenAI, Brave, or Serper) and displays up to 3 relevant website recommendations as branded Web Cards in their discovery feed.
                </p>
            </div>

            <div class="form-group toggle-switch-wrapper" style="margin-bottom: 20px;">
                <input type="hidden" name="web_cards_enabled" value="0">
                <input type="checkbox" name="web_cards_enabled" value="1" id="web-cards-toggle" {{ ($settings['web_cards_enabled'] ?? '1') === '1' ? 'checked' : '' }} style="width: 20px; height: 20px; cursor: pointer;">
                <label for="web-cards-toggle" class="toggle-label" style="font-weight: 600; color: #1e293b;">Enable SHNOUP Web Cards in AI Search Feed</label>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Web Search Provider</label>
                    <select name="web_search_provider" class="form-select">
                        <option value="openai" {{ ($settings['web_search_provider'] ?? 'openai') === 'openai' ? 'selected' : '' }}>OpenAI (Web Search / GPT-4o-mini)</option>
                        <option value="brave" {{ ($settings['web_search_provider'] ?? '') === 'brave' ? 'selected' : '' }}>Brave Search API</option>
                        <option value="serper" {{ ($settings['web_search_provider'] ?? '') === 'serper' ? 'selected' : '' }}>Serper (Google Search API)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">OpenAI Model for Web Cards</label>
                    <input type="text" name="web_search_openai_model" class="form-input" value="{{ $settings['web_search_openai_model'] ?? 'gpt-4o-mini' }}" placeholder="gpt-4o-mini">
                    <small style="color: #64748b; font-size: 0.8rem;">Recommended: gpt-4o-mini for low latency and lowest cost per query.</small>
                </div>
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label class="form-label">API Key (OpenAI / Brave / Serper)</label>
                <input type="password" name="web_search_api_key" class="form-input" value="{{ $settings['web_search_api_key'] ?? '' }}" placeholder="sk-... or api key">
                <small style="color: #64748b; font-size: 0.8rem;">Enter your authorized API key. Searches are automatically cached locally in the database to prevent repeat charges.</small>
            </div>

            <div class="form-submit-container">
                <button type="submit" class="btn-save-settings">Save AI Search & Web Card Settings</button>
            </div>
        </form>
    </div>

    <!-- TAB 4: MANAGE NOTIFICATIONS SECTION (Brought out as main tab) -->
    <div class="settings-main-card main-tab-panel" id="panel-notifications" style="display: none;">
        <div class="settings-main-card-header">
            <h3>Manage Notifications</h3>
        </div>
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Firebase Service Account JSON File (FCM V1)</label>
                @if($settings['firebase_service_account_json'])
                    <div style="margin-bottom: 10px; padding: 10px 15px; background: #eff6ff; border-radius: 8px; border: 1px solid #3b4f69; display: inline-flex; align-items: center; gap: 8px; color: #1e293b; font-size: 0.9rem;">
                        <i class="fa-solid fa-file-code" style="color: #2b9ef5; font-size: 1.1rem;"></i>
                        <span>Firebase credentials file is uploaded & active</span>
                    </div>
                @endif
                <input type="file" name="firebase_json_file" class="form-input" accept=".json" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);">
            </div>
            
            <div class="form-group toggle-switch-wrapper" style="margin-top: 20px;">
                <input type="checkbox" name="enable_push_notifications" value="yes" id="notif-toggle" {{ $settings['enable_push_notifications'] === 'yes' ? 'checked' : '' }} style="width: 20px; height: 20px; cursor: pointer;">
                <label for="notif-toggle" class="toggle-label">Enable Push Notifications globally</label>
            </div>
            <div class="form-submit-container">
                <button type="submit" class="btn-save-settings">Save Notifications Configuration</button>
            </div>
        </form>
    </div>

    <!-- JS Controllers for Switching tabs -->
    <script>
        function showMainTab(tabName) {
            // Update active pill button state
            document.querySelectorAll('.settings-nav-pill').forEach(btn => {
                btn.classList.remove('active');
            });
            document.getElementById('pill-' + tabName).classList.add('active');

            // Toggle main panel visibility
            document.querySelectorAll('.main-tab-panel').forEach(panel => {
                panel.style.display = 'none';
            });
            document.getElementById('panel-' + tabName).style.display = 'block';
        }

        function showSubTab(subTabName) {
            // Update sub-tabs active state
            document.querySelectorAll('.settings-sub-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById('sub-tab-' + subTabName).classList.add('active');

            // Toggle sub panels
            document.querySelectorAll('.sub-tab-panel').forEach(panel => {
                panel.style.display = 'none';
            });
            document.getElementById('panel-sub-' + subTabName).style.display = 'block';
        }

        function previewImage(input, imgId, containerId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = document.getElementById(imgId);
                    var container = document.getElementById(containerId);
                    img.src = e.target.result;
                    container.style.display = 'flex';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // App Mode selection toggle logic
        document.querySelectorAll('.app-mode-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const radio = this.querySelector('.app-mode-radio');
                radio.checked = true;
                
                document.querySelectorAll('.app-mode-btn').forEach(b => {
                    b.classList.remove('active-live', 'active-test');
                });
                
                if (radio.value === 'live') {
                    this.classList.add('active-live');
                } else {
                    this.classList.add('active-test');
                }
            });
        });
    </script>
@endsection
