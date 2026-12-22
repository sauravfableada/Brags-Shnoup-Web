@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Customer Details</h1>
            <p>Modify credentials, role details, or customer configurations.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.customers.update', $user->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-address-card"></i> Account Credentials & Personal Details</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Full Name <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="name" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('name', $user->name) }}" placeholder="John Doe" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Email Address <span style="color: var(--color-error);">*</span></label>
                    <input type="email" name="email" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('email', $user->email) }}" placeholder="john@example.com" required>
                </div>

                <input type="hidden" name="role" value="{{ $user->role }}">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">New Password <span style="font-weight: normal; font-size: 0.8rem; color: var(--color-secondary-text);">(Leave blank to keep current)</span></label>
                    <input type="password" name="password" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Min 8 characters">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Re-enter password">
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-phone"></i> Contact & Location Details</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Phone Number</label>
                    <input type="text" name="phone" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('phone', $user->phone) }}" placeholder="+1 234 567 8900">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Billing Phone</label>
                    <input type="text" name="billing_phone" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('billing_phone', $user->billing_phone) }}" placeholder="+1 234 567 8900">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Country</label>
                    <input type="text" name="country" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('country', $user->country) }}" placeholder="United Kingdom">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Country Code</label>
                    <input type="text" name="country_code" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('country_code', $user->country_code) }}" placeholder="GB">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Update Customer
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
