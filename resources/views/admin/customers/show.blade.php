@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Customer Details</h1>
            <p>Comprehensive overview of customer registration details and activity.</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
            <a href="{{ route('admin.customers.edit', $user->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-user-pen"></i> Edit Customer
            </a>
        </div>
    </div>

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: AVATAR CARD -->
        <div class="card" style="align-self: start;">
            <div class="profile-card-left">
                <div class="profile-large-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="profile-user-name" style="color: var(--color-primary-text-light);">{{ $user->name }}</div>
                <div class="profile-user-role">
                    <span class="status-badge info">Customer</span>
                </div>
            </div>

            <div style="margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
                <div class="info-list">


                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">{{ optional($user->created_at)->format('M d, Y') ?? 'N/A' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Last Updated</span>
                        <span class="info-value">{{ optional($user->updated_at)->format('M d, Y') ?? 'N/A' }}</span>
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

                </div>
            </div>
        </div>
    </div>
@endsection
