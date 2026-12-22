@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Edit CMS Page</h1>
        <p>Update page title and rich content.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.cms-pages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
    </div>
</div>

<form action="{{ route('admin.cms-pages.update', $cmsPage->id) }}" method="POST" class="ajax-form" novalidate>
    @csrf
    @method('PUT')

    <div class="card">
        <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-file-lines"></i> Page Information</h3>

        <div class="form-grid">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label">Title <span style="color: var(--color-error);">*</span></label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $cmsPage->title) }}" required>
                @error('title')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label class="form-label">Content</label>
            <textarea name="content" id="cmsPageContent" rows="12" class="form-input" style="height: auto;">{{ old('content', $cmsPage->content) }}</textarea>
            @error('content')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 30px;">
            <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; color: var(--color-primary-text-light); font-size: 0.9rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $cmsPage->is_active) ? 'checked' : '' }} style="width: 16px; height: 16px;">
                Active
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 15px; border-top: 1px solid var(--color-drawer-divider); padding-top: 25px;">
            <a href="{{ route('admin.cms-pages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-save"></i> Update Page
            </button>
        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let editorInstance = null;

        ClassicEditor.create(document.querySelector('#cmsPageContent'))
            .then(editor => {
                editorInstance = editor;
                
                // Sync data to textarea on change for ajax-form compatibility
                editor.model.document.on('change:data', () => {
                    document.querySelector('#cmsPageContent').value = editor.getData();
                    // Clear error styling on input
                    let textarea = $('#cmsPageContent');
                    textarea.removeClass('is-invalid').css('border-color', '');
                    textarea.siblings('.invalid-feedback').hide();
                });
            })
            .catch(error => console.error(error));
    });
</script>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}?v={{ time() }}"></script>
@endsection
