@extends('layouts.admin')

@section('content')
   <div class="page-header d-flex justify-content-between align-items-center mb-4">

    <div class="page-title">
        <h1 class="mb-1">Seller Details</h1>
        <p class="mb-0">
            Comprehensive overview of seller registration details, vendor profiles, and subscriptions.
        </p>
    </div>

    <div class="d-flex align-items-center">
    <a href="{{ route('sellers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>

    <a href="{{ route('sellers.edit', $user->id) }}" class="btn btn-primary">
        <i class="fa-solid fa-user-pen"></i> Edit Seller
    </a>
</div>

</div>

    @if($user->seller_status === 'banned')
        <div class="card mb-4" style="background-color: #fef2f2; border: 1px solid #fca5a5; border-left: 5px solid #991b1b; padding: 16px 20px;">
            <div style="display: flex; align-items: flex-start; gap: 14px;">
                <i class="fa-solid fa-user-slash" style="font-size: 1.5rem; color: #991b1b; margin-top: 2px;"></i>
                <div>
                    <h3 style="margin: 0 0 4px 0; color: #7f1d1d; font-size: 1.05rem; font-weight: 700;">Account Permanently Banned</h3>
                    <p style="margin: 0; color: #991b1b; font-size: 0.9rem;">
                        <strong>Reason:</strong> {{ $user->ban_reason ?: 'No specific reason provided.' }}
                    </p>
                </div>
            </div>
        </div>
    @elseif($user->seller_status === 'suspended')
        <div class="card mb-4" style="background-color: #fff1f2; border: 1px solid #fecdd3; border-left: 5px solid #ef4444; padding: 16px 20px;">
            <div style="display: flex; align-items: flex-start; gap: 14px;">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.5rem; color: #ef4444; margin-top: 2px;"></i>
                <div>
                    <h3 style="margin: 0 0 4px 0; color: #991b1b; font-size: 1.05rem; font-weight: 700;">Account Suspended</h3>
                    <p style="margin: 0; color: #be123c; font-size: 0.9rem;">
                        <strong>Reason:</strong> {{ $user->suspension_reason ?: 'No specific reason provided.' }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: AVATAR CARD -->
        <div class="card" style="align-self: start;">
            <div class="profile-card-left">
                <div class="profile-large-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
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
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div class="profile-user-name" style="color: var(--color-primary-text-light);">{{ $user->name }}</div>
                <div class="profile-user-role">
                    <span class="status-badge info">Seller / Vendor</span>
                </div>
            </div>

            <div style="margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Account Status</span>
                        @if($user->pw_user_status === 'approved')
                            <span class="status-badge success">Approved</span>
                        @elseif($user->pw_user_status === 'banned')
                            <span class="status-badge danger" style="background: #fef2f2; color: #991b1b;">Banned</span>
                        @elseif($user->pw_user_status === 'suspended')
                            <span class="status-badge danger">Suspended</span>
                        @else
                            <span class="status-badge warning">Pending</span>
                        @endif
                    </div>

                        <div class="info-item">
                            <span class="info-label">Seller Status</span>
                            @if($user->seller_status === 'approved')
                                <span class="status-badge success">Approved</span>
                            @elseif($user->seller_status === 'banned')
                                <span class="status-badge danger" style="background: #fef2f2; color: #991b1b;">Banned</span>
                            @elseif($user->seller_status === 'suspended')
                                <span class="status-badge danger">Suspended</span>
                            @elseif($user->seller_status === 'rejected')
                                <span class="status-badge danger">Rejected</span>
                            @else
                                <span class="status-badge warning">Pending Verify</span>
                            @endif
                        </div>

                    <div class="info-item">
                        <span class="info-label">Health Score</span>
                        <span class="info-value" style="color: {{ ($user->health_score ?? 100) >= 90 ? '#16a34a' : (($user->health_score ?? 100) >= 50 ? '#d97706' : '#dc2626') }}; font-weight: 800;">
                            {{ $user->health_score ?? 100 }}%
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Official Warnings</span>
                        <span class="info-value" style="font-weight: 700;">
                            {{ $user->warnings_count ?? 0 }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Last Updated</span>
                        <span class="info-value">{{ $user->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: DETAILED TABS -->
        <div class="card">
            <div class="tabs-container" style="margin-bottom: 0;">
                <div class="tabs-nav">
                    <button type="button" class="tab-btn active" data-tab="basic">
                        <i class="fa-solid fa-id-card"></i> Account Info
                    </button>
                    <button type="button" class="tab-btn" data-tab="seller">
                        <i class="fa-solid fa-store"></i> Seller Profile
                    </button>
                    <button type="button" class="tab-btn" data-tab="subscription">
                        <i class="fa-solid fa-credit-card"></i> Subscription
                    </button>
                </div>

                <div class="tabs-content" style="margin-top: 20px;">
                    
                    <!-- TAB 1: BASIC ACCOUNT DETAILS -->
                    <div class="tab-pane active" id="basic">
                        <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-circle-info"></i> Basic Details</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Full Name</span>
                                <span class="info-value">{{ $user->name }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email Address</span>
                                <span class="info-value">{{ $user->email }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Phone Number</span>
                                <span class="info-value">{{ $user->phone ?: 'Not provided' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Billing Phone</span>
                                <span class="info-value">{{ $user->billing_phone ?: 'Not provided' }}</span>
                            </div>
                        </div>

                        <h3 class="section-title"><i class="fa-solid fa-earth-americas"></i> Address / Localization</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Country</span>
                                <span class="info-value">{{ $user->country ?: 'Not provided' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Country Code</span>
                                <span class="info-value">{{ $user->country_code ?: 'Not provided' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Registration Stage</span>
                                <span class="info-value">{{ $user->registration_stage }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: SELLER DETAILS -->
                        <div class="tab-pane" id="seller">
                            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-shop"></i> Store & Business Profile</h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <span class="info-label">Store Name</span>
                                    <span class="info-value" style="color: var(--color-primary-blue);">{{ $user->dokan_store_name ?: 'Not provided' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Business Name</span>
                                    <span class="info-value">{{ $user->dokan_custom_business_name ?: 'Not provided' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Business Type</span>
                                    <span class="info-value">
                                        @if($user->dokan_custom_business_type === 'sole_trader') Sole Trader
                                        @elseif($user->dokan_custom_business_type === 'ltd') Private Limited Company (Ltd)
                                        @elseif($user->dokan_custom_business_type === 'partnership') Partnership
                                        @elseif($user->dokan_custom_business_type === 'shopper') Shopper
                                        @else {{ $user->dokan_custom_business_type ?: 'Not provided' }}
                                        @endif
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Account Type</span>
                                    <span class="info-value">{{ $user->dokan_custom_account_type ?: 'Not provided' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Tax ID / VAT</span>
                                    <span class="info-value">{{ $user->dokan_custom_tax_id ?: 'Not provided' }}</span>
                                </div>
                            </div>

                            <h3 class="section-title"><i class="fa-solid fa-gear"></i> Seller Settings & Products</h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <span class="info-label">Enable Selling</span>
                                    <span class="info-value">
                                        @if($user->dokan_enable_selling === 'yes')
                                            <span class="status-badge success">Yes</span>
                                        @else
                                            <span class="status-badge danger">No</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">UK Only Shipping</span>
                                    <span class="info-value">
                                        @if($user->uk_only_shipping === 'yes')
                                            <span class="status-badge success">Yes</span>
                                        @else
                                            <span class="status-badge danger">No</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Selling Branded Products</span>
                                    <span class="info-value" style="text-transform: capitalize;">{{ $user->dokan_custom_selling_branded_products ?: 'no' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Brands Intended to Sell</span>
                                    <span class="info-value">{{ $user->dokan_custom_brands_to_sell ?: '—' }}</span>
                                </div>
                            </div>

                            <h3 class="section-title"><i class="fa-solid fa-shield-halved"></i> Verification Documents</h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <span class="info-label">Business Registration Proof</span>
                                    @if($user->dokan_custom_business_registration_proof)
                                        <a href="{{ public_asset('storage/' . ltrim($user->dokan_custom_business_registration_proof, '/')) }}" target="_blank" class="proof-preview-btn">
                                            <i class="fa-solid fa-file-pdf"></i> View Proof Document
                                        </a>
                                    @else
                                        <span class="info-value" style="color: var(--color-secondary-text);">No upload provided</span>
                                    @endif
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Brand Ownership Proof</span>
                                    @if($user->dokan_custom_brand_ownership_proof && is_array($user->dokan_custom_brand_ownership_proof) && count($user->dokan_custom_brand_ownership_proof) > 0)
                                        <a href="{{ public_asset('storage/' . ltrim($user->dokan_custom_brand_ownership_proof[0], '/')) }}" target="_blank" class="proof-preview-btn">
                                            <i class="fa-solid fa-file-pdf"></i> View Proof Document
                                        </a>
                                    @else
                                        <span class="info-value" style="color: var(--color-secondary-text);">No upload provided</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                    <!-- TAB 3: SUBSCRIPTION DETAILS -->
                        <div class="tab-pane" id="subscription">
                            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-receipt"></i> Plan Information</h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <span class="info-label">Subscription Status</span>
                                    @if($user->isSubscriptionActive())
                                        <span class="status-badge success">Active</span>
                                    @elseif($user->vendor_subscription_active === 'cancelled')
                                        <span class="status-badge warning">Cancelled</span>
                                    @else
                                        <span class="status-badge danger">Inactive</span>
                                    @endif
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Current Plan</span>
                                    <span class="info-value" style="color: var(--color-accent-orange); font-weight: 700;">{{ $user->vendor_subscription_plan ?: '—' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Plan Expiry Date</span>
                                    <span class="info-value">
                                        {{ $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('M d, Y (h:i A)') : '—' }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Attributed Growth Partner</span>
                                    <span class="info-value">
                                        @if($user->referredByPartner)
                                            <a href="{{ route('admin.partners.show', $user->referredByPartner->id) }}" style="color: var(--color-primary-blue, #2B9EF5); font-weight: 700; text-decoration: none;">
                                                <i class="fa-solid fa-handshake"></i> {{ $user->referredByPartner->partner_code }}
                                                ({{ $user->referredByPartner->user ? $user->referredByPartner->user->name : 'Partner' }})
                                            </a>
                                            <span style="font-size: 0.8rem; color: #10b981; margin-left: 6px;">
                                                [{{ number_format($user->referredByPartner->commission_percentage, 0) }}% Comm.]
                                            </span>
                                        @else
                                            <span style="color: var(--color-secondary-text);">None (Direct Signup)</span>
                                        @endif
                                    </span>
                                </div>
                            </div>


                        </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(btn => {
                btn.addEventListener('click', function () {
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
        });
    </script>
@endsection
