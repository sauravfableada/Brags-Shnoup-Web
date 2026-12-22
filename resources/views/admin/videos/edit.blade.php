@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Edit {{ $video->isImageCard() ? 'Image Card' : 'Video' }} (Brag) #{{ $video->id }}</h1>
            <p>Update {{ $video->isImageCard() ? 'image card' : 'video' }} parameters, association links, or media files.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.videos.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <div class="glass-card publish-wizard" x-data="{ step: 1, mainCategory: '{{ old('category_id', $video->category_id) }}' }" style="max-width: 900px; margin: 0 auto;">
        
        <!-- Progress Indicator -->
        <div class="wizard-progress">
            <div class="progress-step" :class="{ 'active': step === 1, 'completed': step > 1 }">
                <div class="step-circle">1</div>
                <span>Media</span>
            </div>
            <div class="progress-step" :class="{ 'active': step === 2, 'completed': step > 2 }">
                <div class="step-circle">2</div>
                <span>Details</span>
            </div>
            <div class="progress-step" :class="{ 'active': step === 3, 'completed': step > 3 }">
                <div class="step-circle">3</div>
                <span>Publish</span>
            </div>
        </div>

        <form id="edit-video-form" action="{{ route('admin.videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Step 1: Video Media -->
            <div x-show="step === 1" class="wizard-step" x-transition>
                <h3 style="margin-bottom: 20px;">Current Media</h3>
                
                <div style="margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 20px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 24px;">
                    @if($video->isImageCard())
                        <div style="flex: 1; min-width: 250px;">
                            <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Current Card Images ({{ count($video->getImageUrls()) }})</span>
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                @forelse($video->getImageUrls() as $i => $img)
                                    <div style="width: 80px; height: 120px; border-radius: 8px; overflow: hidden; border: 1px solid var(--color-drawer-divider); background: #000; position: relative;">
                                        <img src="{{ $img }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        <span style="position: absolute; bottom: 4px; right: 4px; background: rgba(0,0,0,0.7); color: #fff; font-size: 0.7rem; padding: 1px 5px; border-radius: 4px;">#{{ $i + 1 }}</span>
                                    </div>
                                @empty
                                    <span style="color: var(--color-secondary-text);">No images attached</span>
                                @endforelse
                            </div>
                        </div>
                    @else
                        <div style="flex: 1; min-width: 250px;">
                            <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Current Video</span>
                            <video src="{{ $video->video_url }}" controls style="max-width: 100%; max-height: 180px; border-radius: 8px; background: #000;"></video>
                        </div>
                    @endif
                    
                    <div id="thumbnail-preview-container" style="flex: 1; min-width: 200px; display: {{ $video->thumbnail_url ? 'block' : 'none' }};">
                        <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Current Thumbnail</span>
                        <div style="width: 200px; height: 120px; border-radius: 8px; overflow: hidden; border: 1px solid var(--color-drawer-divider); background: #f8fafc; display: flex; align-items: center; justify-content: center;">
                            <img id="thumbnail-preview-img" src="{{ $video->thumbnail_url ?? '' }}" alt="Thumbnail" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    </div>
                </div>

                <h3 style="margin-bottom: 20px;">Replace Media</h3>
                @if($video->isImageCard())
                    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Replace Card Images (Upload 1 to 5 images, Max 5MB each)</label>
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="form-input" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);">
                            <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">Leave empty to keep current images. The first image will be used as the thumbnail.</small>
                            @error('images')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Replace Card Thumbnail (Optional)</label>
                            <input type="file" name="thumbnail_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);" onchange="previewThumbnail(event)">
                            @error('thumbnail_file')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                @else
                    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Replace Video File (Optional, Max 20MB)</label>
                            <input type="file" name="video_file" class="form-input" accept="video/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);">
                            @error('video_file')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Replace Video Thumbnail (Optional)</label>
                            <input type="file" name="thumbnail_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);" onchange="previewThumbnail(event)">
                            @error('thumbnail_file')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                @endif

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                    <button type="button" class="btn btn-primary" @click="if(validateStep(1)) step = 2">Next Step <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 2: Information -->
            <div x-show="step === 2" class="wizard-step" x-transition style="display: none;">
                <h3 style="margin-bottom: 20px;">Video Details</h3>
                
                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Caption <span style="color:red">*</span></label>
                        <textarea name="caption" class="form-input" rows="3" required placeholder="Enter an engaging caption...">{{ old('caption', $video->caption) }}</textarea>
                        @error('caption')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    @if(auth()->user()->role === 'administrator')
                    <div class="form-group">
                        <label>Associated Seller <span style="color:red">*</span></label>
                        <select name="seller_id" class="form-input" required>
                            <option value="">Select a Seller</option>
                            @foreach($sellers as $seller)
                                <option value="{{ $seller->id }}" {{ old('seller_id', $video->seller_id) == $seller->id ? 'selected' : '' }}>
                                    {{ $seller->name }} ({{ $seller->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('seller_id')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    @else
                    <input type="hidden" name="seller_id" value="{{ auth()->user()->id }}">
                    @endif

                    <div class="form-group">
                        <label style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <span>Brand Selection <span style="color:red">*</span></span>
                            <a href="{{ route('admin.brands.create') }}" target="_blank" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: var(--color-primary-blue, #0d6efd); color: #fff; border: none; font-size: 0.75rem; text-decoration: none;" title="Add New Brand">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </label>
                        <select name="brand_id" class="form-input" required>
                            <option value="">Select a Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $video->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Destination Link (Where buyers will be redirected)</label>
                        <input type="url" name="destination_link" class="form-input" placeholder="https://yourstore.com/product" value="{{ old('destination_link', $video->destination_link) }}">
                        @error('destination_link')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Product Reviews Link</label>
                        <input type="url" name="product_reviews_link" class="form-input" placeholder="https://example.com/reviews" value="{{ old('product_reviews_link', $video->product_reviews_link) }}">
                        @error('product_reviews_link')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Price (£) <span style="color:red">*</span></label>
                        <input type="number" name="price" step="0.01" class="form-input" placeholder="19.99" required value="{{ old('price', $video->price) }}">
                        @error('price')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <span>SHNOUPON Code (Discount Code)</span>
                            <a href="{{ route('admin.coupons.create') }}" target="_blank" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: var(--color-primary-blue, #0d6efd); color: #fff; border: none; font-size: 0.75rem; text-decoration: none;" title="Add New Coupon">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </label>
                        <input type="text" name="shnoupon_code" class="form-input" placeholder="SUMMER20" value="{{ old('shnoupon_code', $video->shnoupon_code) }}">
                        @error('shnoupon_code')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Amazon ASIN (Optional)</label>
                        <input type="text" name="amazon_asin" class="form-input" placeholder="e.g. B0H4RXG13H" value="{{ old('amazon_asin', $video->amazon_asin) }}">
                        <span style="color: #666; font-size: 0.8rem; display: block; margin-top: 4px;">If this product is available on Amazon UK, enter the Amazon ASIN.</span>
                        @error('amazon_asin')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Text Overlay</label>
                        <input type="text" name="text_overlay" class="form-input" placeholder="Text to show on video..." value="{{ old('text_overlay', $video->text_overlay) }}">
                        @error('text_overlay')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-outline" @click="step = 1"><i class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-primary" @click="if(validateStep(2)) step = 3">Next Step <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Categorization & Promotion -->
            <div x-show="step === 3" class="wizard-step" x-transition style="display: none;">
                <h3 style="margin-bottom: 20px;">Categorization & Promotion</h3>
                
                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Main Category <span style="color:red">*</span></label>
                        <select name="category_id" x-model="mainCategory" class="form-input" required>
                            <option value="">Select Category</option>
                            @foreach($parentCategories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $video->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sub Category</label>
                        <select name="child_category_id" class="form-input">
                            <option value="">Select Sub Category (Optional)</option>
                            @foreach($childCategories as $cat)
                                <option value="{{ $cat->id }}" 
                                    x-show="!mainCategory || mainCategory == '{{ $cat->parent }}'"
                                    {{ old('child_category_id', $video->child_category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('child_category_id')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Keywords (comma separated)</label>
                        <input type="text" name="keywords" class="form-input" placeholder="fashion, shoes, summer" value="{{ old('keywords', $video->keywords) }}">
                        @error('keywords')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-input" placeholder="London, UK" value="{{ old('location', $video->location) }}">
                        @error('location')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Age Restriction</label>
                        <select name="age_restriction" class="form-input">
                            <option value="all" {{ old('age_restriction', $video->age_restriction) == 'all' ? 'selected' : '' }}>All Ages</option>
                            <option value="18+" {{ old('age_restriction', $video->age_restriction) == '18+' ? 'selected' : '' }}>18+ Only</option>
                        </select>
                        @error('age_restriction')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Allow Comments</label>
                        <select name="comments_enabled" class="form-input">
                            <option value="1" {{ old('comments_enabled', $video->comments_enabled ?? true) ? 'selected' : '' }}>Enabled (Allow Viewers to Comment)</option>
                            <option value="0" {{ !old('comments_enabled', $video->comments_enabled ?? true) ? 'selected' : '' }}>Disabled (Disable Comments)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status <span style="color:red">*</span></label>
                        <select name="status" class="form-input" required>
                            <option value="pending" {{ old('status', $video->status) == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                            <option value="publish" {{ old('status', $video->status) == 'publish' ? 'selected' : '' }}>Published / Active</option>
                            <option value="draft" {{ old('status', $video->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        @error('status')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-outline" @click="step = 2"><i class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-rocket"></i> Update Video
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#edit-video-form').on('submit', function(e) {
                e.preventDefault();

                if (!validateStep(3)) {
                    return false;
                }
                
                var $form = $(this);
                var formData = new FormData(this);
                var $btn = $form.find('button[type="submit"]');
                var originalText = $btn.html();
                
                $btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
                
                $.ajax({
                    url: $form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#1a8ce0'
                            }).then(() => {
                                window.location.href = "{{ route('admin.videos.index') }}";
                            });
                        } else {
                            $btn.html(originalText).prop('disabled', false);
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: response.message || 'An unknown error occurred.',
                                confirmButtonColor: '#1a8ce0'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.html(originalText).prop('disabled', false);
                        var errMsg = "An error occurred while updating.";
                        if(xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({ 
                            icon: 'error', 
                            title: 'Error', 
                            text: errMsg,
                            confirmButtonColor: '#1a8ce0'
                        });
                    }
                });
            });
        });

        function previewThumbnail(event) {
            var input = event.target;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var container = document.getElementById('thumbnail-preview-container');
                    var img = document.getElementById('thumbnail-preview-img');
                    img.src = e.target.result;
                    container.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function validateStep(stepNum) {
            let isValid = true;
            let stepDiv = document.querySelectorAll('.wizard-step')[stepNum - 1];
            if (!stepDiv) return true;

            let requiredFields = stepDiv.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                // Remove existing custom error if any
                let existingError = field.parentNode.querySelector('.custom-validation-error');
                if (existingError) {
                    existingError.remove();
                }

                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'var(--color-error)';
                    
                    let errorDiv = document.createElement('div');
                    errorDiv.className = 'custom-validation-error';
                    errorDiv.style.color = 'var(--color-error)';
                    errorDiv.style.fontSize = '0.85rem';
                    errorDiv.style.marginTop = '5px';
                    
                    let label = field.parentNode.querySelector('label');
                    let fieldName = label ? label.innerText.replace(/\*/g, '').replace(/\s*\(.*?\)\s*/g, '').trim() : 'This field';
                    
                    errorDiv.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> ' + fieldName + ' is required.';
                    field.parentNode.appendChild(errorDiv);
                } else {
                    field.style.borderColor = 'var(--color-input-border)';
                }
            });

            return isValid;
        }
    </script>

    <style>
        .wizard-progress {
            display: flex;
            justify-content: space-between;
            margin: 0 auto 40px;
            position: relative;
            max-width: 500px;
        }
        .wizard-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 30px;
            right: 30px;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }
        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
            gap: 8px;
            background: #fff;
            padding: 0 15px;
            border-radius: 20px;
            flex: 1;
        }
        .progress-step span { font-weight: 600; color: #94a3b8; font-size: 0.9rem; margin-top: 5px; }
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #fff;
            transition: all 0.3s ease;
        }
        .progress-step.active .step-circle {
            background: var(--color-primary-blue);
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }
        .progress-step.active span { color: var(--color-primary-blue); }
        .progress-step.completed .step-circle {
            background: var(--color-success);
        }
        .progress-step.completed span { color: var(--color-success); }
    </style>
@endsection
