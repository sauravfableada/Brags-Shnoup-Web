@extends('layouts.app')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('admin.support.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        <div class="page-title">
            <h1 style="margin: 0;">Open New Support Ticket</h1>
            <p style="margin: 5px 0 0 0;">Submit a support request to the platform administrators.</p>
        </div>
    </div>
</div>

<form action="{{ route('admin.support.store') }}" method="POST" novalidate>
    @csrf

    <div class="card" style="padding: 30px; border-radius: var(--border-radius); max-width: 800px; margin: 0 auto;">
        <h3 class="section-title" style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-question" style="color: var(--color-primary-blue);"></i> Ticket Details
        </h3>

        <div style="margin-bottom: 20px;">
            <label class="form-label" style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Subject <span style="color: var(--color-error);">*</span></label>
            <input type="text" name="subject" class="form-control" placeholder="e.g. Issue with Video Uploads" required style="width: 100%; height: 44px; border-radius: 8px; border: 1px solid @error('subject') var(--color-error) @else #e2e8f0 @enderror; padding: 0 12px; background: #fff;">
            @error('subject')
                <span style="display: block; margin-top: 6px; color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 25px;">
            <label class="form-label" style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Message Description <span style="color: var(--color-error);">*</span></label>
            <textarea name="message" class="form-control" rows="8" placeholder="Please describe your issue in detail here..." required style="width: 100%; border-radius: 8px; border: 1px solid @error('message') var(--color-error) @else #e2e8f0 @enderror; padding: 12px; background: #fff; line-height: 1.5;"></textarea>
            @error('message')
                <span style="display: block; margin-top: 6px; color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 15px; border-top: 1px solid var(--color-drawer-divider); padding-top: 25px;">
            <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-paper-plane"></i> Submit Ticket
            </button>
            <a href="{{ route('admin.support.index') }}" class="btn btn-secondary" style="text-decoration: none;">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection
