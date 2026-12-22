@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Category Details</h1>
            <p>Detailed view of system category parameters and hierarchy.</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.categories.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square"></i> Edit Category
            </a>
        </div>
    </div>

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: IMAGE & ICON CARD -->
        <div class="card" style="align-self: start; text-align: center;">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px 0;">
                <div style="width: 140px; height: 140px; border-radius: 12px; background: white; border: 1px solid var(--color-drawer-divider); display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    @if($category->image)
                        <img src="{{ $category->image }}" alt="{{ $category->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    @else
                        <span style="font-size: 4rem; font-weight: bold; color: var(--color-secondary-text);">{{ substr($category->name, 0, 1) }}</span>
                    @endif
                </div>
                <h2 style="margin: 0; font-size: 1.4rem; color: var(--color-primary-text-light);">{{ $category->name }}</h2>
                <p style="margin: 4px 0 16px 0; font-size: 0.9rem; color: var(--color-secondary-text);"><code>{{ $category->slug }}</code></p>
                
                @if($category->parentCategory)
                    <span class="status-badge" style="background-color: rgba(96, 165, 250, 0.1); color: #60a5fa;">Child Category</span>
                @else
                    <span class="status-badge success">Parent Category</span>
                @endif
            </div>

            @if($category->icon)
                <div style="margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px; display: flex; flex-direction: column; align-items: center;">
                    <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Category Icon</span>
                    <div style="width: 50px; height: 50px; border-radius: 8px; background: white; border: 1px solid var(--color-drawer-divider); display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 4px;">
                        <img src="{{ $category->icon }}" alt="Icon" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                </div>
            @endif
        </div>

        <!-- RIGHT COLUMN: DETAILS -->
        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-circle-info"></i> Category Specifications</h3>
            
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Category Name</span>
                    <span class="info-value">{{ $category->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">URL Slug</span>
                    <span class="info-value"><code>{{ $category->slug }}</code></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Hierarchy Level</span>
                    <span class="info-value">
                        @if($category->parentCategory)
                            Sub-category under <span style="font-weight: bold; color: var(--color-primary-blue);">{{ $category->parentCategory->name }}</span>
                        @else
                            Top-level Parent Category
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Associated Videos Count</span>
                    <span class="info-value">{{ $category->total_videos }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Created At</span>
                    <span class="info-value">{{ $category->created_at->format('M d, Y (h:i A)') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Updated</span>
                    <span class="info-value">{{ $category->updated_at->format('M d, Y (h:i A)') }}</span>
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-align-left"></i> Description</h3>
            <div style="background-color: var(--color-workspace-bg); border-radius: 12px; border: 1px solid rgba(226, 232, 240, 0.8); padding: 20px; color: var(--color-primary-text-light); line-height: 1.6; font-size: 0.95rem;">
                {!! nl2br(e($category->description ?: 'No description provided for this category.')) !!}
            </div>
        </div>
    </div>
@endsection
