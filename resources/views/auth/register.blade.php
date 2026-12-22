<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
        $siteLogo = \App\Models\Setting::get('site_logo') ?: asset('images/logo.png');
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $appUrl = config('app.url');
        $canonicalDomain = ($appUrl && str_contains($appUrl, 'shnoup.com')) ? rtrim($appUrl, '/') : 'https://business.shnoup.com';
        $canonicalUrl = $canonicalDomain . '/register';
    @endphp
    <title>Start Promoting on {{ $siteName }} | {{ $siteName }} Business</title>
    <meta name="title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta name="description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }} Business">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta property="og:description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta property="og:image" content="{{ $siteLogo }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@SHNOUP">
    <meta name="twitter:title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta name="twitter:description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta name="twitter:image" content="{{ $siteLogo }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if($siteFavicon)
        <link rel="icon" type="image/x-icon" href="{{ $siteFavicon }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ public_asset('css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ public_asset('css/auth.css') }}?v={{ time() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ public_asset('js/auth.js') }}?v={{ time() }}"></script>
    <style>
        body.auth-page {
            background-color: var(--color-bg-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: var(--font-main);
            padding: 20px 0;
        }

        .login-card {
            background-color: var(--color-card-bg);
            border-radius: var(--border-radius);
            padding: 30px;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            color: var(--color-primary-text-light);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-logo h1 {
            color: var(--color-primary-blue);
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-header p {
            color: var(--color-secondary-text);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .login-card .form-input {
            background-color: var(--color-workspace-bg);
            border: 1px solid var(--color-drawer-divider);
            color: var(--color-primary-text-light);
            margin-bottom: 0px;
        }

        .login-card .form-input:focus {
            border-color: var(--color-primary-blue);
            box-shadow: 0 0 0 3px rgba(43, 158, 245, 0.1);
        }

        .login-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .login-actions a {
            color: var(--color-primary-blue);
            transition: color 0.2s;
            text-decoration: none;
        }

        .login-actions a:hover {
            color: #1a8ce0;
            text-decoration: underline;
        }

        .btn-block {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            margin-bottom: 12px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block !important;
        }

        .steps-container {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 10px 0 35px 0;
            width: 100%;
        }

        .steps-line-container {
            position: absolute;
            left: 50px;
            right: 50px;
            top: 20px;
            height: 4px;
            z-index: 1;
        }

        .step-progress-line {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: var(--color-drawer-divider);
            border-radius: 2px;
        }

        .step-progress-bar {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0%;
            background-color: var(--color-primary-blue);
            border-radius: 2px;
            transition: width 0.4s ease;
            z-index: 2;
        }

        .step-node {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            background: transparent;
            width: 100px;
            flex-shrink: 0;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #EFF6FF;
            border: 3px solid var(--color-drawer-divider);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--color-secondary-text);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .step-node.active .step-circle {
            background-color: #FFFFFF;
            border-color: var(--color-primary-blue);
            color: var(--color-primary-blue);
            box-shadow: 0 0 0 5px rgba(43, 158, 245, 0.15);
        }

        .step-node.completed .step-circle {
            background-color: var(--color-success);
            border-color: var(--color-success);
            color: #FFFFFF;
        }

        .step-label {
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .step-node.active .step-label {
            color: var(--color-primary-blue);
        }

        .step-node.completed .step-label {
            color: var(--color-success);
        }

        .btn-add-dynamic {
            background: transparent;
            border: none;
            color: var(--color-primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            margin-bottom: 12px;
            padding: 0;
        }

        .btn-add-dynamic:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 576px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            .login-card {
                padding: 24px 16px;
                margin: 10px;
                border-radius: 12px;
            }
            .step-node {
                width: 80px !important;
            }
            .steps-line-container {
                left: 40px !important;
                right: 40px !important;
                top: 16px !important;
            }
            .step-circle {
                width: 32px !important;
                height: 32px !important;
                font-size: 0.85rem !important;
            }
            .step-label {
                font-size: 0.75rem !important;
            }
        }
    </style>
</head>

<body class="auth-page">

    <div class="login-card">
        <div class="login-logo">
            @if(\App\Models\Setting::get('site_logo'))
            <img src="{{ \App\Models\Setting::get('site_logo') }}" alt="Logo" style="max-height: 50px; max-width: 100%; object-fit: contain; display: block; margin: 0 auto;">
            @else
            <h1><i class="fa-solid fa-hand-pointer"></i> SHNOUP</h1>
            @endif
        </div>

        <div class="login-header">
            <h2>Become a SHNOUP Business</h2>
            <p>Create your SHNOUP Business account to start promoting products on SHNOUP.</p>
        </div>

        <!-- Progress Bar -->
        <div class="steps-container" id="stepsContainer">
            <div class="steps-line-container">
                <div class="step-progress-line"></div>
                <div class="step-progress-bar" id="stepProgressBar"></div>
            </div>
            <div class="step-node active" data-step="1">
                <div class="step-circle">1</div>
                <div class="step-label">Account</div>
            </div>
            <div class="step-node" data-step="2">
                <div class="step-circle">2</div>
                <div class="step-label">Business</div>
            </div>
            <div class="step-node" data-step="3">
                <div class="step-circle">3</div>
                <div class="step-label">Brand & Terms</div>
            </div>
        </div>

        <div id="authAlert" class="alert"></div>

        <form id="registerForm" enctype="multipart/form-data" novalidate>
            <!-- Step 1: Account Information -->
            <div class="form-step active" id="step-1">
                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="terms-item">
                        <input type="checkbox" id="auth_act_confirmation" name="auth_act_confirmation" value="1" required checked>
                        <span class="terms-label">I confirm that I am legally authorised to act, enter into agreements, and operate a SHNOUP Business Account on behalf of the company named in this application.*</span>
                    </label>
                    <div class="invalid-feedback" id="auth_act_confirmation-error" style="display: block;"></div>
                </div>

                <div class="form-group" style="margin-bottom: 22px;">
                    <label class="form-label" for="username">Choose your SHNOUP username *</label>
                    <input type="text" id="username" name="username" class="form-input" placeholder="e.g. yourbusiness" required>
                    <div class="invalid-feedback" id="username-error"></div>
                    <small style="color: var(--color-secondary-text); font-size: 0.85rem; margin-top: 6px; display: block;">
                        Your public profile URL will be: <strong>shnoup.com/<span id="username-preview">yourbusiness</span></strong>
                    </small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Enter your full name" required>
                        <div class="invalid-feedback" id="name-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required>
                        <div class="invalid-feedback" id="email-error"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number *</label>
                        <input type="text" id="phone" name="phone" class="form-input" placeholder="+44 1234567890" required>
                        <div class="invalid-feedback" id="phone-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="country">Company Location / Country *</label>
                        <select id="country" name="country" class="form-input" required>
                            <option value="United Kingdom" selected>United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Brazil">Brazil</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cabo Verde">Cabo Verde</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Central African Republic">Central African Republic</option>
                            <option value="Chad">Chad</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Comoros">Comoros</option>
                            <option value="Congo">Congo</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominica">Dominica</option>
                            <option value="Dominican Republic">Dominican Republic</option>
                            <option value="Ecuador">Ecuador</option>
                            <option value="Egypt">Egypt</option>
                            <option value="El Salvador">El Salvador</option>
                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                            <option value="Eritrea">Eritrea</option>
                            <option value="Estonia">Estonia</option>
                            <option value="Eswatini">Eswatini</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Fiji">Fiji</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="Gabon">Gabon</option>
                            <option value="Gambia">Gambia</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Greece">Greece</option>
                            <option value="Grenada">Grenada</option>
                            <option value="Guatemala">Guatemala</option>
                            <option value="Guinea">Guinea</option>
                            <option value="Guinea-Bissau">Guinea-Bissau</option>
                            <option value="Guyana">Guyana</option>
                            <option value="Haiti">Haiti</option>
                            <option value="Honduras">Honduras</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Ivory Coast">Ivory Coast</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="Japan">Japan</option>
                            <option value="Jordan">Jordan</option>
                            <option value="Kazakhstan">Kazakhstan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="Kiribati">Kiribati</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                            <option value="Laos">Laos</option>
                            <option value="Latvia">Latvia</option>
                            <option value="Lebanon">Lebanon</option>
                            <option value="Lesotho">Lesotho</option>
                            <option value="Liberia">Liberia</option>
                            <option value="Libya">Libya</option>
                            <option value="Liechtenstein">Liechtenstein</option>
                            <option value="Lithuania">Lithuania</option>
                            <option value="Luxembourg">Luxembourg</option>
                            <option value="Madagascar">Madagascar</option>
                            <option value="Malawi">Malawi</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Maldives">Maldives</option>
                            <option value="Mali">Mali</option>
                            <option value="Malta">Malta</option>
                            <option value="Marshall Islands">Marshall Islands</option>
                            <option value="Mauritania">Mauritania</option>
                            <option value="Mauritius">Mauritius</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Micronesia">Micronesia</option>
                            <option value="Moldova">Moldova</option>
                            <option value="Monaco">Monaco</option>
                            <option value="Mongolia">Mongolia</option>
                            <option value="Montenegro">Montenegro</option>
                            <option value="Morocco">Morocco</option>
                            <option value="Mozambique">Mozambique</option>
                            <option value="Myanmar">Myanmar</option>
                            <option value="Namibia">Namibia</option>
                            <option value="Nauru">Nauru</option>
                            <option value="Nepal">Nepal</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nicaragua">Nicaragua</option>
                            <option value="Niger">Niger</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="North Macedonia">North Macedonia</option>
                            <option value="Norway">Norway</option>
                            <option value="Oman">Oman</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Palau">Palau</option>
                            <option value="Palestine">Palestine</option>
                            <option value="Panama">Panama</option>
                            <option value="Papua New Guinea">Papua New Guinea</option>
                            <option value="Paraguay">Paraguay</option>
                            <option value="Peru">Peru</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Rwanda">Rwanda</option>
                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                            <option value="Saint Lucia">Saint Lucia</option>
                            <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                            <option value="Samoa">Samoa</option>
                            <option value="San Marino">San Marino</option>
                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Senegal">Senegal</option>
                            <option value="Serbia">Serbia</option>
                            <option value="Seychelles">Seychelles</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Slovakia">Slovakia</option>
                            <option value="Slovenia">Slovenia</option>
                            <option value="Solomon Islands">Solomon Islands</option>
                            <option value="Somalia">Somalia</option>
                            <option value="South Africa">South Africa</option>
                            <option value="South Korea">South Korea</option>
                            <option value="South Sudan">South Sudan</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sudan">Sudan</option>
                            <option value="Suriname">Suriname</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Syria">Syria</option>
                            <option value="Taiwan">Taiwan</option>
                            <option value="Tajikistan">Tajikistan</option>
                            <option value="Tanzania">Tanzania</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Timor-Leste">Timor-Leste</option>
                            <option value="Togo">Togo</option>
                            <option value="Tonga">Tonga</option>
                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                            <option value="Tunisia">Tunisia</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Turkmenistan">Turkmenistan</option>
                            <option value="Tuvalu">Tuvalu</option>
                            <option value="Uganda">Uganda</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="Uruguay">Uruguay</option>
                            <option value="Uzbekistan">Uzbekistan</option>
                            <option value="Vatican City">Vatican City</option>
                            <option value="Venezuela">Venezuela</option>
                            <option value="Vietnam">Vietnam</option>
                            <option value="Yemen">Yemen</option>
                            <option value="Zambia">Zambia</option>
                            <option value="Zimbabwe">Zimbabwe</option>
                        </select>
                        <div class="invalid-feedback" id="country-error"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Create Password *</label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Create a password" required>
                        <div class="invalid-feedback" id="password-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Confirm your password" required>
                        <div class="invalid-feedback" id="password_confirmation-error"></div>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 6px; margin-bottom: 20px;">
                    <label class="form-label" for="referral_code">
                        <i class="fa-solid fa-tag" style="color: var(--color-primary-blue);"></i> Growth Partner Code (Optional)
                    </label>
                    <div style="position: relative;">
                        <input type="text" id="referral_code" name="referral_code" class="form-input" placeholder="Enter partner code" value="{{ request('ref') ?: request('partner_code') ?: request('referral_code') }}" style="text-transform: uppercase; font-family: monospace; font-weight: 600;" oninput="this.value = this.value.toUpperCase()">
                    </div>
                    <div id="referral_code_feedback" style="display: none; font-size: 0.85rem; margin-top: 6px; font-weight: 500;"></div>
                </div>

                <div class="login-actions">
                    <span>Already have a SHNOUP Business account? <a href="{{ route('login') }}">Log In</a></span>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-dark btn-block next-step" data-next="2">Next <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 2: Business Details -->
            <div class="form-step" id="step-2">
                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="terms-item">
                        <input type="checkbox" id="valid_entity_confirmation" name="valid_entity_confirmation" value="1" required checked>
                        <span class="terms-label">I confirm that the company named in this application is a validly registered business entity, operating in full compliance with all applicable local laws and regulations, and that I am authorised to act and provide information on its behalf.*</span>
                    </label>
                    <div class="invalid-feedback" id="valid_entity_confirmation-error" style="display: block;"></div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="business_name">Company Name (Optional)</label>
                        <input type="text" id="business_name" name="business_name" class="form-input" placeholder="Enter company name (or leave empty if self-employed)">
                        <div class="invalid-feedback" id="business_name-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="business_type">Company Type *</label>
                        <select id="business_type" name="business_type" class="form-input" required>
                            <option value="">Select Company Type</option>
                            <option value="Limited Company">Limited Company</option>
                            <option value="Sole Trader / Self-Employed">Sole Trader / Self-Employed</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Charity / Non-Profit Organisation">Charity / Non-Profit Organisation</option>
                            <option value="Government Organisation">Government Organisation</option>
                            <option value="Educational Institution">Educational Institution</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="invalid-feedback" id="business_type-error"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tax_id">Company Number (if applicable)</label>
                        <input type="text" id="tax_id" name="tax_id" class="form-input" placeholder="Enter company number (optional)">
                        <div class="invalid-feedback" id="tax_id-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="postal_address">Company Postal Address</label>
                        <input type="text" id="postal_address" name="postal_address" class="form-input" placeholder="Enter company postal address">
                        <div class="invalid-feedback" id="postal_address-error"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="vat_location">VAT Registration Location (if applicable)</label>
                        <select id="vat_location" name="vat_location" class="form-input">
                            <option value="">Not VAT registered</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Brazil">Brazil</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cabo Verde">Cabo Verde</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Central African Republic">Central African Republic</option>
                            <option value="Chad">Chad</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Comoros">Comoros</option>
                            <option value="Congo">Congo</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominica">Dominica</option>
                            <option value="Dominican Republic">Dominican Republic</option>
                            <option value="Ecuador">Ecuador</option>
                            <option value="Egypt">Egypt</option>
                            <option value="El Salvador">El Salvador</option>
                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                            <option value="Eritrea">Eritrea</option>
                            <option value="Estonia">Estonia</option>
                            <option value="Eswatini">Eswatini</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Fiji">Fiji</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="Gabon">Gabon</option>
                            <option value="Gambia">Gambia</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Greece">Greece</option>
                            <option value="Grenada">Grenada</option>
                            <option value="Guatemala">Guatemala</option>
                            <option value="Guinea">Guinea</option>
                            <option value="Guinea-Bissau">Guinea-Bissau</option>
                            <option value="Guyana">Guyana</option>
                            <option value="Haiti">Haiti</option>
                            <option value="Honduras">Honduras</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Ivory Coast">Ivory Coast</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="Japan">Japan</option>
                            <option value="Jordan">Jordan</option>
                            <option value="Kazakhstan">Kazakhstan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="Kiribati">Kiribati</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                            <option value="Laos">Laos</option>
                            <option value="Latvia">Latvia</option>
                            <option value="Lebanon">Lebanon</option>
                            <option value="Lesotho">Lesotho</option>
                            <option value="Liberia">Liberia</option>
                            <option value="Libya">Libya</option>
                            <option value="Liechtenstein">Liechtenstein</option>
                            <option value="Lithuania">Lithuania</option>
                            <option value="Luxembourg">Luxembourg</option>
                            <option value="Madagascar">Madagascar</option>
                            <option value="Malawi">Malawi</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Maldives">Maldives</option>
                            <option value="Mali">Mali</option>
                            <option value="Malta">Malta</option>
                            <option value="Marshall Islands">Marshall Islands</option>
                            <option value="Mauritania">Mauritania</option>
                            <option value="Mauritius">Mauritius</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Micronesia">Micronesia</option>
                            <option value="Moldova">Moldova</option>
                            <option value="Monaco">Monaco</option>
                            <option value="Mongolia">Mongolia</option>
                            <option value="Montenegro">Montenegro</option>
                            <option value="Morocco">Morocco</option>
                            <option value="Mozambique">Mozambique</option>
                            <option value="Myanmar">Myanmar</option>
                            <option value="Namibia">Namibia</option>
                            <option value="Nauru">Nauru</option>
                            <option value="Nepal">Nepal</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nicaragua">Nicaragua</option>
                            <option value="Niger">Niger</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="North Macedonia">North Macedonia</option>
                            <option value="Norway">Norway</option>
                            <option value="Oman">Oman</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Palau">Palau</option>
                            <option value="Palestine">Palestine</option>
                            <option value="Panama">Panama</option>
                            <option value="Papua New Guinea">Papua New Guinea</option>
                            <option value="Paraguay">Paraguay</option>
                            <option value="Peru">Peru</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Rwanda">Rwanda</option>
                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                            <option value="Saint Lucia">Saint Lucia</option>
                            <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                            <option value="Samoa">Samoa</option>
                            <option value="San Marino">San Marino</option>
                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Senegal">Senegal</option>
                            <option value="Serbia">Serbia</option>
                            <option value="Seychelles">Seychelles</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Slovakia">Slovakia</option>
                            <option value="Slovenia">Slovenia</option>
                            <option value="Solomon Islands">Solomon Islands</option>
                            <option value="Somalia">Somalia</option>
                            <option value="South Africa">South Africa</option>
                            <option value="South Korea">South Korea</option>
                            <option value="South Sudan">South Sudan</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sudan">Sudan</option>
                            <option value="Suriname">Suriname</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Syria">Syria</option>
                            <option value="Taiwan">Taiwan</option>
                            <option value="Tajikistan">Tajikistan</option>
                            <option value="Tanzania">Tanzania</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Timor-Leste">Timor-Leste</option>
                            <option value="Togo">Togo</option>
                            <option value="Tonga">Tonga</option>
                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                            <option value="Tunisia">Tunisia</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Turkmenistan">Turkmenistan</option>
                            <option value="Tuvalu">Tuvalu</option>
                            <option value="Uganda">Uganda</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="Uruguay">Uruguay</option>
                            <option value="Uzbekistan">Uzbekistan</option>
                            <option value="Vatican City">Vatican City</option>
                            <option value="Venezuela">Venezuela</option>
                            <option value="Vietnam">Vietnam</option>
                            <option value="Yemen">Yemen</option>
                            <option value="Zambia">Zambia</option>
                            <option value="Zimbabwe">Zimbabwe</option>
                        </select>
                        <div class="invalid-feedback" id="vat_location-error"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="vat_number">VAT Registration Number (if applicable)</label>
                        <input type="text" id="vat_number" name="vat_number" class="form-input" placeholder="Enter VAT number (optional)">
                        <div class="invalid-feedback" id="vat_number-error"></div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-secondary prev-step" data-prev="1" style="background: #E2E8F0; color: #1E2836;"><i class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-dark next-step" data-next="3" style="flex: 1;">Next <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Brand Information & Rights -->
            <div class="form-step" id="step-3">
                <h4 style="margin-bottom: 12px; font-size: 1rem; color: var(--color-primary-text-light);">Brand Information</h4>
                <p style="font-size: 0.85rem; color: var(--color-secondary-text); margin-bottom: 14px;">Please list the brand names you intend to promote.</p>

                <div id="brandsListContainer">
                    <div class="form-group brand-input-group">
                        <label class="form-label">Brand Name</label>
                        <input type="text" name="brands_to_sell[]" class="form-input brand-name-input" placeholder="Enter brand name (e.g. BrandA)">
                    </div>
                </div>

                <button type="button" class="btn-add-dynamic" id="addBrandBtn">
                    <i class="fa-solid fa-circle-plus"></i> + Add Another Brand (<span id="brandCountLabel">1</span>/5)
                </button>

                <div class="form-group" style="margin-top: 10px; margin-bottom: 20px;">
                    <label class="terms-item">
                        <input type="checkbox" id="is_unbranded" name="is_unbranded" value="1">
                        <span class="terms-label">I am not promoting any branded products or services. I only sell unbranded products or services.</span>
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label" for="selling_branded_products">Do you own or have authorised 'rights' from the Brand Owner to promote these brands?</label>
                    <select id="selling_branded_products" name="selling_branded_products" class="form-input" required>
                        <option value="">Select Option</option>
                        <option value="Yes – I own registered trademarks for all brands I promote.">Yes – I own registered trademarks for all brands I promote.</option>
                        <option value="Yes – I have trademark applications pending for some brands.">Yes – I have trademark applications pending for some brands.</option>
                        <option value="No – I do not own the trademarks, but I have legal authority to sell or promote these brands.">No – I do not own the trademarks, but I have legal authority to sell or promote these brands.</option>
                        <option value="No – I do not own the trademarks and I do not have legal authority to sell or promote these brands.">No – I do not own the trademarks and I do not have legal authority to sell or promote these brands.</option>
                        <option value="Not sure!">Not sure!</option>
                    </select>
                    <div class="invalid-feedback" id="selling_branded_products-error"></div>
                </div>

                <!-- Dynamic Trademark Numbers section (Appears for Option 1 or 2) -->
                <div id="trademarksSection" style="display: none; margin-top: 20px;">
                    <p style="font-size: 0.85rem; color: var(--color-secondary-text); margin-bottom: 10px;">Please list trademark numbers you either own or have the legal rights to advertise:</p>
                    <div id="trademarksListContainer">
                        <div class="form-group trademark-input-group">
                            <label class="form-label">Trademark Number</label>
                            <input type="text" name="trademark_numbers[]" class="form-input trademark-input" placeholder="Enter trademark number">
                        </div>
                    </div>

                    <button type="button" class="btn-add-dynamic" id="addTrademarkBtn">
                        <i class="fa-solid fa-circle-plus"></i> + Add Another Trademark (<span id="trademarkCountLabel">1</span>/5)
                    </button>
                </div>

                <div class="terms-checkbox-list" style="margin-top: 20px;">
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="terms-item">
                            <input type="checkbox" id="membership_payment_confirm" name="membership_payment_confirm" value="1" required checked>
                            <span class="terms-label">I understand that payment of £150.00 + VAT (£180.00 total) will be taken automatically upon registration for my first year of SHNOUP Business membership. My membership will then automatically renew each year at the prevailing annual membership fee (currently £300.00 + VAT), unless cancelled at least 7 days before the renewal date. I understand that failure to comply with SHNOUP’s eligibility or policy requirements may result in suspension or termination of my account, and that membership fees are non-refundable.*</span>
                        </label>
                        <div class="invalid-feedback" id="membership_payment_confirm-error" style="display: block;"></div>
                    </div>

                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="terms-item">
                            <input type="checkbox" id="brand_authorisation_confirmation" name="brand_authorisation_confirmation" value="1" required checked>
                            <span class="terms-label">I confirm that I hold full legal rights, authorisation, or ownership to promote each brand listed above and no others.*</span>
                        </label>
                        <div class="invalid-feedback" id="brand_authorisation_confirmation-error" style="display: block;"></div>
                    </div>

                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="terms-item">
                            <input type="checkbox" id="legal_authority_confirm" name="legal_authority_confirm" value="1" required checked>
                            <span class="terms-label">I confirm that I will not promote, upload, or reference any additional brands on SHNOUP without prior written approval from Brags & Partners Ltd, and understand that failure to comply may result in account suspension without refund.*</span>
                        </label>
                        <div class="invalid-feedback" id="legal_authority_confirm-error" style="display: block;"></div>
                    </div>

                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="terms-item">
                            <input type="checkbox" id="tc_agree" name="tc_agree" value="1" required checked>
                            <span class="terms-label">I accept the SHNOUP Business membership terms and agree to the Terms of Service & Privacy Policy.*</span>
                        </label>
                        <div class="invalid-feedback" id="tc_agree-error" style="display: block;"></div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-secondary prev-step" data-prev="2" style="background: #E2E8F0; color: #1E2836;"><i class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="submit" id="registerBtn" class="btn btn-primary" style="flex: 1;">Submit Application & Pay <i class="fa-solid fa-credit-card"></i></button>
                </div>
            </div>
        </form>

        <!-- Success Screen -->
        <div id="successScreen" class="success-container hidden">
            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h2>Application Submitted!</h2>
            <p style="color: var(--color-secondary-text); margin: 15px 0 25px 0; font-size: 0.95rem; line-height: 1.6;">
                Thank you for applying to join <strong>SHNOUP Business</strong>.<br>
                Your application is currently <strong>under review</strong>. We aim to review all applications within 48 working hours.
            </p>
            <a href="/" class="btn btn-primary btn-block">Return to Login</a>
        </div>
    </div>

</body>

</html>