@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Create New Customer</h1>
            <p>Add a new customer to the platform.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.customers.store') }}" method="POST" novalidate>
        @csrf

        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-address-card"></i> Account Credentials & Personal Details</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Full Name <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="name" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('name') }}" placeholder="John Doe" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Email Address <span style="color: var(--color-error);">*</span></label>
                    <input type="email" name="email" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('email') }}" placeholder="john@example.com" required>
                </div>

                <input type="hidden" name="role" value="customer">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Password <span style="color: var(--color-error);">*</span></label>
                    <input type="password" name="password" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Min 8 characters" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Confirm Password <span style="color: var(--color-error);">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Re-enter password" required>
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-phone"></i> Contact & Location Details</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Phone Number</label>
                    <input type="text" name="phone" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('phone') }}" placeholder="+1 234 567 8900">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Billing Phone</label>
                    <input type="text" name="billing_phone" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('billing_phone') }}" placeholder="+1 234 567 8900">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Country</label>
                    <input type="text" name="country" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('country') }}" placeholder="United Kingdom">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Country Code</label>
                    <input type="text" name="country_code" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('country_code') }}" placeholder="GB">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Save New Customer
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
