@extends('layouts.admin')
<style>
    .section-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 1px 0 16px 0 !important;
    /* padding-bottom: 8px; */
    border-bottom: 2px solid var(--color-drawer-divider);
    color: var(--color-primary-blue);
    display: flex;
    align-items: center;
    gap: 8px;
}
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 1px !important;
}
</style>
@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Coupon: {{ $coupon->code }}</h1>
            <p>Update discount coupon details and settings.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.coupons.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-ticket"></i> Coupon Information</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Coupon Code <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="code" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); font-family: monospace; letter-spacing: 1px; text-transform: uppercase;" placeholder="e.g. SUMMER2024" value="{{ old('code', $coupon->code) }}" maxlength="50" required>
                    <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">Unique identifier for this coupon</small>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Applicable To <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="applicable_to" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="e.g. All Products, Specific Category" value="{{ old('applicable_to', $coupon->applicable_to) }}" maxlength="100" required>
                    <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">What products/categories this coupon applies to</small>
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-percent"></i> Discount Settings</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Discount Type <span style="color: var(--color-error);">*</span></label>
                    <select name="discount_type" class="form-select" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" required>
                        <option value="percentage" {{ old('discount_type', $coupon->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ old('discount_type', $coupon->discount_type) === 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Discount Value <span style="color: var(--color-error);">*</span></label>
                    <input type="number" name="discount_value" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="e.g. 15" step="0.01" min="0.01" value="{{ old('discount_value', $coupon->discount_value) }}" required>
                    <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">Enter percentage (0-100) or fixed amount</small>
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-calendar"></i> Validity & Limits</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Start Date & Time <span style="color: var(--color-error);">*</span></label>
                    <input type="datetime-local" name="start_date" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('start_date', $coupon->start_date->format('Y-m-d\TH:i')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">End Date & Time <span style="color: var(--color-error);">*</span></label>
                    <input type="datetime-local" name="end_date" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('end_date', $coupon->end_date->format('Y-m-d\TH:i')) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Status <span style="color: var(--color-error);">*</span></label>
                    <select name="status" class="form-select" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" required>
                        <option value="active" {{ old('status', $coupon->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $coupon->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="expired" {{ old('status', $coupon->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
            </div>



            <div class="form-group" style="margin-top: 15px;">
                <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span>Description (Optional)</span>
                </label>
                <textarea name="description" class="form-input" rows="3" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Brief description of this coupon...">{{ old('description', $coupon->description) }}</textarea>
            </div>
            
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 24px;">
                <a href="{{ route('admin.coupons.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Update Coupon
                </button>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            const endDateInput = document.querySelector('input[name="end_date"]');
            
            if (startDateInput && endDateInput) {
                startDateInput.addEventListener('change', function() {
                    endDateInput.min = this.value;
                });
                
                if (startDateInput.value) {
                    endDateInput.min = startDateInput.value;
                }
            }
        });
    </script>
@endsection
