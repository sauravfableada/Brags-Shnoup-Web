@extends('layouts.admin')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1 class="mb-1">CMS Page Details</h1>
        <p class="mb-0">Comprehensive overview of CMS page content and configuration.</p>
    </div>
    <div class="page-actions d-flex align-items-center" style="gap: 10px;">
        <a href="{{ route('admin.cms-pages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
        <a href="{{ route('admin.cms-pages.edit', $page->id) }}" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i> Edit Page
        </a>
    </div>
</div>

<div class="card mb-4" style="padding: 0; overflow: hidden;">
    <!-- Meta Strip -->
    <div style="background-color: #f8fafc; border-bottom: 1px solid var(--color-drawer-divider); padding: 16px 25px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.95rem;">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <span style="font-size: 1.1rem; font-weight: 700; color: var(--color-primary-text-light); letter-spacing: 0.3px;">{{ $page->title }}</span>
            </div>
            <span style="color: #e2e8f0; font-size: 1.2rem;">|</span>
            <div style="font-size: 0.85rem; color: var(--color-secondary-text); display: flex; align-items: center; gap: 6px;">
                <span style="text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; font-size: 0.75rem;">Slug</span>
                <code style="font-size: 0.85rem; background: rgba(100, 116, 139, 0.05); padding: 3px 8px; border-radius: 6px; border: 1px solid #e2e8f0; color: #475569;">{{ $page->slug }}</code>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            @if($page->is_active)
                <span class="status-badge success" style="margin: 0; padding: 4px 10px;">Active</span>
            @else
                <span class="status-badge" style="background-color: rgba(226, 232, 240, 0.5); color: var(--color-secondary-text); margin: 0; padding: 4px 10px;">Inactive</span>
            @endif
            <span style="color: #cbd5e1;">|</span>
            <div style="font-size: 0.85rem; color: var(--color-secondary-text);">
                <i class="fa-regular fa-clock" style="margin-right: 4px;"></i> Updated: {{ $page->updated_at ? $page->updated_at->format('d M Y, h:i A') : 'N/A' }}
            </div>
        </div>
    </div>

    <!-- Content Area -->
    <div class="cms-page-content" style="padding: 35px 30px; line-height: 1.8; color: var(--color-primary-text-light); font-size: 1rem;">
        {!! $page->content !!}
    </div>
</div>
@endsection
