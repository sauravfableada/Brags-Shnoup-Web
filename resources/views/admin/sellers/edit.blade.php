@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Seller Details</h1>
            <p>Modify credentials, role details, vendor configurations, or subscription plans.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('sellers.index') }}" class="btn"
                style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('sellers.update', $user->id) }}" method="POST" enctype="multipart/form-data"
        novalidate>
        @csrf
        @method('PUT')

        <div class="tabs-container">
            <!-- Tabs Navigation -->
            <div class="tabs-nav">
                <button type="button" class="tab-btn active" data-tab="basic-info">
                    <i class="fa-solid fa-user-gear"></i> Basic Account Info
                </button>
                <button type="button" class="tab-btn" data-tab="seller-profile" id="seller-tab-btn">
                    <i class="fa-solid fa-store"></i> Seller Profile (Dokan)
                </button>
            </div>

            <!-- Tab Panes -->
            <div class="tabs-content">

                <!-- TAB 1: BASIC INFO -->
                <div class="tab-pane active" id="basic-info">
                    <div class="card">
                        <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-address-card"></i> Account Credentials & Personal Details</h3>
                        


                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Full Name <span
                                        style="color: var(--color-error);">*</span></label>
                                <input type="text" name="name" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('name', $user->name) }}" placeholder="John Doe" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Email Address <span
                                        style="color: var(--color-error);">*</span></label>
                                <input type="email" name="email" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('email', $user->email) }}" placeholder="john@example.com" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Profile Image (JPG, PNG, WebP, max 50MB)</label>
                                <input type="file" name="avatar" id="avatar-input" class="form-input" accept="image/*" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); padding: 7px;">
                                <div style="margin-top: 10px;">
                                    @php
                                        $avatarUrl = null;
                                        if ($user->avatar) {
                                            if (filter_var($user->avatar, FILTER_VALIDATE_URL)) {
                                                $avatarUrl = $user->avatar;
                                            } else {
                                                $avatarUrl = public_asset('storage/' . $user->avatar);
                                            }
                                        }
                                    @endphp
                                    <img id="avatar-preview" src="{{ $avatarUrl }}" alt="Preview" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-drawer-divider); {{ $avatarUrl ? 'display: block;' : 'display: none;' }}">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="form-label" style="color: var(--color-drawer-text);">Role <span
                                        style="color: var(--color-error);">*</span></label>
                                <input type="hidden" name="role" value="seller">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">New Password <span
                                        style="font-weight: normal; font-size: 0.8rem; color: var(--color-secondary-text);">(Leave
                                        blank to keep current)</span></label>
                                <input type="password" name="password" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    placeholder="Min 8 characters">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Confirm New
                                    Password</label>
                                <input type="password" name="password_confirmation" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    placeholder="Re-enter password">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Account Status <span
                                        style="color: var(--color-error);">*</span></label>
                                <select name="pw_user_status" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="approved"
                                        {{ old('pw_user_status', $user->pw_user_status) === 'approved' ? 'selected' : '' }}>
                                        Approved</option>
                                    <option value="pending"
                                        {{ old('pw_user_status', $user->pw_user_status) === 'pending' ? 'selected' : '' }}>
                                        Pending Approval</option>
                                    <option value="suspended"
                                        {{ old('pw_user_status', $user->pw_user_status) === 'suspended' ? 'selected' : '' }}>
                                        Suspended</option>
                                    <option value="banned"
                                        {{ old('pw_user_status', $user->pw_user_status) === 'banned' ? 'selected' : '' }}>
                                        Banned</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="section-title"><i class="fa-solid fa-phone"></i> Contact & Location Details</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Phone Number</label>
                                <input type="text" name="phone" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('phone', $user->phone) }}" placeholder="+1 234 567 8900">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Billing Phone</label>
                                <input type="text" name="billing_phone" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('billing_phone', $user->billing_phone) }}"
                                    placeholder="+1 234 567 8900">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Country</label>
                                <input type="text" name="country" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('country', $user->country) }}" placeholder="United Kingdom">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Country Code</label>
                                <input type="text" name="country_code" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('country_code', $user->country_code) }}" placeholder="GB">
                            </div>
                            
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label" style="color: var(--color-drawer-text); font-weight: 600;">
                                    <i class="fa-solid fa-handshake" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 4px;"></i> Assigned Growth Partner
                                </label>
                                <select name="referred_by_partner_id" class="form-select" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); width: 100%; height: 42px;">
                                    <option value="">-- No Growth Partner (Unassigned) --</option>
                                    @if(isset($partners))
                                    @foreach($partners as $p)
                                    <option value="{{ $p->id }}" {{ old('referred_by_partner_id', $user->referred_by_partner_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->partner_code }} - {{ $p->user ? $p->user->name : 'Partner' }} ({{ number_format($p->commission_percentage, 0) }}% Commission)
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                                <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                                    Attributing this seller to a Growth Partner ensures subscription commissions will automatically be credited to them.
                                </small>
                            </div>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                            <a href="{{ route('sellers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">Cancel</a>
                            <button type="button" class="btn btn-primary" onclick="document.querySelector('#seller-tab-btn').click()">
                                Next <i class="fa-solid fa-arrow-right" style="margin-left: 5px;"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: SELLER PROFILE (DOKAN) -->
                <div class="tab-pane" id="seller-profile">
                    <div class="card">
                        <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-briefcase"></i> Business
                            Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Store Name</label>
                                <input type="text" name="dokan_store_name" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('dokan_store_name', $user->dokan_store_name) }}"
                                    placeholder="My Awesome Store">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Business/Company
                                    Name</label>
                                <input type="text" name="dokan_custom_business_name" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('dokan_custom_business_name', $user->dokan_custom_business_name) }}"
                                    placeholder="Example Ltd">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Business Type</label>
                                <select name="dokan_custom_business_type" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="">Select Business Type</option>
                                    <option value="sole_trader"
                                        {{ old('dokan_custom_business_type', $user->dokan_custom_business_type) === 'sole_trader' ? 'selected' : '' }}>
                                        Sole Trader</option>
                                    <option value="ltd"
                                        {{ old('dokan_custom_business_type', $user->dokan_custom_business_type) === 'ltd' ? 'selected' : '' }}>
                                        Private Limited Company (Ltd)</option>
                                    <option value="partnership"
                                        {{ old('dokan_custom_business_type', $user->dokan_custom_business_type) === 'partnership' ? 'selected' : '' }}>
                                        Partnership</option>
                                    <option value="shopper"
                                        {{ old('dokan_custom_business_type', $user->dokan_custom_business_type) === 'shopper' ? 'selected' : '' }}>
                                        Shopper / Hobbyist</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Account Type</label>
                                <input type="text" name="dokan_custom_account_type" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('dokan_custom_account_type', $user->dokan_custom_account_type) }}"
                                    placeholder="Standard, premium etc.">
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Tax ID / VAT
                                    Registration Number</label>
                                <input type="text" name="dokan_custom_tax_id" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('dokan_custom_tax_id', $user->dokan_custom_tax_id) }}"
                                    placeholder="VAT123456789">
                            </div>
                        </div>

                        <h3 class="section-title"><i class="fa-solid fa-gear"></i> Store Settings & Capabilities</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Enable Selling <span
                                        style="color: var(--color-error);">*</span></label>
                                <select name="dokan_enable_selling" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="yes"
                                        {{ old('dokan_enable_selling', $user->dokan_enable_selling) === 'yes' ? 'selected' : '' }}>
                                        Yes</option>
                                    <option value="no"
                                        {{ old('dokan_enable_selling', $user->dokan_enable_selling) === 'no' ? 'selected' : '' }}>
                                        No</option>
                                </select>
                            </div>

                            <div class="form-group" style="display: none;">
                                <label class="form-label" style="color: var(--color-drawer-text);">Seller Status <span
                                        style="color: var(--color-error);">*</span></label>
                                <select name="seller_status" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="pending_verification"
                                        {{ old('seller_status', $user->seller_status) === 'pending_verification' ? 'selected' : '' }}>
                                        Pending Verification</option>
                                    <option value="approved"
                                        {{ old('seller_status', $user->seller_status) === 'approved' ? 'selected' : '' }}>
                                        Approved</option>
                                    <option value="rejected"
                                        {{ old('seller_status', $user->seller_status) === 'rejected' ? 'selected' : '' }}>
                                        Rejected</option>
                                    <option value="suspended"
                                        {{ old('seller_status', $user->seller_status) === 'suspended' ? 'selected' : '' }}>
                                        Suspended</option>
                                    <option value="banned"
                                        {{ old('seller_status', $user->seller_status) === 'banned' ? 'selected' : '' }}>
                                        Banned</option>
                                </select>
                            </div>

                            <div class="form-group" id="suspension_reason_group" style="{{ old('seller_status', $user->seller_status) === 'suspended' ? '' : 'display: none;' }}">
                                <label class="form-label" style="color: var(--color-drawer-text);">Suspension Reason</label>
                                <textarea name="suspension_reason" class="form-input" rows="3"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); height: auto;"
                                    placeholder="Specify reason for account suspension...">{{ old('suspension_reason', $user->suspension_reason) }}</textarea>
                            </div>

                            <div class="form-group" id="ban_reason_group" style="{{ old('seller_status', $user->seller_status) === 'banned' ? '' : 'display: none;' }}">
                                <label class="form-label" style="color: var(--color-drawer-text);">Ban Reason</label>
                                <textarea name="ban_reason" class="form-input" rows="3"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); height: auto;"
                                    placeholder="Specify reason for permanent account ban...">{{ old('ban_reason', $user->ban_reason) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">UK Only Shipping <span
                                        style="color: var(--color-error);">*</span></label>
                                <select name="uk_only_shipping" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="no"
                                        {{ old('uk_only_shipping', $user->uk_only_shipping) === 'no' ? 'selected' : '' }}>
                                        No (Worldwide)</option>
                                    <option value="yes"
                                        {{ old('uk_only_shipping', $user->uk_only_shipping) === 'yes' ? 'selected' : '' }}>
                                        Yes (UK Only)</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="section-title"><i class="fa-solid fa-tags"></i> Product Catalog Info</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Selling Branded
                                    Products?</label>
                                <select name="dokan_custom_selling_branded_products" class="form-select"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                                    <option value="no"
                                        {{ old('dokan_custom_selling_branded_products', $user->dokan_custom_selling_branded_products) === 'no' ? 'selected' : '' }}>
                                        No</option>
                                    <option value="yes"
                                        {{ old('dokan_custom_selling_branded_products', $user->dokan_custom_selling_branded_products) === 'yes' ? 'selected' : '' }}>
                                        Yes</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Brands Intended to
                                    Sell</label>
                                <input type="text" name="dokan_custom_brands_to_sell" class="form-input"
                                    style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                                    value="{{ old('dokan_custom_brands_to_sell', $user->dokan_custom_brands_to_sell) }}"
                                    placeholder="Nike, Adidas etc. (comma separated)">
                            </div>
                        </div>

                        <h3 class="section-title"><i class="fa-solid fa-upload"></i> Document Verification Proofs</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Business Registration
                                    Proof (PDF, JPG, PNG)</label>
                                @if ($user->dokan_custom_business_registration_proof)
                                    <div style="margin-bottom: 8px;">
                                        <a href="{{ public_asset('storage/' . ltrim($user->dokan_custom_business_registration_proof, '/')) }}"
                                            target="_blank" style="color: var(--color-primary-blue); font-size: 0.9rem;">
                                            <i class="fa-solid fa-file-pdf"></i> View Current Registration Proof
                                        </a>
                                    </div>
                                @endif
                                <div class="file-upload-zone"
                                    style="background-color: var(--color-workspace-bg); border: 2px dashed var(--color-drawer-divider);">
                                    <i class="fa-solid fa-file-invoice"
                                        style="font-size: 1.5rem; color: var(--color-secondary-text);"></i>
                                    <span class="upload-text" style="color: var(--color-secondary-text);">Click to upload
                                        new business registration proof</span>
                                    <input type="file" name="dokan_custom_business_registration_proof_file">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="color: var(--color-drawer-text);">Brand Ownership
                                    Authorization Proof (PDF, JPG, PNG)</label>
                                @if (
                                    $user->dokan_custom_brand_ownership_proof &&
                                        is_array($user->dokan_custom_brand_ownership_proof) &&
                                        count($user->dokan_custom_brand_ownership_proof) > 0)
                                    <div style="margin-bottom: 8px;">
                                        <a href="{{ public_asset('storage/' . ltrim($user->dokan_custom_brand_ownership_proof[0], '/')) }}"
                                            target="_blank" style="color: var(--color-primary-blue); font-size: 0.9rem;">
                                            <i class="fa-solid fa-file-pdf"></i> View Current Authorization Proof
                                        </a>
                                    </div>
                                @endif
                                <div class="file-upload-zone"
                                    style="background-color: var(--color-workspace-bg); border: 2px dashed var(--color-drawer-divider);">
                                    <i class="fa-solid fa-file-shield"
                                        style="font-size: 1.5rem; color: var(--color-secondary-text);"></i>
                                    <span class="upload-text" style="color: var(--color-secondary-text);">Click to upload
                                        new authorization letter/proof</span>
                                    <input type="file" name="dokan_custom_brand_ownership_proof_file">
                                </div>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center;">
                            <button type="button" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);" onclick="document.querySelector('[data-tab=\'basic-info\']').click()">
                                <i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i> Previous
                            </button>
                            <div style="display: flex; gap: 10px;">
                                <a href="{{ route('sellers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i> Update Seller
                                </button>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </div>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('user-role-select');
            const sellerTabBtn = document.getElementById('seller-tab-btn');
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            // Handle tab switching
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetTabId = this.getAttribute('data-tab');

                    // Set button active
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    // Set pane active
                    tabPanes.forEach(pane => {
                        pane.classList.remove('active');
                        if (pane.getAttribute('id') === targetTabId) {
                            pane.classList.add('active');
                        }
                    });
                });
            });

            // All tabs visible for sellers

            // Handle file input text update dynamically
            const fileInputs = document.querySelectorAll('.file-upload-zone input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        const filename = this.files[0].name;
                        const labelText = this.closest('.file-upload-zone').querySelector(
                            '.upload-text');
                        labelText.innerHTML =
                            `Selected file: <strong style="color: var(--color-success);">${filename}</strong>`;

                        // Clear validation error on change
                        this.classList.remove('is-invalid');
                        this.closest('.file-upload-zone').style.borderColor = '';
                        const errorDiv = this.closest('.form-group').querySelector(
                            '.invalid-feedback');
                        if (errorDiv) errorDiv.style.display = 'none';
                    }
                });
            });

            // Clear validation error on input change
            const textInputs = document.querySelectorAll('.form-input, .form-select');
            textInputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.classList.remove('is-invalid');
                    this.style.borderColor = '';
                    const errorDiv = this.parentElement.querySelector('.invalid-feedback');
                    if (errorDiv) errorDiv.style.display = 'none';
                });
                input.addEventListener('change', function() {
                    this.classList.remove('is-invalid');
                    this.style.borderColor = '';
                    const errorDiv = this.parentElement.querySelector('.invalid-feedback');
                    if (errorDiv) errorDiv.style.display = 'none';
                });
            });
            // Avatar Preview
            const avatarInput = document.getElementById('avatar-input');
            const avatarPreview = document.getElementById('avatar-preview');
            if (avatarInput) {
                avatarInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            avatarPreview.src = e.target.result;
                            avatarPreview.style.display = 'block';
                        }
                        reader.readAsDataURL(file);
                    } else {
                        // Revert to original if cancelled and there is no original
                        // In edit mode we just keep it or hide if there wasn't one
                        if (avatarPreview.src.includes('data:image')) {
                             avatarPreview.style.display = 'none';
                        }
                    }
                });
            }

            const sellerStatusSelect = document.querySelector('select[name="seller_status"]');
            const suspensionReasonGroup = document.getElementById('suspension_reason_group');
            const banReasonGroup = document.getElementById('ban_reason_group');

            if (sellerStatusSelect) {
                sellerStatusSelect.parentElement.style.display = 'none';
                sellerStatusSelect.addEventListener('change', function() {
                    const status = this.value;
                    if (status === 'suspended') {
                        suspensionReasonGroup.style.display = 'block';
                        banReasonGroup.style.display = 'none';
                    } else if (status === 'banned') {
                        banReasonGroup.style.display = 'block';
                        suspensionReasonGroup.style.display = 'none';
                    } else {
                        suspensionReasonGroup.style.display = 'none';
                        banReasonGroup.style.display = 'none';
                    }
                });
            }

            const accountStatus = document.querySelector('select[name="pw_user_status"]');

            if (accountStatus && sellerStatusSelect) {
                function syncStatus() {
                    if (accountStatus.value === 'approved') {
                        sellerStatusSelect.value = 'approved';
                    } else if (accountStatus.value === 'pending') {
                        sellerStatusSelect.value = 'pending_verification';
                    } else if (accountStatus.value === 'suspended') {
                        sellerStatusSelect.value = 'suspended';
                    } else if (accountStatus.value === 'banned') {
                        sellerStatusSelect.value = 'banned';
                    }
                    
                    // Dispatch change event to trigger the suspension/ban reason fields
                    const event = new Event('change');
                    sellerStatusSelect.dispatchEvent(event);
                }
                
                accountStatus.addEventListener('change', syncStatus);
                syncStatus(); // Sync on load
            }
        });
    </script>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
