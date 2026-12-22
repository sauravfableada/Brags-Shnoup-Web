@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Boost Plan</h1>
            <p>Modify details of the dynamic video promotion plan.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.boost-plans.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card">
        <form class="ajax-form" action="{{ route('admin.boost-plans.update', $plan->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label">Plan Name <span style="color: var(--color-error);">*</span></label>
                <input type="text" name="name" class="form-input" value="{{ $plan->name }}" required>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Price (£) <span style="color: var(--color-error);">*</span></label>
                    <input type="number" name="price" step="0.01" min="0" class="form-input" value="{{ $plan->price }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Duration (Days) <span style="color: var(--color-error);">*</span></label>
                    <input type="number" name="duration_days" min="1" class="form-input" value="{{ $plan->duration_days }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Allowed Categories <span style="color: var(--color-error);">*</span></label>
                    <input type="number" name="allowed_categories" min="0" class="form-input" value="{{ $plan->allowed_categories }}" required>
                    <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">Maximum categories allowed. Enter 0 for all categories.</small>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-input" style="height: auto;">{{ $plan->description }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label class="checkbox-label" style="display: inline-flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="status" value="1" {{ $plan->status ? 'checked' : '' }}>
                    <span>Active (Visible to Sellers)</span>
                </label>
            </div>

            <div class="form-actions" style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
                <a href="{{ route('admin.boost-plans.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">Update Plan</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/admin-ajax-form.js') }}"></script>
@endsection
