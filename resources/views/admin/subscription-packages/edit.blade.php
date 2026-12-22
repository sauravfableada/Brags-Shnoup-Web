@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Subscription Package</h1>
            <p>Modify the details of: {{ $subscriptionPackage->name }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.subscription-packages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.subscription-packages.update', $subscriptionPackage->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="card" style="padding: 24px;">
            <div class="form-grid" style="grid-template-columns: repeat(3, 1fr);">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Package Name <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="name" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('name', $subscriptionPackage->name) }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Short Description</label>
                    <input type="text" name="short_description" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('short_description', $subscriptionPackage->short_description) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Description</label>
                    <textarea name="description" class="form-input" rows="3" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); resize: vertical;">{{ old('description', $subscriptionPackage->description) }}</textarea>
                </div>
            </div>

            <h4 style="margin-top: 24px; margin-bottom: 16px; font-weight: 600; font-size: 1.1rem; color: var(--color-primary-text-light);">Pricing & Billing</h4>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Price <span style="color: var(--color-error);">*</span></label>
                    <input type="number" step="0.01" name="price" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('price', $subscriptionPackage->price) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Currency <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="currency" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('currency', $subscriptionPackage->currency) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Price Incl. Tax</label>
                    <input type="number" step="0.01" name="price_incl_tax" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('price_incl_tax', $subscriptionPackage->price_incl_tax) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Price Excl. Tax</label>
                    <input type="number" step="0.01" name="price_excl_tax" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('price_excl_tax', $subscriptionPackage->price_excl_tax) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Tax Amount</label>
                    <input type="number" step="0.01" name="tax_amount" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('tax_amount', $subscriptionPackage->tax_amount) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Period <span style="color: var(--color-error);">*</span></label>
                    <input type="number" name="period" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('period', $subscriptionPackage->period) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Period Type <span style="color: var(--color-error);">*</span></label>
                    <select name="period_type" class="form-select" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" required>
                        <option value="day" {{ old('period_type', $subscriptionPackage->period_type) == 'day' ? 'selected' : '' }}>Day</option>
                        <option value="week" {{ old('period_type', $subscriptionPackage->period_type) == 'week' ? 'selected' : '' }}>Week</option>
                        <option value="month" {{ old('period_type', $subscriptionPackage->period_type) == 'month' ? 'selected' : '' }}>Month</option>
                        <option value="year" {{ old('period_type', $subscriptionPackage->period_type) == 'year' ? 'selected' : '' }}>Year</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Duration Label</label>
                    <input type="text" name="duration_label" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('duration_label', $subscriptionPackage->duration_label) }}" placeholder="e.g. 1 Month">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Status</label>
                    <select name="status" class="form-select" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">
                        <option value="1" {{ old('status', $subscriptionPackage->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $subscriptionPackage->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <a href="{{ route('admin.subscription-packages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Update Package
                </button>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
