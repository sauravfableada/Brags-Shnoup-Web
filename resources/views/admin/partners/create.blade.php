@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Add New Growth Partner</h1>
        <p>Set up an individual Growth Partner login account, unique referral code, and custom commission percentage.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Partners
        </a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger" style="background: rgba(239,68,68,0.15); border: 1px solid #ef4444; color: #ef4444; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
    <strong>Please fix the following errors:</strong>
    <ul style="margin: 8px 0 0 18px; padding: 0;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card" style="max-width: 900px; margin: 0 auto; padding: 28px;">
    <form class="no-ajax-search ajax-form" action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-user-shield" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Partner Account & Login Details
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Partner Full Name *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="e.g. John Doe / Growth Agency Ltd" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Email Address (Login) *</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="partner@example.com" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Phone Number</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="+44 7123 456789" style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status *</label>
                <select name="status" class="form-select" required style="width: 100%; height: 42px;">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Can earn commissions)</option>
                    <option value="disabled" {{ old('status') === 'disabled' ? 'selected' : '' }}>Disabled (Suspended)</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 24px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Password *</label>
                <input type="password" name="password" class="form-input" placeholder="Min. 8 characters" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Confirm Password *</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat password" required style="width: 100%;">
            </div>
        </div>

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-percent" style="color: #10b981; margin-right: 6px;"></i> Referral Tracking & Commission Rate
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Unique Partner ID / Referral Code *</label>
                <input type="text" name="partner_code" id="partner_code_input" class="form-input" value="{{ old('partner_code') }}" placeholder="e.g. PARTNER1, BRAGS50" required style="width: 100%; font-family: monospace; font-weight: 700; text-transform: uppercase;" onkeyup="this.value = this.value.toUpperCase()">
                <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                    Used in referral links: <code>{{ url('/register?ref=') }}<span id="code_preview">CODE</span></code>
                </small>
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Commission Percentage (%) *</label>
                <input type="number" step="0.01" min="0" max="100" name="commission_percentage" class="form-input" value="{{ old('commission_percentage', $defaultCommission ?? '50.00') }}" required style="width: 100%;">
                <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                    Calculated on qualifying subscription revenue excluding VAT. Default: {{ $defaultCommission ?? '50.00' }}% (can be customized here or updated in Settings &rarr; General).
                </small>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Administrative Notes / Invoicing Terms (Internal Only)</label>
            <textarea name="notes" class="form-input" rows="2" placeholder="Add any private notes, bank details, agreement details, or payment terms..." style="width: 100%;">{{ old('notes') }}</textarea>
        </div>

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-file-signature" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Signed Partner Agreement (Optional)
        </h3>

        <div class="form-group" style="margin-bottom: 26px;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Upload Executed Agreement PDF</label>
            <input type="file" name="agreement_file" accept=".pdf,application/pdf" class="form-input" style="width: 100%; padding: 8px; background: #ffffff;">
            <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                You can upload the signed agreement PDF now, or upload it later from the Partner Profile page. Maximum file size: 25MB.
            </small>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
            <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                <i class="fa-solid fa-check"></i> Create Growth Partner
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script>
    if (document.getElementById('partner_code_input')) {
        document.getElementById('partner_code_input').addEventListener('input', function() {
            var val = this.value.trim().toUpperCase();
            document.getElementById('code_preview').innerText = val ? val : 'CODE';
        });
    }
</script>
@endsection
