@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Edit Growth Partner</h1>
        <p>Update account details, change commission percentage, or update partner status.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.partners.show', $partner->id) }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Partner Overview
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
    <form class="no-ajax-search ajax-form" action="{{ route('admin.partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-user-shield" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Partner Account Details
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Partner Full Name *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $partner->user ? $partner->user->name : '') }}" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Email Address (Login) *</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $partner->user ? $partner->user->email : '') }}" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Phone Number</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $partner->user ? $partner->user->phone : '') }}" style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status *</label>
                <select name="status" class="form-select" required style="width: 100%; height: 42px;">
                    <option value="active" {{ old('status', $partner->status) === 'active' ? 'selected' : '' }}>Active (Can earn commissions)</option>
                    <option value="disabled" {{ old('status', $partner->status) === 'disabled' ? 'selected' : '' }}>Disabled (Suspended)</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 24px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">New Password (Optional)</label>
                <input type="password" name="password" class="form-input" placeholder="Leave blank to keep unchanged" style="width: 100%;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat new password" style="width: 100%;">
            </div>
        </div>

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-percent" style="color: #10b981; margin-right: 6px;"></i> Referral Tracking & Commission Rate
        </h3>

        <div class="alert alert-info" style="background: rgba(43, 158, 245, 0.1); border: 1px solid rgba(43, 158, 245, 0.3); color: var(--color-primary-blue, #2B9EF5); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.88rem;">
            <i class="fa-solid fa-info-circle"></i> <strong>Historical Integrity:</strong> Changing this percentage will only apply to future subscription transactions. Past commissions previously earned at other rates will <strong>NOT</strong> be changed or recalculated.
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Partner Referral Code *</label>
                <input type="text" name="partner_code" class="form-input" value="{{ old('partner_code', $partner->partner_code) }}" required style="width: 100%; font-family: monospace; font-weight: 700; text-transform: uppercase;" onkeyup="this.value = this.value.toUpperCase()">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Commission Percentage (%) *</label>
                <input type="number" step="0.01" min="0" max="100" name="commission_percentage" class="form-input" value="{{ old('commission_percentage', $partner->commission_percentage) }}" required style="width: 100%;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Administrative Notes / Invoicing Terms (Internal Only)</label>
            <textarea name="notes" class="form-input" rows="2" style="width: 100%;">{{ old('notes', $partner->notes) }}</textarea>
        </div>

        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px; color: var(--color-primary-text-light); border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 8px;">
            <i class="fa-solid fa-file-signature" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Signed Partner Agreement
        </h3>

        @if($partner->hasAgreement())
        <div style="background: #F8FAFC; border: 1px solid var(--color-drawer-divider); border-radius: 8px; padding: 14px 18px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fa-solid fa-file-pdf" style="font-size: 1.6rem; color: #EF4444;"></i>
                <div>
                    <div style="font-weight: 600; font-size: 0.9rem;">{{ $partner->agreement_original_name }}</div>
                    <div style="font-size: 0.8rem; color: var(--color-secondary-text);">{{ $partner->formatted_agreement_size }} &bull; Uploaded {{ $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('M d, Y') : '-' }}</div>
                </div>
            </div>
            <a href="{{ route('admin.partners.agreement.view', $partner->id) }}" target="_blank" class="btn btn-sm" style="background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); border: 1px solid rgba(43, 158, 245, 0.3); padding: 6px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View PDF
            </a>
        </div>
        @endif

        <div class="form-group" style="margin-bottom: 26px;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">{{ $partner->hasAgreement() ? 'Replace Agreement PDF (Optional)' : 'Upload Executed Agreement PDF (Optional)' }}</label>
            <input type="file" name="agreement_file" accept=".pdf,application/pdf" class="form-input" style="width: 100%; padding: 8px; background: #ffffff;">
            <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                {{ $partner->hasAgreement() ? 'Selecting a new file will overwrite the existing agreement.' : 'Upload the executed agreement PDF. Maximum size: 25MB.' }}
            </small>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
            <a href="{{ route('admin.partners.show', $partner->id) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                <i class="fa-solid fa-check"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
