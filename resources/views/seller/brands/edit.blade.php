@extends('layouts.app')

@section('content')
<style>
    .brand-form-container {
        font-family: 'Inter', 'Poppins', sans-serif;
    }
    
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .form-header-left h1 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a2035;
        margin: 0 0 4px 0;
    }

    .form-header-left p {
        font-size: 0.95rem;
        color: #8fa0b5;
        margin: 0;
    }

    .btn-back {
        background-color: #eef2f7;
        color: #334155;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-back:hover {
        background-color: #e2e8f0;
        color: #334155;
    }

    .card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef2f7;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #3b82f6;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid #eef2f7;
        margin-top: 24px;
    }

    .section-title:first-child {
        margin-top: 0;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-label span {
        color: #ef4444;
    }

    .form-input {
        width: 100%;
        padding: 10px 14px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.95rem;
        color: #334155;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-input:focus {
        border-color: #3b82f6;
        background-color: #ffffff;
    }

    .info-list {
        margin: 0 0 16px 0;
        padding-left: 20px;
        color: #334155;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .services-hint {
        font-size: 0.9rem;
        color: #334155;
        margin-bottom: 8px;
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-cancel {
        background-color: #eef2f7;
        color: #334155;
        padding: 10px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
    }

    .btn-save {
        background-color: #2563eb;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-save:hover {
        background-color: #1d4ed8;
    }

    .error-msg {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 6px;
    }

    .file-input-wrapper {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 8px;
    }
    
    .current-image {
        margin-top: 10px;
        display: inline-block;
        border: 1px solid #e2e8f0;
        padding: 4px;
        border-radius: 6px;
        background: #fff;
    }

    input.is-invalid, select.is-invalid, .form-input.is-invalid, .file-input-wrapper.is-invalid {
        border-color: #ef4444 !important;
    }
</style>

<div class="brand-form-container">
    @if(session('success'))
        <div style="background-color: #dcfce7; color: #16a34a; padding: 16px; border-radius: 8px; margin-bottom: 24px; border: 1px solid #bbf7d0;">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> {{ session('success') }}
        </div>
    @endif

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Edit Brand</h1>
            <p>Update system brand for products and videos.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('seller.brands.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('seller.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        <div class="card">
            
            <div class="section-title">
                <i class="fa-solid fa-tag"></i> Brand Details
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">UK Trademark Name <span>*</span></label>
                    <input type="text" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $brand->name) }}">
                    @error('name')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">UK Trademark Number</label>
                    <input type="text" name="trademark_number" class="form-input @error('trademark_number') is-invalid @enderror" value="{{ old('trademark_number', $brand->trademark_number) }}">
                    @error('trademark_number')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-input @error('description') is-invalid @enderror" rows="4">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="section-title">
                <i class="fa-solid fa-box-open"></i> Physical products
            </div>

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
            
            
            <ul class="info-list">
                <li>Upload real, unedited photographs.</li>
                <li>Ensure brand name (matching Trademark Name exactly) is clearly visible.</li>
                <li>Minimum of 4 Photos - displaying all sides of product & packaging.</li>
            </ul>

            <div class="form-group">
                <div class="file-input-wrapper @error('image_file') is-invalid @enderror">
                    <input type="file" name="image_file[]" multiple accept="image/*" style="font-size: 0.9rem;" id="brand-image-upload">
                </div>
                <div id="image-preview-container" style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
                    @if($finalImageUrl)
                        <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px; background: #fff;">
                            <img src="{{ $finalImageUrl }}" alt="{{ $brand->name }}" style="height: 120px; object-fit: contain;">
                        </div>
                    @endif
                </div>
                @error('image_file')
                    <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="section-title">
                <i class="fa-solid fa-globe"></i> Services
            </div>
            
            <div class="form-group">
                <div class="services-hint">
                    Provide a link to your website (brand name should match Registered Trademark name exactly)
                </div>
                <input type="url" name="website_link" class="form-input @error('website_link') is-invalid @enderror" value="{{ old('website_link', $brand->website_link) }}">
                @error('website_link')
                    <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('seller.brands.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-save">
                <i class="fa-solid fa-save"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('brand-image-upload').addEventListener('change', function(e) {
                const container = document.getElementById('image-preview-container');
                container.innerHTML = '';
                const files = e.target.files;
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (!file.type.startsWith('image/')) continue;
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imgDiv = document.createElement('div');
                        imgDiv.style.border = '1px solid #e2e8f0';
                        imgDiv.style.borderRadius = '6px';
                        imgDiv.style.padding = '4px';
                        imgDiv.style.background = '#fff';
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.height = '120px';
                        img.style.objectFit = 'contain';
                        
                        imgDiv.appendChild(img);
                        container.appendChild(imgDiv);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endsection
