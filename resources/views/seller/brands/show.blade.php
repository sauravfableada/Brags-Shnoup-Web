@extends('layouts.app')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .page-title h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 4px 0;
    }
    .page-title p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
    }
    .page-actions {
        display: flex;
        gap: 10px;
    }
    .btn-back {
        background-color: #f1f5f9;
        color: #475569;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary {
        background-color: #3b82f6;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
    }
    
    .profile-meta-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 24px;
    }
    
    .card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    .status-badge.success { background-color: #dcfce7; color: #16a34a; }
    .status-badge.warning { background-color: #fef3c7; color: #d97706; }
    .status-badge.draft { background-color: #f1f5f9; color: #64748b; }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #3b82f6;
        margin: 0 0 16px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .info-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 32px;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        background-color: #f8fafc;
        border-radius: 8px;
        border: 1px solid #f1f5f9;
    }
    
    .info-label {
        width: 200px;
        font-weight: 600;
        color: #94a3b8;
        font-size: 0.9rem;
    }
    
    .info-value {
        flex: 1;
        color: #1e293b;
        font-weight: 600;
        font-size: 0.95rem;
        text-align: right;
    }
    
    code {
        color: #ec4899;
        background-color: #fdf2f8;
        padding: 4px 8px;
        border-radius: 6px;
        font-family: monospace;
    }
</style>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Brand Details</h1>
        <p>Comprehensive overview of system brand configuration and metadata.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('seller.brands.index') }}" class="btn btn-secondary" style="margin-right: 8px;">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
        <a href="{{ route('seller.brands.edit', $brand->id) }}" class="btn btn-primary" style="background-color: var(--color-primary-blue); border-color: var(--color-primary-blue); color: #fff;">
            <i class="fa-solid fa-pen-to-square"></i> Edit Brand
        </a>
    </div>
</div>

<div class="profile-meta-grid">
    <!-- LEFT COLUMN: LOGO IMAGE CARD -->
    <div class="card" style="align-self: start; text-align: center;">
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px 0;">
            <div style="width: 140px; height: 140px; border-radius: 12px; background: white; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                @php
                    $finalImageUrl = $brand->image_url;
                    if ($brand->image_url) {
                        if (filter_var($brand->image_url, FILTER_VALIDATE_URL)) {
                            $finalImageUrl = str_replace('/public/storage/', '/storage/', $brand->image_url);
                            // Handle cases where it was saved with public/uploads/ as well
                            $finalImageUrl = str_replace('/public/uploads/', '/uploads/', $finalImageUrl);
                        } else {
                            $finalImageUrl = public_asset($brand->image_url);
                        }
                    }
                @endphp
                @if($finalImageUrl)
                    <img src="{{ $finalImageUrl }}" alt="{{ $brand->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                @else
                    <span style="font-size: 4rem; font-weight: bold; color: #94a3b8;">{{ substr($brand->name, 0, 1) }}</span>
                @endif
            </div>
            <h2 style="margin: 0; font-size: 1.4rem; color: #1e293b;">{{ $brand->name }}</h2>
            <p style="margin: 4px 0 16px 0; font-size: 0.9rem; color: #64748b;"><code>{{ $brand->slug }}</code></p>
            
            @if($brand->status === 'publish')
                <span class="status-badge success">Active / Published</span>
            @elseif($brand->status === 'pending')
                <span class="status-badge warning">Pending Approval</span>
            @else
                <span class="status-badge draft">{{ ucfirst($brand->status) }}</span>
            @endif
        </div>
    </div>

    <!-- RIGHT COLUMN: DETAILS -->
    <div class="card">
        <h3 class="section-title"><i class="fa-solid fa-circle-info"></i> Brand Specifications</h3>
        
        <div class="info-list">
            <div class="info-item">
                <span class="info-label">Brand Name</span>
                <span class="info-value">{{ $brand->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Trademark Number</span>
                <span class="info-value"><code style="color: #ef4444; background: transparent; padding: 0;">{{ $brand->trademark_number ?: 'Not provided' }}</code></span>
            </div>
            <div class="info-item">
                <span class="info-label">Website Link</span>
                <span class="info-value">
                    @if($brand->website_link)
                        <a href="{{ $brand->website_link }}" target="_blank" style="color: #3b82f6; text-decoration: underline;">
                            {{ $brand->website_link }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; margin-left: 2px;"></i>
                        </a>
                    @else
                        Not provided
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Registered On</span>
                <span class="info-value">{{ $brand->created_at ? $brand->created_at->format('M d, Y (H:i)') : 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Last Updated</span>
                <span class="info-value">{{ $brand->updated_at ? $brand->updated_at->format('M d, Y (H:i)') : 'N/A' }}</span>
            </div>
        </div>

        <h3 class="section-title"><i class="fa-solid fa-align-left"></i> Description / About</h3>
        <div style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; color: #1e293b; line-height: 1.6; font-size: 0.95rem;">
            {!! nl2br(e($brand->description ?: 'No description provided for this brand.')) !!}
        </div>
    </div>
</div>
@endsection
