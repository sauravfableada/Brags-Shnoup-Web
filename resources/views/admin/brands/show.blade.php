@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Brand Details</h1>
            <p>Comprehensive overview of system brand configuration and metadata.</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.brands.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square"></i> Edit Brand
            </a>
        </div>
    </div>

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: LOGO IMAGE CARD -->
        <div class="card" style="align-self: start; text-align: center;">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px 0;">
                <div style="width: 140px; height: 140px; border-radius: 12px; background: white; border: 1px solid var(--color-drawer-divider); display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    @php
                        $finalImageUrl = $brand->image_url;
                        if ($brand->image_url) {
                            if (filter_var($brand->image_url, FILTER_VALIDATE_URL)) {
                                $finalImageUrl = str_replace('/public/storage/', '/storage/', $brand->image_url);
                                $finalImageUrl = str_replace('/public/uploads/', '/uploads/', $finalImageUrl);
                            } else {
                                $finalImageUrl = public_asset($brand->image_url);
                            }
                        }
                    @endphp
                    @if($finalImageUrl)
                        <img src="{{ $finalImageUrl }}" alt="{{ $brand->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    @else
                        <span style="font-size: 4rem; font-weight: bold; color: var(--color-secondary-text);">{{ substr($brand->name, 0, 1) }}</span>
                    @endif
                </div>
                <h2 style="margin: 0; font-size: 1.4rem; color: var(--color-primary-text-light);">{{ $brand->name }}</h2>
                <p style="margin: 4px 0 16px 0; font-size: 0.9rem; color: var(--color-secondary-text);"><code>{{ $brand->slug }}</code></p>
                
                @if($brand->status === 'publish')
                    <span class="status-badge success">Active / Published</span>
                @elseif($brand->status === 'pending')
                    <span class="status-badge warning" style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">Pending Approval</span>
                @else
                    <span class="status-badge" style="background-color: rgba(226, 232, 240, 0.5); color: var(--color-secondary-text);">{{ ucfirst($brand->status) }}</span>
                @endif
            </div>

            <div style="margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px; text-align: left;">
                <h4 style="margin: 0 0 12px 0; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-secondary-text);">Proposed By</h4>
                @if($brand->seller && $brand->seller->role === 'seller')
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <span style="font-weight: 600; color: var(--color-primary-text-light);">{{ $brand->seller->name }}</span>
                        <span style="font-size: 0.85rem; color: var(--color-secondary-text);">{{ $brand->seller->email }}</span>
                        <a href="{{ route('sellers.show', $brand->seller->id) }}" style="font-size: 0.85rem; color: var(--color-primary-blue); font-weight: 500; margin-top: 4px; display: inline-block;">
                            <i class="fa-solid fa-user"></i> View Seller Profile
                        </a>
                    </div>
                @elseif($brand->seller)
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <span style="font-weight: 600; color: var(--color-primary-text-light);">{{ $brand->seller->name }} (Admin)</span>
                        <span style="font-size: 0.85rem; color: var(--color-secondary-text);">{{ $brand->seller->email }}</span>
                    </div>
                @else
                    <span style="font-weight: 600; color: var(--color-secondary-text);">System / Admin</span>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN: DETAILS -->
        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-circle-info"></i> Brand Specifications</h3>
            
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Brand Name</span>
                    <span class="info-value">{{ $brand->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">URL Slug</span>
                    <span class="info-value"><code>{{ $brand->slug }}</code></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Trademark Number</span>
                    <span class="info-value"><code>{{ $brand->trademark_number ?: 'Not provided' }}</code></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Website Link</span>
                    <span class="info-value">
                        @if($brand->website_link)
                            <a href="{{ $brand->website_link }}" target="_blank" style="color: var(--color-primary-blue); text-decoration: underline;">
                                {{ $brand->website_link }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; margin-left: 2px;"></i>
                            </a>
                        @else
                            Not provided
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Registered On</span>
                    <span class="info-value">{{ $brand->created_at->format('M d, Y (h:i A)') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Updated</span>
                    <span class="info-value">{{ $brand->updated_at->format('M d, Y (h:i A)') }}</span>
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-align-left"></i> Description / About</h3>
            <div style="background-color: var(--color-workspace-bg); border-radius: 12px; border: 1px solid rgba(226, 232, 240, 0.8); padding: 20px; color: var(--color-primary-text-light); line-height: 1.6; font-size: 0.95rem;">
                {!! nl2br(e($brand->description ?: 'No description provided for this brand.')) !!}
            </div>

            @if($brand->status === 'pending' && auth()->check() && auth()->user()->role === 'administrator')
                <div style="margin-top: 30px; display: flex; gap: 15px; border-top: 1px solid var(--color-drawer-divider); padding-top: 24px;">
                    <form action="{{ route('admin.brands.approve', $brand->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="background-color: #10b981;">
                            <i class="fa-solid fa-check"></i> Approve Brand
                        </button>
                    </form>
                    <form action="{{ route('admin.brands.reject', $brand->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" style="background-color: #f59e0b; color: white;">
                            <i class="fa-solid fa-xmark"></i> Reject / Draft
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
