@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Publish Video</h1>
            <p>Publish a new short-form shoppable video for a brand or seller.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.videos.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card" style="max-width: 900px; margin: 0 auto;">
        <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Associated Seller *</label>
                    <select name="seller_id" class="form-select" required>
                        <option value="">Select a Seller</option>
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" {{ old('seller_id') == $seller->id ? 'selected' : '' }}>
                                {{ $seller->name }} ({{ $seller->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('seller_id')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                        <span>Associated Brand (Optional)</span>
                        <a href="{{ route('admin.brands.create') }}" target="_blank" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: var(--color-primary-blue, #0d6efd); color: #fff; border: none; font-size: 0.75rem; text-decoration: none;" title="Add New Brand">
                            <i class="fa-solid fa-plus"></i>
                        </a>
                    </label>
                    <select name="brand_id" class="form-select">
                        <option value="">None / Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Parent Category *</label>
                    <select name="category_id" id="category_id" class="form-select" required onchange="filterChildCategories()">
                        <option value="">Select Category</option>
                        @foreach($parentCategories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Child Category (Optional)</label>
                    <select name="child_category_id" id="child_category_id" class="form-select">
                        <option value="">None / Select Child Category</option>
                        @foreach($childCategories as $cat)
                            <option value="{{ $cat->id }}" data-parent="{{ $cat->parent }}" {{ old('child_category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('child_category_id')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Caption / Description *</label>
                    <input type="text" name="caption" class="form-input" required placeholder="e.g. Check out this new look!" value="{{ old('caption') }}">
                    @error('caption')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="display: none;">
                    <label class="form-label">Currency</label>
                    <input type="hidden" name="currency" value="GBP">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Price (£)</label>
                    <input type="number" step="0.01" name="price" class="form-input" placeholder="19.99" value="{{ old('price') }}">
                    @error('price')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Location (Optional)</label>
                    <input type="text" name="location" class="form-input" placeholder="e.g. London, UK" value="{{ old('location') }}">
                    @error('location')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Age Restriction *</label>
                    <select name="age_restriction" class="form-select" required>
                        <option value="no" {{ old('age_restriction') == 'no' ? 'selected' : '' }}>No (All Ages)</option>
                        <option value="yes" {{ old('age_restriction') == 'yes' ? 'selected' : '' }}>Yes (18+ Restricted)</option>
                    </select>
                    @error('age_restriction')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Allow Comments *</label>
                    <select name="comments_enabled" class="form-select" required>
                        <option value="1" {{ old('comments_enabled', 1) == 1 ? 'selected' : '' }}>Enabled (Allow Viewers to Comment)</option>
                        <option value="0" {{ old('comments_enabled') === '0' ? 'selected' : '' }}>Disabled (Disable Comments)</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Destination Link / Buy URL (Optional)</label>
                    <input type="url" name="destination_link" class="form-input" placeholder="https://example.com/product" value="{{ old('destination_link') }}">
                    @error('destination_link')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">WhatsApp Number (Optional)</label>
                    <div style="display: flex; gap: 8px; align-items: stretch;">
                        <div style="width: 145px; min-width: 120px; flex-shrink: 0;">
                            <select name="whatsapp_country_code" id="admin_create_whatsapp_country_code" class="form-input"
                                style="height: 100%; font-weight: 500; cursor: pointer; padding-left: 10px; padding-right: 10px;">
                                @include('partials.country-phone-options', ['selected' => old('whatsapp_country_code', '+44')])
                            </select>
                        </div>
                        <div style="flex: 1; position: relative; min-width: 0;">
                            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #25D366; font-size: 1.1rem; pointer-events: none;">
                                <i class="fa-brands fa-whatsapp"></i>
                            </span>
                            <input type="tel" name="whatsapp_local_number" id="admin_create_whatsapp_local_number" class="form-input"
                                placeholder="7123 456789" style="padding-left: 42px; width: 100%;"
                                value="{{ old('whatsapp_local_number') }}">
                        </div>
                    </div>
                    <input type="hidden" name="whatsapp_number" id="admin_create_whatsapp_number" value="{{ old('whatsapp_number') }}">
                    <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                        <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> Select country code (e.g. UK +44) and enter number.
                    </small>
                    @error('whatsapp_number')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Product Reviews Link (Optional)</label>
                    <input type="url" name="product_reviews_link" class="form-input" placeholder="https://example.com/reviews" value="{{ old('product_reviews_link') }}">
                    @error('product_reviews_link')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Search Keywords (Optional)</label>
                    <input type="text" name="keywords" class="form-input" placeholder="e.g. summer, dress, style" value="{{ old('keywords') }}">
                    @error('keywords')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">SHNOUP Tag / Tagline (Optional)</label>
                    <input type="text" name="brags_tag" class="form-input" placeholder="e.g. SummerBrag" value="{{ old('brags_tag') }}">
                    @error('brags_tag')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Amazon ASIN (Optional)</label>
                    <input type="text" name="amazon_asin" class="form-input" placeholder="e.g. B0H4RXG13H" value="{{ old('amazon_asin') }}">
                    <span style="color: #666; font-size: 0.8rem; display: block; margin-top: 4px;">If this product is available on Amazon UK, enter the Amazon ASIN.</span>
                    @error('amazon_asin')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                        <span>Shnoupon Code (Discount Code)</span>
                        <a href="{{ route('admin.coupons.create') }}" target="_blank" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: var(--color-primary-blue, #0d6efd); color: #fff; border: none; font-size: 0.75rem; text-decoration: none;" title="Add New Coupon">
                            <i class="fa-solid fa-plus"></i>
                        </a>
                    </label>
                    <input type="text" name="shnoupon_code" class="form-input" placeholder="e.g. SAVE20" value="{{ old('shnoupon_code') }}">
                    @error('shnoupon_code')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- <div class="form-group">
                    <label class="form-label">Text Overlay Caption</label>
                    <input type="text" name="text_overlay" class="form-input" placeholder="e.g. 20% OFF TODAY!" value="{{ old('text_overlay') }}">
                    @error('text_overlay')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div> --}}
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Upload Video File * (Max 20MB)</label>
                    <input type="file" name="video_file" class="form-input" accept="video/*" required style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);">
                    @error('video_file')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Video Thumbnail (Optional)</label>
                    <input type="file" name="thumbnail_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);">
                    @error('thumbnail_file')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                        <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Published / Active</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                    @error('status')
                        <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                </div>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="width: 100%; height: 48px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Video
                </button>
            </div>
        </form>
    </div>
    <script>
        function filterChildCategories() {
            var parentId = document.getElementById('category_id').value;
            var childSelect = document.getElementById('child_category_id');
            var options = childSelect.options;
            
            var firstValid = null;

            for (var i = 0; i < options.length; i++) {
                if (options[i].value === "") continue; // skip the 'None' option
                
                var optionParentId = options[i].getAttribute('data-parent');
                if (!parentId || optionParentId == parentId) {
                    options[i].style.display = 'block';
                    if (!firstValid) firstValid = options[i].value;
                } else {
                    options[i].style.display = 'none';
                    if (childSelect.value == options[i].value) {
                        childSelect.value = "";
                    }
                }
            }
        }
        
        function syncAdminCreateWhatsApp() {
            var local = document.getElementById('admin_create_whatsapp_local_number');
            var country = document.getElementById('admin_create_whatsapp_country_code');
            var hidden = document.getElementById('admin_create_whatsapp_number');
            if (!local || !country || !hidden) return;
            var localVal = local.value.trim();
            if (!localVal) {
                hidden.value = '';
                return;
            }
            var code = country.value.trim() || '+44';
            var codeDigits = code.replace(/[^0-9]/g, '');
            var numDigits = localVal.replace(/[^0-9]/g, '');
            if (codeDigits && numDigits.startsWith(codeDigits)) {
                numDigits = numDigits.substring(codeDigits.length);
            }
            if (numDigits.startsWith('0')) {
                numDigits = numDigits.replace(/^0+/, '');
            }
            hidden.value = numDigits ? (code + ' ' + numDigits) : '';
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            filterChildCategories();
            var waLocalEl = document.getElementById('admin_create_whatsapp_local_number');
            var waCountryEl = document.getElementById('admin_create_whatsapp_country_code');
            if (waLocalEl) waLocalEl.addEventListener('input', syncAdminCreateWhatsApp);
            if (waCountryEl) waCountryEl.addEventListener('change', syncAdminCreateWhatsApp);
            var form = document.querySelector('form');
            if (form) form.addEventListener('submit', syncAdminCreateWhatsApp);
        });
    </script>
@endsection
