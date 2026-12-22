@extends('layouts.app')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Edit {{ $video->isImageCard() ? 'Image Card' : 'Video' }} (SHNOUP) #{{ $video->id }}</h1>
            <p>Update {{ $video->isImageCard() ? 'image card' : 'video' }} parameters, association links, or media files.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.videos.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
        [style*="display: none"] { display: none !important; }

        .media-container, .image-card-container {
            display: flex !important;
            flex-direction: row !important;
            gap: 28px !important;
            align-items: stretch !important;
            justify-content: center !important;
            width: 100% !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
        }

        .media-preview-column {
            flex: 0 0 380px !important;
            width: 380px !important;
            max-width: 380px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            padding: 24px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04) !important;
            display: flex !important;
            flex-direction: column !important;
            box-sizing: border-box !important;
        }

        .media-controls-column {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 20px !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 991px) {
            .media-container, .image-card-container {
                flex-direction: column !important;
                align-items: center !important;
            }
            .media-preview-column, .media-controls-column {
                width: 100% !important;
                max-width: 100% !important;
                flex: 1 1 auto !important;
            }
        }
    </style>

    <div class="card glass-card publish-wizard" x-data="editVideoPublisher()">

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

        <form id="edit-video-form" action="{{ route('admin.videos.update', $video->id) }}" method="POST"
            enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <!-- Step 1: Media -->
            <div x-show="step === 1" class="wizard-step" x-transition>
                @if($video->isImageCard())
                    <!-- IMAGE CARD EDITING VIEW -->
                    <div class="image-card-container">
                        <!-- Left: 9:16 Interactive Card Preview -->
                        <div class="media-preview-column">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <h4 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                                    <div style="background: #8b5cf6; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                                        <i class="fa-solid fa-images"></i>
                                    </div>
                                    Card Preview
                                </h4>
                                <span style="font-size: 0.85rem; color: #8b5cf6; font-weight: 700;" x-text="allImages.length + ' / 5 images'"></span>
                            </div>

                            <div style="background: #f1f5f9; border-radius: 12px; padding: 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1; position: relative; min-height: 480px;">
                                <div style="position: relative; width: 100%; max-width: 280px; aspect-ratio: 9 / 16; background: #0b0f19; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2); margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                    
                                    <!-- Empty placeholder -->
                                    <template x-if="allImages.length === 0">
                                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 20px; text-align: center; color: rgba(255,255,255,0.4);">
                                            <i class="fa-solid fa-images" style="font-size: 2.5rem; opacity: 0.5;"></i>
                                            <span style="font-size: 0.88rem; font-weight: 600;">No images attached</span>
                                            <span style="font-size: 0.75rem; color: rgba(255,255,255,0.3);">Please keep or upload at least 1 image</span>
                                        </div>
                                    </template>

                                    <!-- Active Image Display -->
                                    <template x-if="allImages.length > 0">
                                        <div style="position: absolute; inset: 0; width: 100%; height: 100%;">
                                            <img :src="allImages[cardActiveSlide]?.url" style="width: 100%; height: 100%; object-fit: contain;">

                                            <!-- Format Pill (Top Left) -->
                                            <div style="position: absolute; top: 12px; left: 12px; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); color: #c084fc; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 5px; z-index: 10; border: 1px solid rgba(168, 85, 247, 0.3);">
                                                <i class="fa-solid fa-images"></i> Image Card
                                            </div>

                                            <!-- Counter Pill (Top Right, e.g. 1/5) -->
                                            <div style="position: absolute; top: 12px; right: 12px; background: rgba(0, 0, 0, 0.65); backdrop-filter: blur(4px); color: #fff; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.5px; z-index: 10;">
                                                <span x-text="cardActiveSlide + 1"></span> / <span x-text="allImages.length"></span>
                                            </div>

                                            <!-- Tap Arrows (Visible only if > 1 image) -->
                                            <template x-if="allImages.length > 1">
                                                <div>
                                                    <button type="button" @click.stop="prevCardSlide()" 
                                                            style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; border-radius: 50%; background: rgba(0,0,0,0.6); color: #fff; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10;">
                                                        <i class="fa-solid fa-chevron-left" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                    <button type="button" @click.stop="nextCardSlide()" 
                                                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; border-radius: 50%; background: rgba(0,0,0,0.6); color: #fff; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10;">
                                                        <i class="fa-solid fa-chevron-right" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Manage & Replace Images -->
                        <div class="media-controls-column">
                            <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); display: flex; flex-direction: column; gap: 20px;">
                                <div>
                                    <h4 style="margin: 0 0 6px 0; font-size: 1.15rem; font-weight: 800; color: #1e293b;">Manage Card Images</h4>
                                    <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Reorder, remove, or add new photos (1 to 5 images total). The first image will be used as the thumbnail.</p>
                                </div>

                                <!-- Hidden Inputs for Retained Existing Image IDs -->
                                <template x-for="(item, idx) in existingImages" :key="'hid-' + item.id">
                                    <input type="hidden" name="existing_image_ids[]" :value="item.id">
                                </template>
                                <input type="hidden" name="media_type" value="image">

                                <!-- Hidden File Input for Newly Added Images -->
                                <input type="file" id="new-card-images-input" name="images[]" multiple accept="image/jpeg,image/png,image/webp" style="display: none;">

                                <!-- Active Images List -->
                                <div style="display: flex; flex-direction: column; gap: 10px;">
                                    <span style="font-size: 0.82rem; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px;">Attached Images (<span x-text="allImages.length"></span>/5)</span>
                                    
                                    <!-- Existing Saved Images -->
                                    <template x-for="(img, idx) in existingImages" :key="'exist-' + img.id">
                                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; transition: border-color 0.2s;"
                                             :style="cardActiveSlide === idx ? 'border-color: #8b5cf6; background: #faf5ff;' : ''">
                                            <div style="display: flex; align-items: center; gap: 12px; cursor: pointer;" @click="cardActiveSlide = idx">
                                                <div style="width: 44px; height: 44px; border-radius: 6px; overflow: hidden; background: #000; flex-shrink: 0; position: relative;">
                                                    <img :src="img.url" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div>
                                                    <div style="font-weight: 700; font-size: 0.88rem; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                                        <span x-text="'Image #' + (idx + 1)"></span>
                                                        <span x-show="idx === 0" style="background: rgba(139, 92, 246, 0.15); color: #8b5cf6; font-size: 0.7rem; padding: 1px 6px; border-radius: 4px; font-weight: 700;">Thumbnail</span>
                                                    </div>
                                                    <div style="font-size: 0.75rem; color: #64748b;" x-text="img.size || 'Saved Photo'"></div>
                                                </div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <button type="button" @click="moveExistingUp(idx)" :disabled="idx === 0"
                                                        style="border: 1px solid #e2e8f0; background: white; color: #64748b; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;"
                                                        title="Move Up">
                                                    <i class="fa-solid fa-arrow-up"></i>
                                                </button>
                                                <button type="button" @click="moveExistingDown(idx)" :disabled="idx === existingImages.length - 1"
                                                        style="border: 1px solid #e2e8f0; background: white; color: #64748b; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;"
                                                        title="Move Down">
                                                    <i class="fa-solid fa-arrow-down"></i>
                                                </button>
                                                <button type="button" @click="removeExistingImage(idx)"
                                                        style="border: none; background: rgba(239, 68, 68, 0.1); color: #ef4444; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;"
                                                        title="Remove Image">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Newly Added Images (pending upload) -->
                                    <template x-for="(img, nidx) in newImages" :key="'new-' + nidx">
                                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #f0fdf4; border-radius: 10px; border: 1px dashed #22c55e;">
                                            <div style="display: flex; align-items: center; gap: 12px; cursor: pointer;" @click="cardActiveSlide = existingImages.length + nidx">
                                                <div style="width: 44px; height: 44px; border-radius: 6px; overflow: hidden; background: #000; flex-shrink: 0;">
                                                    <img :src="img.url" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div>
                                                    <div style="font-weight: 700; font-size: 0.88rem; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                                        <span x-text="'New Image #' + (existingImages.length + nidx + 1)"></span>
                                                        <span style="background: rgba(34, 197, 94, 0.2); color: #15803d; font-size: 0.7rem; padding: 1px 6px; border-radius: 4px; font-weight: 700;">New</span>
                                                    </div>
                                                    <div style="font-size: 0.75rem; color: #15803d;" x-text="img.size"></div>
                                                </div>
                                            </div>
                                            <button type="button" @click="removeNewImage(nidx)"
                                                    style="border: none; background: rgba(239, 68, 68, 0.1); color: #ef4444; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;"
                                                    title="Remove Image">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                <!-- Upload Input Dropzone (only if total < 5) -->
                                <template x-if="allImages.length < 5">
                                    <label style="border: 2px dashed #cbd5e1; border-radius: 12px; padding: 22px; cursor: pointer; background: #f8fafc; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s;"
                                           onmouseover="this.style.borderColor='#8b5cf6'; this.style.background='#fcfaff';"
                                           onmouseout="this.style.borderColor='#cbd5e1'; this.style.background='#f8fafc';">
                                        <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(139, 92, 246, 0.1); color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>
                                        <div style="text-align: center;">
                                            <span style="font-weight: 700; color: #1e293b; display: block; font-size: 0.95rem;">Click to add more photos</span>
                                            <span style="font-size: 0.8rem; color: #64748b;">Add up to <span x-text="5 - allImages.length"></span> more image(s) (JPEG, PNG, WebP · Max 5MB)</span>
                                        </div>
                                        <input type="file" multiple accept="image/jpeg,image/png,image/webp" style="display: none;" @change="handleCardImagesUpload">
                                    </label>
                                </template>
                                <template x-if="allImages.length >= 5">
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; text-align: center; color: #64748b; font-size: 0.85rem; font-weight: 600;">
                                        <i class="fa-solid fa-circle-check" style="color: #8b5cf6; margin-right: 6px;"></i> Maximum 5 images reached. Remove an image to add a different one.
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- VIDEO EDITING VIEW -->
                    <h3 style="margin-bottom: 20px; text-align: center;">Current Media</h3>

                    <div style="margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 20px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 24px;">
                        <div style="flex: 1; min-width: 250px;">
                            <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Current Video</span>
                            <video src="{{ $video->video_url }}" controls style="max-width: 100%; max-height: 180px; border-radius: 8px; background: #000;"></video>
                        </div>

                        <div id="thumbnail-preview-container" style="flex: 1; min-width: 200px; display: {{ $video->thumbnail_url ? 'block' : 'none' }};">
                            <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block;">Current Thumbnail</span>
                            <div style="width: 200px; height: 120px; border-radius: 8px; overflow: hidden; border: 1px solid var(--color-drawer-divider); background: #f8fafc; display: flex; align-items: center; justify-content: center;">
                                <img id="thumbnail-preview-img" src="{{ $video->thumbnail_url ?? '' }}" alt="Thumbnail" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                        </div>
                    </div>

                    <h3 style="margin-bottom: 20px; text-align: center;">Replace Media</h3>
                    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label class="form-label">Replace Video File (Optional, Max 20MB)</label>
                            <input type="file" id="video_file_input" name="video_file" class="form-input" accept="video/*"
                                style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);"
                                @change="handleFileUpload">
                            @error('video_file')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Replace Video Thumbnail (Optional, Max 50MB)</label>
                            <input type="file" name="thumbnail_file" class="form-input" accept="image/*, image/webp, image/avif"
                                style="border: 1px solid var(--color-input-border); padding: 8px; background: var(--color-input-bg);" onchange="previewThumbnail(event)">
                            @error('thumbnail_file')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Video Editor Preview -->
                    <div style="background: var(--bg-card); border: 1px solid var(--color-drawer-divider); border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                        <div class="media-container" style="display: flex; gap: 40px; align-items: flex-start; justify-content: center;">
                            <!-- Left: 9:16 Video Preview -->
                            <div style="flex-shrink: 0; display: flex; flex-direction: column; align-items: center; gap: 10px;">
                                <style>
                                    .preview-video-layout {
                                        position: absolute;
                                        top: 0;
                                        left: 0;
                                        width: 100%;
                                        height: 100%;
                                        object-fit: cover;
                                        display: block;
                                        transition: all 0.3s;
                                    }
                                </style>
                                <div style="position: relative; width: 220px; aspect-ratio: 9 / 16; background: #111; border-radius: 14px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.35);">
                                    <video id="preview-video" x-ref="previewVideo"
                                        class="preview-video-layout"
                                        :style="`filter: brightness(${editorConfig.brightness}%) contrast(${editorConfig.contrast}%) saturate(${editorConfig.saturation}%); transform: rotate(${editorConfig.rotation}deg);`"
                                        autoplay muted playsinline></video>

                                    <div x-show="editorConfig.badge" style="position: absolute; top: 12px; left: 12px; background: rgba(220,20,20,0.9); color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 12px; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.4);" x-text="'🔥 ' + editorConfig.badge"></div>
                                    <div x-show="editorConfig.textOverlay" style="position: absolute; bottom: 70px; left: 0; right: 0; text-align: center; padding: 8px 12px; font-weight: 800; font-size: 16px; z-index: 10; text-shadow: 1px 1px 5px rgba(0,0,0,1), 0 0 12px rgba(0,0,0,0.9);" :style="`color: ${editorConfig.textColor}; font-family: ${editorConfig.textFont};`" x-text="editorConfig.textOverlay"></div>
                                    <div x-show="editorConfig.cta" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 8px 20px; border-radius: 24px; font-weight: 700; font-size: 14px; z-index: 10; white-space: nowrap; box-shadow: 0 4px 14px rgba(59,130,246,0.5);" x-text="editorConfig.cta"></div>
                                </div>
                                <div style="font-size: 0.7rem; color: var(--color-secondary-text); font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; opacity: 0.5;">Preview</div>
                            </div>

                            <!-- Right: Editor Controls -->
                            <div class="media-controls" style="flex: 1; max-width: 350px;">
                                <div class="video-editor-tools" style="background: var(--color-input-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 15px;">
                                    <h4 style="margin-bottom: 10px; font-size: 1rem; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 5px;"><i class="fa-solid fa-wand-magic-sparkles"></i> Edit Replacement Video</h4>
                                    
                                    <div style="margin-bottom: 12px;">
                                        <label style="font-size: 0.8rem; font-weight: bold; display: flex; justify-content: space-between;">
                                            <span><i class="fa-solid fa-scissors"></i> Trim Start</span>
                                            <span x-text="editorConfig.trimStart.toFixed(1) + 's'"></span>
                                        </label>
                                        <input type="range" min="0" :max="videoDuration" step="0.1" x-model.number="editorConfig.trimStart" style="width: 100%;">
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <label style="font-size: 0.8rem; font-weight: bold; display: flex; justify-content: space-between;">
                                            <span><i class="fa-solid fa-scissors"></i> Trim End</span>
                                            <span x-text="editorConfig.trimEnd.toFixed(1) + 's'"></span>
                                        </label>
                                        <input type="range" min="0" :max="videoDuration" step="0.1" x-model.number="editorConfig.trimEnd" style="width: 100%;">
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                                        <div>
                                            <label style="font-size: 0.75rem; font-weight: bold;"><i class="fa-solid fa-sun"></i> Brightness</label>
                                            <input type="range" min="0" max="200" step="5" x-model="editorConfig.brightness" style="width: 100%;">
                                        </div>
                                        <div>
                                            <label style="font-size: 0.75rem; font-weight: bold;"><i class="fa-solid fa-circle-half-stroke"></i> Contrast</label>
                                            <input type="range" min="0" max="200" step="5" x-model="editorConfig.contrast" style="width: 100%;">
                                        </div>
                                        <div>
                                            <label style="font-size: 0.75rem; font-weight: bold;"><i class="fa-solid fa-droplet"></i> Saturation</label>
                                            <input type="range" min="0" max="200" step="5" x-model="editorConfig.saturation" style="width: 100%;">
                                        </div>
                                        <div style="display: flex; align-items: flex-end;">
                                            <button type="button" class="btn btn-outline" style="width: 100%; padding: 4px; font-size: 0.8rem;" @click="editorConfig.rotation = (editorConfig.rotation + 90) % 360"><i class="fa-solid fa-rotate-right"></i> Rotate</button>
                                        </div>
                                    </div>

                                    <div style="margin-bottom: 10px;">
                                        <label style="font-size: 0.75rem; font-weight: bold;">Overlay Text</label>
                                        <div style="display: flex; gap: 5px;">
                                            <input type="text" class="form-input" placeholder="Custom text..." x-model="editorConfig.textOverlay" style="flex: 1; padding: 6px; font-size: 0.85rem;">
                                            <input type="color" x-model="editorConfig.textColor" style="height: 32px; width: 32px; padding: 0; border: none; cursor: pointer;">
                                        </div>
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                                        <div>
                                            <label style="font-size: 0.75rem; font-weight: bold;">Badge</label>
                                            <select class="form-input" x-model="editorConfig.badge" style="padding: 6px; font-size: 0.85rem;">
                                                <option value="">None</option>
                                                <option value="New">New</option>
                                                <option value="Sale">Sale</option>
                                                <option value="Limited Offer">Limited Offer</option>
                                                <option value="Best Seller">Best Seller</option>
                                                <option value="New Arrival">New Arrival</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label style="font-size: 0.75rem; font-weight: bold;">CTA Button</label>
                                            <select class="form-input" x-model="editorConfig.cta" style="padding: 6px; font-size: 0.85rem;">
                                                <option value="">None</option>
                                                <option value="Shop Now">Shop Now</option>
                                                <option value="Learn More">Learn More</option>
                                                <option value="Visit Website">Visit Website</option>
                                                <option value="Book Now">Book Now</option>
                                                <option value="Claim Offer">Claim Offer</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <label style="font-size: 0.8rem; font-weight: bold; margin: 0;"><i class="fa-solid fa-volume-high"></i> Audio</label>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <input type="range" min="0" max="200" step="5" x-model="editorConfig.volume" x-show="!editorConfig.muted" style="width: 80px;">
                                            <button type="button" class="btn" :class="editorConfig.muted ? 'btn-error' : 'btn-outline'" style="padding: 4px 8px; font-size: 0.8rem;" @click="editorConfig.muted = !editorConfig.muted">
                                                <i class="fa-solid" :class="editorConfig.muted ? 'fa-volume-xmark' : 'fa-volume-high'"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Processing State -->
                        <template x-if="isProcessing">
                            <div style="text-align: center; padding: 20px; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 8px; margin-top: 20px;">
                                <i class="fa-solid fa-gears fa-spin" style="font-size: 2rem; color: #3b82f6; margin-bottom: 10px;"></i>
                                <p style="font-weight: bold; color: #3b82f6; margin-top: 10px;">Processing Video... <span x-text="processProgress"></span>%</p>
                                <div style="width: 100%; background: rgba(255,255,255,0.2); height: 6px; border-radius: 3px; margin-top: 10px; overflow: hidden;">
                                    <div style="height: 100%; background: #3b82f6; transition: width 0.1s;" :style="`width: ${processProgress}%`"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                @endif

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                    <button type="button" class="btn btn-primary" :disabled="isProcessing" @click="handleNextStep()">
                        <span x-show="!isProcessing">Next Step <i class="fa-solid fa-arrow-right"></i></span>
                        <span x-show="isProcessing"><i class="fa-solid fa-spinner fa-spin"></i> Processing...</span>
                    </button>
                </div>
            </div>

            <!-- Step 2: Information -->
            <div x-show="step === 2" class="wizard-step" x-transition style="display: none;">
                <h3 style="margin-bottom: 20px; text-align: center;">{{ $video->isImageCard() ? 'Image Card Details' : 'Video Details' }}</h3>

                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
    <label>Item Reference <span style="color:red">*</span></label>

    <input type="text"
           name="item_reference"
           class="form-input"
           required
           value="{{ old('item_reference', $video->item_reference) }}"
           placeholder="Item Reference">

    @error('item_reference')
        <span style="color:red">{{ $message }}</span>
    @enderror
</div>
                    @if (auth()->user()->role === 'administrator' && isset($sellers))
                        <div class="form-group" x-data="{
                            open: false,
                            search: '',
                            seller_id: '{{ old('seller_id', $video->seller_id) }}',
                            sellers: {{ json_encode($sellers->map(function($s) { return ['id' => $s->id, 'name' => $s->name, 'email' => $s->email]; })) }},
                            get filteredSellers() {
                                if (this.search === '') return this.sellers;
                                return this.sellers.filter(s => (s.name + ' ' + s.email).toLowerCase().includes(this.search.toLowerCase()));
                            },
                            get selectedSellerText() {
                                const selected = this.sellers.find(s => s.id == this.seller_id);
                                return selected ? selected.name + ' (' + selected.email + ')' : 'Select a Seller';
                            }
                        }">
                            <label>Associated Seller <span style="color:red">*</span></label>
                            <input type="hidden" name="seller_id" :value="seller_id">
                            
                            <div style="position: relative; width: 100%;" @click.away="open = false">
                                <div class="form-input"
                                     style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: #fff;"
                                     @click="open = !open"
                                     :style="!seller_id ? 'border-color: var(--color-error);' : ''">
                                    <span x-text="selectedSellerText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
                                    <i class="fa-solid fa-chevron-down" style="color: #6c757d; font-size: 0.8em; margin-left: 10px;"></i>
                                </div>

                                <div x-show="open" 
                                     x-transition.opacity.duration.200ms
                                     style="position: absolute; z-index: 1050; width: 100%; margin-top: 5px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1); display: none; flex-direction: column; overflow: hidden; box-sizing: border-box;">
                                     
                                    <style>
                                        .custom-select-item {
                                            padding: 6px 12px !important;
                                            cursor: pointer;
                                            transition: background 0.2s;
                                            display: flex;
                                            flex-direction: column;
                                            border-bottom: 1px solid #e2e8f0;
                                            justify-content: center;
                                            line-height: 1.2;
                                        }
                                        .custom-select-item:hover { background-color: #f8fafc; }
                                        .custom-select-item.is-selected { background-color: #eff6ff; }
                                        .custom-select-clear {
                                            padding: 6px 12px !important;
                                            cursor: pointer;
                                            display: flex;
                                            align-items: center;
                                            border-bottom: 1px solid #e2e8f0;
                                            color: #ef4444;
                                            font-size: 0.95rem;
                                            background-color: #ffffff;
                                        }
                                        .custom-select-clear:hover { background-color: #fef2f2; }
                                    </style>

                                    <div style="padding: 6px 12px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                                        <div style="position: relative; display: flex; align-items: center;">
                                            <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                                            <input type="text" x-model="search" class="form-input" placeholder="Search sellers..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 0.9rem; box-sizing: border-box; height: 34px;" @keydown.enter.prevent="">
                                        </div>
                                    </div>
                                    
                                    <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: #ffffff; box-sizing: border-box;">
                                        <li @click="seller_id = ''; selectedSellerId = ''; open = false; search = ''" 
                                            class="custom-select-clear">
                                            <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                            <span style="font-weight: 500;">Clear Selection</span>
                                        </li>
                                        
                                        <template x-for="seller in filteredSellers" :key="seller.id">
                                            <li @click="seller_id = seller.id; selectedSellerId = seller.id; open = false; search = ''" 
                                                class="custom-select-item"
                                                :class="seller_id == seller.id ? 'is-selected' : ''">
                                                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                                    <span x-text="seller.name" style="font-weight: 600; font-size: 0.95rem; color: #1e293b;"></span>
                                                    <i x-show="seller_id == seller.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                                </div>
                                                <span style="font-size: 0.85rem; color: #64748b; margin-top: 2px;" x-text="seller.email"></span>
                                            </li>
                                        </template>
                                        
                                        <li x-show="filteredSellers.length === 0" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                            <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                            No sellers found
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            @error('seller_id')
                                <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="seller_id" value="{{ $video->seller_id }}">
                    @endif


                    <div class="form-group" x-data="{
                        open: false,
                        search: '',
                        brand_id: '{{ old('brand_id', $video->brand_id) }}',
                        allBrands: {{ json_encode($brands) }},
                        showQuickAddBrandModal: false,
                        newBrandName: '',
                        newBrandUrl: '',
                        newBrandSellerId: '',
                        newBrandImageFile: null,
                        isSavingBrand: false,
                        handleNewBrandImageChange(e) {
                            this.newBrandImageFile = e.target.files[0] || null;
                        },
                        async submitQuickAddBrand() {
                            if (!this.newBrandName || !this.newBrandName.trim()) {
                                Swal.fire({ icon: 'warning', title: 'Required Field', text: 'Please enter a brand name.' });
                                return;
                            }
                            @if(auth()->user()->role === 'administrator')
                            if (!this.newBrandSellerId) {
                                Swal.fire({ icon: 'warning', title: 'Required Field', text: 'Please select an associated seller.' });
                                return;
                            }
                            @endif
                            if (!this.newBrandImageFile) {
                                Swal.fire({ icon: 'warning', title: 'Required Field', text: 'Please upload a brand image.' });
                                return;
                            }
                            this.isSavingBrand = true;
                            try {
                                const fd = new FormData();
                                fd.append('name', this.newBrandName);
                                if (this.newBrandUrl) fd.append('website_link', this.newBrandUrl);
                                if (this.newBrandSellerId) {
                                    fd.append('seller_id', this.newBrandSellerId);
                                } else {
                                    const selId = (typeof selectedSellerId !== 'undefined' && selectedSellerId) ? selectedSellerId : (document.querySelector('input[name=seller_id]') ? document.querySelector('input[name=seller_id]').value : '');
                                    if (selId) fd.append('seller_id', selId);
                                }
                                fd.append('image_file', this.newBrandImageFile);

                                const res = await axios.post('{{ route('brands.quick-store') }}', fd, { headers: { 'Content-Type': 'multipart/form-data' }});
                                
                                if (res.data.success) {
                                    const newB = res.data.brand;
                                    const existing = this.allBrands.find(b => b.id == newB.id);
                                    if (!existing) this.allBrands.push(newB);
                                    this.brand_id = newB.id;
                                    this.showQuickAddBrandModal = false;
                                    this.newBrandName = '';
                                    this.newBrandUrl = '';
                                    this.newBrandImageFile = null;
                                    if (document.getElementById('quick-brand-image-input')) document.getElementById('quick-brand-image-input').value = '';
                                    Swal.fire({ icon: 'success', title: 'Success', text: res.data.message || 'Brand added successfully!', timer: 1500, showConfirmButton: false });
                                }
                            } catch (err) {
                                const msg = err.response?.data?.errors?.image_file?.[0] || err.response?.data?.message || 'Failed to add brand.';
                                Swal.fire({ icon: 'error', title: 'Error', text: msg });
                            } finally {
                                this.isSavingBrand = false;
                            }
                        },
                        get brands() {
                            @if(auth()->user()->role === 'administrator')
                                if (!selectedSellerId) {
                                    return [];
                                }
                                return this.allBrands.filter(b => b.seller_id == selectedSellerId);
                            @else
                                return this.allBrands;
                            @endif
                        },
                        get filteredBrands() {
                            return this.search === '' ? this.brands : this.brands.filter(b => b.name.toLowerCase().includes(this.search.toLowerCase()));
                        },
                        get selectedBrandText() {
                            if (!this.brand_id) return 'Select a Brand';
                            const b = this.allBrands.find(x => x.id == this.brand_id);
                            return b ? b.name : 'Select a Brand';
                        }
                    }">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label style="margin-bottom: 0;">Approved Brand <span style="color:red">*</span></label>
                            <button type="button" @click="showQuickAddBrandModal = true" style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--color-primary-blue); color: #fff; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: transform 0.2s;" title="Add New Brand" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        <!-- Quick Add Brand Modal -->
                        <template x-teleport="body">
                            <div x-show="showQuickAddBrandModal" x-transition.opacity style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 1050; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); margin: 0; padding: 0;" x-cloak>
                                <div @click.away="showQuickAddBrandModal = false" style="position: relative; background: var(--color-workspace-bg, #ffffff); border-radius: 12px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid var(--color-drawer-divider, #e2e8f0); margin: auto; max-height: 90vh; overflow-y: auto;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid var(--color-drawer-divider, #e2e8f0); padding-bottom: 12px;">
                                        <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--color-drawer-text, #0f172a);">
                                            <i class="fa-solid fa-square-plus" style="color: var(--color-primary-blue); margin-right: 8px;"></i>Add New Brand
                                        </h4>
                                        <button type="button" @click="showQuickAddBrandModal = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-times"></i></button>
                                    </div>
                                    <div style="margin-bottom: 16px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Brand Name <span style="color:red">*</span></label>
                                        <input type="text" x-model="newBrandName" class="form-input" placeholder="e.g. Nike, Apple, Zara" style="width: 100%; box-sizing: border-box;" @keydown.enter.prevent="submitQuickAddBrand()">
                                    </div>
                                    @if(auth()->user()->role === 'administrator' && isset($sellers))
                                    <div style="margin-bottom: 16px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Associated Seller <span style="color:red">*</span></label>
                                        <select x-model="newBrandSellerId" class="form-input" style="width: 100%; box-sizing: border-box;">
                                            <option value="">Select a Seller</option>
                                            @foreach($sellers as $seller)
                                                <option value="{{ $seller->id }}">{{ $seller->name }} ({{ $seller->email }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    <div style="margin-bottom: 16px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Brand Image <span style="color:red">*</span></label>
                                        <input type="file" id="quick-brand-image-input" accept="image/*" @change="handleNewBrandImageChange($event)" class="form-input" style="width: 100%; box-sizing: border-box; padding: 6px; background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                                    </div>
                                    <div style="margin-bottom: 20px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Website Link (Optional)</label>
                                        <input type="url" x-model="newBrandUrl" class="form-input" placeholder="https://brandwebsite.com" style="width: 100%; box-sizing: border-box;" @keydown.enter.prevent="submitQuickAddBrand()">
                                    </div>
                                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                        <button type="button" class="btn btn-outline" @click="showQuickAddBrandModal = false">Cancel</button>
                                        <button type="button" class="btn btn-primary" @click="submitQuickAddBrand()" :disabled="isSavingBrand">
                                            <i class="fa-solid fa-spinner fa-spin" x-show="isSavingBrand"></i>
                                            <i class="fa-solid fa-check" x-show="!isSavingBrand"></i>
                                            <span x-text="isSavingBrand ? 'Saving...' : 'Add Brand'"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <input type="hidden" name="brand_id" :value="brand_id">
                        
                        <div style="position: relative; width: 100%;" @click.away="open = false">
                            <div class="form-select"
                                 style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; height: auto;"
                                 @click="open = !open">
                                <span x-html="selectedBrandText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
                            </div>

                            <div x-show="open" 
                                 x-transition.opacity.duration.200ms
                                 style="position: absolute; z-index: 1050; width: 100%; margin-top: 5px; background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); border-radius: 8px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1); display: none; flex-direction: column; overflow: hidden; box-sizing: border-box;">
                                 
                                <style>
                                    .custom-select-item {
                                        padding: 6px 12px !important;
                                        cursor: pointer;
                                        transition: background 0.2s;
                                        display: flex;
                                        flex-direction: column;
                                        border-bottom: 1px solid var(--color-drawer-divider);
                                        justify-content: center;
                                        line-height: 1.2;
                                        color: var(--color-drawer-text);
                                    }
                                    .custom-select-item:hover { background-color: rgba(0,0,0,0.05); }
                                    .custom-select-item.is-selected { background-color: rgba(59, 130, 246, 0.1); }
                                    .custom-select-clear {
                                        padding: 6px 12px !important;
                                        cursor: pointer;
                                        display: flex;
                                        align-items: center;
                                        border-bottom: 1px solid var(--color-drawer-divider);
                                        color: #ef4444;
                                        font-size: 0.95rem;
                                        background-color: var(--color-workspace-bg);
                                    }
                                    .custom-select-clear:hover { background-color: #fef2f2; }
                                </style>

                                <div style="padding: 6px 12px; border-bottom: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                                    <div style="position: relative; display: flex; align-items: center;">
                                        <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                                        <input type="text" x-model="search" class="form-input" placeholder="Search brands..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                                    </div>
                                </div>
                                
                                <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                                    <li @click="brand_id = ''; open = false; search = ''" 
                                        class="custom-select-clear">
                                        <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                        <span style="font-weight: 500;">Clear Selection</span>
                                    </li>
                                    
                                    <template x-for="brand in filteredBrands" :key="brand.id">
                                        <li @click="brand_id = brand.id; open = false; search = ''" 
                                            class="custom-select-item"
                                            :class="brand_id == brand.id ? 'is-selected' : ''">
                                            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                                <span x-html="brand.name" style="font-weight: 600; font-size: 0.95rem;"></span>
                                                <i x-show="brand_id == brand.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                            </div>
                                        </li>
                                    </template>
                                    
                                    <li x-show="@if(auth()->user()->role === 'administrator') !selectedSellerId @else false @endif" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                        <i class="fa-solid fa-hand-pointer" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                        Please select an Associated Seller first
                                    </li>

                                    <li x-show="@if(auth()->user()->role === 'administrator') selectedSellerId && filteredBrands.length === 0 @else filteredBrands.length === 0 @endif" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                        <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                        No approved brands found
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @error('brand_id')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>User Destination Link (Website)</label>
                        <input type="url" name="destination_link" id="edit_destination_link" class="form-input"
                            placeholder="https://yourstore.com/product"
                            value="{{ old('destination_link', $video->destination_link) }}">
                        <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                            Web store or product page URL where buyers can view or purchase this item.
                        </small>
                        @error('destination_link')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    @php
                        $existingWa = old('whatsapp_number', $video->whatsapp_number ?? '');
                        $selectedWaCountry = old('whatsapp_country_code', '+44');
                        $existingWaLocal = old('whatsapp_local_number', '');
                        if ($existingWa && !$existingWaLocal) {
                            if (preg_match('/^(\+\d{1,4})\s*(.*)$/', trim($existingWa), $waParts)) {
                                $selectedWaCountry = $waParts[1];
                                $existingWaLocal = $waParts[2];
                            } else {
                                $existingWaLocal = $existingWa;
                            }
                        }
                    @endphp
                    <div class="form-group">
                        <label>WhatsApp Number (Optional)</label>
                        <div style="display: flex; gap: 8px; align-items: stretch;">
                            <div style="width: 145px; min-width: 120px; flex-shrink: 0;">
                                <select name="whatsapp_country_code" id="edit_whatsapp_country_code" class="form-input"
                                    style="height: 100%; font-weight: 500; cursor: pointer; padding-left: 10px; padding-right: 10px;">
                                    @include('partials.country-phone-options', ['selected' => $selectedWaCountry])
                                </select>
                            </div>
                            <div style="flex: 1; position: relative; min-width: 0;">
                                <input type="tel" name="whatsapp_local_number" id="edit_whatsapp_local_number" class="form-input"
                                    placeholder="7123 456789" style="padding-left: 42px; width: 100%;"
                                    value="{{ $existingWaLocal }}">
                            </div>
                        </div>
                        <input type="hidden" name="whatsapp_number" id="edit_whatsapp_number" value="{{ $existingWa }}">
                        <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                            <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> Select country code (e.g. UK +44) and enter number. In the basket, buyers can swipe right to message you directly.
                        </small>
                        @error('whatsapp_number')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Brag Tag (e.g. BR000175)</label>
                        <input type="text" name="brags_tag" class="form-input"
                            placeholder="e.g. BR000175"
                            value="{{ old('brags_tag', $video->brags_tag) }}">
                        <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                            <i class="fa-solid fa-tag" style="color: var(--color-primary-blue);"></i> If available on Brags, enter Tag to generate product URL.
                        </small>
                        @error('brags_tag')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Amazon ASIN (Optional)</label>
                        <input type="text" name="amazon_asin" class="form-input"
                            placeholder="e.g. B0H4RXG13H"
                            value="{{ old('amazon_asin', $video->amazon_asin) }}">
                        <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                            <i class="fa-brands fa-amazon" style="color: #ff9900;"></i> If this product is available on Amazon UK, enter the Amazon ASIN.
                        </small>
                        @error('amazon_asin')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
    <label>Product Reviews Link</label>

    <input
        type="url"
        name="product_reviews_link"
        class="form-input"
        value="{{ old('product_reviews_link', $video->product_reviews_link) }}"
        placeholder="https://example.com/reviews">

    @error('product_reviews_link')
        <span style="color:red">{{ $message }}</span>
    @enderror
</div>

                    <div class="form-group">
                        <label>Price (£)</label>
                        <input type="number" name="price" step="0.01" class="form-input" placeholder="0.00"
                            value="{{ old('price', $video->price ?? 0) }}">
                        @error('price')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group" style="display: none;">
                        <label>Currency</label>
                        <input type="hidden" name="currency" value="GBP">
                    </div>

                    <div class="form-group" x-data="{
                        open: false,
                        search: '',
                        shnoupon_code: '{{ old('shnoupon_code', $video->shnoupon_code) }}',
                        coupons: {{ json_encode($coupons) }},
                        showQuickAddCouponModal: false,
                        newCouponCode: '',
                        newCouponValue: '',
                        newCouponType: 'percentage',
                        newCouponDesc: '',
                        newCouponSellerId: '',
                        isSavingCoupon: false,
                        async submitQuickAddCoupon() {
                            if (!this.newCouponCode || !this.newCouponCode.trim()) {
                                Swal.fire({ icon: 'warning', title: 'Required Field', text: 'Please enter a coupon code.' });
                                return;
                            }
                            @if(auth()->user()->role === 'administrator')
                            if (!this.newCouponSellerId) {
                                Swal.fire({ icon: 'warning', title: 'Required Field', text: 'Please select an associated seller.' });
                                return;
                            }
                            @endif
                            this.isSavingCoupon = true;
                            try {
                                const payload = { code: this.newCouponCode.toUpperCase(), discount_type: this.newCouponType, discount_value: this.newCouponValue, description: this.newCouponDesc };
                                if (this.newCouponSellerId) {
                                    payload.seller_id = this.newCouponSellerId;
                                } else {
                                    const selId = (typeof selectedSellerId !== 'undefined' && selectedSellerId) ? selectedSellerId : (document.querySelector('input[name=seller_id]') ? document.querySelector('input[name=seller_id]').value : '');
                                    if (selId) payload.seller_id = selId;
                                }

                                const res = await axios.post('{{ route('coupons.quick-store') }}', payload);
                                
                                if (res.data.success) {
                                    const newC = res.data.coupon;
                                    const existing = this.coupons.find(c => c.id == newC.id);
                                    if (!existing) this.coupons.push(newC);
                                    this.shnoupon_code = newC.code;
                                    this.showQuickAddCouponModal = false;
                                    this.newCouponCode = '';
                                    this.newCouponValue = '';
                                    this.newCouponDesc = '';
                                    Swal.fire({ icon: 'success', title: 'Success', text: res.data.message || 'Coupon added successfully!', timer: 1500, showConfirmButton: false });
                                }
                            } catch (err) {
                                const msg = err.response?.data?.errors?.code?.[0] || err.response?.data?.message || 'Failed to add coupon.';
                                Swal.fire({ icon: 'error', title: 'Error', text: msg });
                            } finally {
                                this.isSavingCoupon = false;
                            }
                        },
                        get filteredCoupons() {
                            return this.search === '' ? this.coupons : this.coupons.filter(c => 
                                c.code.toLowerCase().includes(this.search.toLowerCase()) ||
                                (c.description && c.description.toLowerCase().includes(this.search.toLowerCase()))
                            );
                        },
                        get selectedCouponText() {
                            if (!this.shnoupon_code) return 'Select a Coupon';
                            const c = this.coupons.find(x => x.code === this.shnoupon_code);
                            return c ? c.code + ' - ' + c.description : this.shnoupon_code;
                        }
                    }">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <label style="margin-bottom: 0;">SHNOUPON Code (Discount Code)</label>
                            <button type="button" @click="showQuickAddCouponModal = true" style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--color-primary-blue); color: #fff; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: transform 0.2s;" title="Add New Coupon" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        
                        <!-- Quick Add Coupon Modal -->
                        <template x-teleport="body">
                            <div x-show="showQuickAddCouponModal" x-transition.opacity style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 1050; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); margin: 0; padding: 0;" x-cloak>
                                <div @click.away="showQuickAddCouponModal = false" style="position: relative; background: var(--color-workspace-bg, #ffffff); border-radius: 12px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid var(--color-drawer-divider, #e2e8f0); margin: auto; max-height: 90vh; overflow-y: auto;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid var(--color-drawer-divider, #e2e8f0); padding-bottom: 12px;">
                                        <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--color-drawer-text, #0f172a);">
                                            <i class="fa-solid fa-ticket" style="color: var(--color-primary-blue); margin-right: 8px;"></i>Add New SHNOUPON Code
                                        </h4>
                                        <button type="button" @click="showQuickAddCouponModal = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-times"></i></button>
                                    </div>
                                    <div style="margin-bottom: 16px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Discount Code <span style="color:red">*</span></label>
                                        <input type="text" x-model="newCouponCode" class="form-input" placeholder="e.g. SAVE20, SUMMER15" style="text-transform: uppercase; width: 100%; box-sizing: border-box;" @keydown.enter.prevent="submitQuickAddCoupon()">
                                    </div>
                                    @if(auth()->user()->role === 'administrator' && isset($sellers))
                                    <div style="margin-bottom: 16px;">
                                        <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Associated Seller <span style="color:red">*</span></label>
                                        <select x-model="newCouponSellerId" class="form-input" style="width: 100%; box-sizing: border-box;">
                                            <option value="">Select a Seller</option>
                                            @foreach($sellers as $seller)
                                                <option value="{{ $seller->id }}">{{ $seller->name }} ({{ $seller->email }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    <div style="margin-bottom: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <div>
                                            <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Discount Type</label>
                                            <select x-model="newCouponType" class="form-input" style="width: 100%;">
                                                <option value="percentage">Percentage (%)</option>
                                                <option value="fixed">Fixed Amount (£)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label" style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px; color: var(--color-drawer-text, #0f172a);">Discount Value</label>
                                            <input type="number" step="0.01" x-model="newCouponValue" class="form-input" placeholder="10" style="width: 100%; box-sizing: border-box;">
                                        </div>
                                    </div>
                                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                        <button type="button" class="btn btn-outline" @click="showQuickAddCouponModal = false">Cancel</button>
                                        <button type="button" class="btn btn-primary" @click="submitQuickAddCoupon()" :disabled="isSavingCoupon">
                                            <i class="fa-solid fa-spinner fa-spin" x-show="isSavingCoupon"></i>
                                            <i class="fa-solid fa-check" x-show="!isSavingCoupon"></i>
                                            <span x-text="isSavingCoupon ? 'Saving...' : 'Add Coupon'"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <input type="hidden" name="shnoupon_code" :value="shnoupon_code">
                        
                        <div style="position: relative; width: 100%;" @click.away="open = false">
                            <div class="form-select"
                                 style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; height: auto;"
                                 @click="open = !open">
                                <span x-html="selectedCouponText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
                            </div>

                            <div x-show="open" 
                                 x-transition.opacity.duration.200ms
                                 style="position: absolute; z-index: 1050; width: 100%; margin-top: 5px; background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); border-radius: 8px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1); display: none; flex-direction: column; overflow: hidden; box-sizing: border-box;">
                                 
                                <style>
                                    .custom-select-item {
                                        padding: 6px 12px !important;
                                        cursor: pointer;
                                        transition: background 0.2s;
                                        display: flex;
                                        flex-direction: column;
                                        border-bottom: 1px solid var(--color-drawer-divider);
                                        justify-content: center;
                                        line-height: 1.2;
                                        color: var(--color-drawer-text);
                                    }
                                    .custom-select-item:hover { background-color: rgba(0,0,0,0.05); }
                                    .custom-select-item.is-selected { background-color: rgba(59, 130, 246, 0.1); }
                                    .custom-select-clear {
                                        padding: 6px 12px !important;
                                        cursor: pointer;
                                        display: flex;
                                        align-items: center;
                                        border-bottom: 1px solid var(--color-drawer-divider);
                                        color: #ef4444;
                                        font-size: 0.95rem;
                                        background-color: var(--color-workspace-bg);
                                    }
                                    .custom-select-clear:hover { background-color: #fef2f2; }
                                </style>

                                <div style="padding: 6px 12px; border-bottom: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                                    <div style="position: relative; display: flex; align-items: center;">
                                        <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                                        <input type="text" x-model="search" class="form-input" placeholder="Search coupons..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                                    </div>
                                </div>
                                
                                <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                                    <li @click="shnoupon_code = ''; open = false; search = ''" 
                                        class="custom-select-clear">
                                        <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                        <span style="font-weight: 500;">Clear Selection</span>
                                    </li>
                                    
                                    <template x-for="coupon in filteredCoupons" :key="coupon.id">
                                        <li @click="shnoupon_code = coupon.code; open = false; search = ''" 
                                            class="custom-select-item"
                                            :class="shnoupon_code === coupon.code ? 'is-selected' : ''">
                                            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                                <div>
                                                    <span x-html="coupon.code + ' - ' + coupon.description" style="font-weight: 600; font-size: 0.95rem;"></span>
                                                    <span x-show="coupon.discount_type" x-html="coupon.discount_type == 'percentage' ? coupon.discount_value + '%' : '£' + coupon.discount_value" style="display: block; font-size: 0.8rem; color: #64748b; margin-top: 2px;"></span>
                                                </div>
                                                <i x-show="shnoupon_code === coupon.code" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                            </div>
                                        </li>
                                    </template>
                                    
                                    <li x-show="filteredCoupons.length === 0" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                        <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                        No coupons found
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @error('shnoupon_code')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Caption <span style="color:red">*</span></label>
                        <textarea name="caption" class="form-input" rows="3" required placeholder="Enter an engaging caption...">{{ old('caption', $video->caption) }}</textarea>
                        @error('caption')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- 
                    <div class="form-group">
                        <label>Text Overlay</label>
                        <input type="text" name="text_overlay" class="form-input" placeholder="Text to show on video..." value="{{ old('text_overlay', $video->text_overlay) }}">
                        @error('text_overlay')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div> --}}
                </div>

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-outline" @click="step = 1"><i
                            class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-primary" @click="if(validateStep(2)) step = 3">Next Step <i
                            class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Categorization & Promotion -->
            <div x-show="step === 3" class="wizard-step" x-transition style="display: none;">
                <h3 style="margin-bottom: 20px; text-align: center;">{{ $video->isImageCard() ? 'Publish Image Card' : 'Categorization & Promotion' }}</h3>

                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Main Category <span style="color:red">*</span></label>
                        <select name="category_id" x-model="mainCategory" class="form-input" required>
                            <option value="">Select Category</option>
                            @foreach ($parentCategories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $video->category_id) == $cat->id ? 'selected' : '' }}>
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
                            @foreach ($childCategories as $cat)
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
                        <input type="text" name="keywords" class="form-input" placeholder="fashion, shoes, summer"
                            value="{{ old('keywords', $video->keywords) }}">
                        @error('keywords')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-input" placeholder="London, UK"
                            value="{{ old('location', $video->location) }}">
                        @error('location')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">

                        <!-- Default value -->
                        <input type="hidden" name="age_restriction" value="all">

                        <div class="age-restriction-box">
                            <label class="age-checkbox">

                                <input type="checkbox" name="age_restriction" value="18+"
                                    {{ old('age_restriction', $video->age_restriction) == '18+' ? 'checked' : '' }}>

                                <span class="checkmark"></span>

                                <span class="age-text">
                                    <strong>Age Restriction:</strong>
                                    This video is not suitable for anyone aged under 18.
                                </span>

                            </label>
                        </div>
                        <div class="age-restriction-box" style="margin-top: 12px;">
                            <label class="age-checkbox">
                                <input type="checkbox" name="comments_enabled" value="1"
                                    {{ old('comments_enabled', $video->comments_enabled ?? true) ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                                <span class="age-text">
                                    <strong>Enable Comments:</strong>
                                    Allow viewers to post comments on this video.
                                </span>
                            </label>
                        </div>

                        @error('age_restriction')
                            <span style="color:red">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- <div class="form-group">
                        <label>Status <span style="color:red">*</span></label>
                        <select name="status" class="form-input" required>
                            <option value="pending" {{ old('status', $video->status) == 'pending' ? 'selected' : '' }}>
                                Pending Approval</option>
                            @if (auth()->user()->role === 'administrator')
                                <option value="publish"
                                    {{ old('status', $video->status) == 'publish' ? 'selected' : '' }}>Published / Active
                                </option>
                            @elseif($video->status === 'publish')
                                <option value="publish" selected disabled>Published (Editing will set to Pending)</option>
                            @endif
                            <option value="draft" {{ old('status', $video->status) == 'draft' ? 'selected' : '' }}>Draft
                            </option>
                        </select>
                        @error('status')
                            <span style="color: var(--color-error); font-size: 0.85rem;">{{ $message }}</span>
                        @enderror
                    </div> --}}
                </div>

                <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-outline" @click="step = 2"><i
                            class="fa-solid fa-arrow-left"></i> Back</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-rocket"></i> {{ $video->isImageCard() ? 'Update Image Card' : 'Update Video' }}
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
            function syncEditWhatsApp() {
                let local = ($('#edit_whatsapp_local_number').val() || '').trim();
                let code = ($('#edit_whatsapp_country_code').val() || '+44').trim();
                if (!local) {
                    $('#edit_whatsapp_number').val('');
                    return;
                }
                let codeDigits = code.replace(/[^0-9]/g, '');
                let numDigits = local.replace(/[^0-9]/g, '');
                if (codeDigits && numDigits.startsWith(codeDigits)) {
                    numDigits = numDigits.substring(codeDigits.length);
                }
                if (numDigits.startsWith('0')) {
                    numDigits = numDigits.replace(/^0+/, '');
                }
                $('#edit_whatsapp_number').val(numDigits ? (code + ' ' + numDigits) : '');
            }

            $(document).on('input change', '#edit_whatsapp_local_number, #edit_whatsapp_country_code', syncEditWhatsApp);

            $('#edit-video-form').on('submit', function(e) {
                e.preventDefault();
                syncEditWhatsApp();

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
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#1a8ce0'
                            }).then(() => {
                                window.location.href =
                                    "{{ route('admin.videos.index') }}";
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
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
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

            if (stepNum === 2) {
                let destInput = document.getElementById('edit_destination_link');
                let waCountryInput = document.getElementById('edit_whatsapp_country_code');
                let waLocalInput = document.getElementById('edit_whatsapp_local_number');
                let waHiddenInput = document.getElementById('edit_whatsapp_number');

                if (waLocalInput && waCountryInput && waHiddenInput) {
                    let localVal = waLocalInput.value.trim();
                    if (!localVal) {
                        waHiddenInput.value = '';
                    } else {
                        let code = waCountryInput.value.trim() || '+44';
                        let codeDigits = code.replace(/[^0-9]/g, '');
                        let numDigits = localVal.replace(/[^0-9]/g, '');
                        if (codeDigits && numDigits.startsWith(codeDigits)) {
                            numDigits = numDigits.substring(codeDigits.length);
                        }
                        if (numDigits.startsWith('0')) {
                            numDigits = numDigits.replace(/^0+/, '');
                        }
                        waHiddenInput.value = numDigits ? (code + ' ' + numDigits) : '';
                    }
                }

                let destVal = destInput ? destInput.value.trim() : '';
                let waVal = waHiddenInput ? waHiddenInput.value.trim() : '';

                let existingDestError = destInput?.parentNode?.querySelector('.custom-validation-link-error');
                if (existingDestError) existingDestError.remove();

                if (!destVal && !waVal) {
                    isValid = false;
                    if (destInput) destInput.style.borderColor = 'var(--color-error)';
                    if (waLocalInput) waLocalInput.style.borderColor = 'var(--color-error)';
                    let err = document.createElement('div');
                    err.className = 'custom-validation-error custom-validation-link-error';
                    err.style.color = 'var(--color-error)';
                    err.style.fontSize = '0.85rem';
                    err.style.marginTop = '5px';
                    err.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Please provide a Destination Link, a WhatsApp number, or both.';
                    destInput?.parentNode?.appendChild(err);
                } else {
                    if (destInput) destInput.style.borderColor = 'var(--color-input-border)';
                    if (waLocalInput) waLocalInput.style.borderColor = 'var(--color-input-border)';
                }
            }

            return isValid;
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('editVideoPublisher', () => ({
                step: 1,
                mainCategory: '{{ old('category_id', $video->category_id) }}',
                selectedSellerId: '{{ old('seller_id', $video->seller_id) }}',
                isImageCard: {{ $video->isImageCard() ? 'true' : 'false' }},
                
                // Image Card State & Methods
                existingImages: @json($video->getImageItems()),
                newImages: [],
                cardActiveSlide: 0,

                get allImages() {
                    return [...this.existingImages, ...this.newImages];
                },

                get totalCardImagesCount() {
                    return this.allImages.length;
                },

                prevCardSlide() {
                    if (this.allImages.length <= 1) return;
                    this.cardActiveSlide = (this.cardActiveSlide - 1 + this.allImages.length) % this.allImages.length;
                },

                nextCardSlide() {
                    if (this.allImages.length <= 1) return;
                    this.cardActiveSlide = (this.cardActiveSlide + 1) % this.allImages.length;
                },

                removeExistingImage(idx) {
                    if (this.allImages.length <= 1) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Delete',
                            text: 'Image Cards must contain at least 1 image.',
                            confirmButtonColor: '#8b5cf6'
                        });
                        return;
                    }
                    this.existingImages.splice(idx, 1);
                    if (this.cardActiveSlide >= this.allImages.length) {
                        this.cardActiveSlide = Math.max(0, this.allImages.length - 1);
                    }
                },

                removeNewImage(idx) {
                    if (this.allImages.length <= 1) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Delete',
                            text: 'Image Cards must contain at least 1 image.',
                            confirmButtonColor: '#8b5cf6'
                        });
                        return;
                    }
                    this.newImages.splice(idx, 1);
                    this.syncFileInput();
                    if (this.cardActiveSlide >= this.allImages.length) {
                        this.cardActiveSlide = Math.max(0, this.allImages.length - 1);
                    }
                },

                moveExistingUp(idx) {
                    if (idx <= 0) return;
                    const item = this.existingImages.splice(idx, 1)[0];
                    this.existingImages.splice(idx - 1, 0, item);
                    this.cardActiveSlide = idx - 1;
                },

                moveExistingDown(idx) {
                    if (idx >= this.existingImages.length - 1) return;
                    const item = this.existingImages.splice(idx, 1)[0];
                    this.existingImages.splice(idx + 1, 0, item);
                    this.cardActiveSlide = idx + 1;
                },

                handleCardImagesUpload(event) {
                    const files = Array.from(event.target.files || []);
                    if (!files.length) return;

                    const availableSlots = 5 - this.allImages.length;
                    if (availableSlots <= 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Limit Reached',
                            text: 'You can have a maximum of 5 images per card.',
                            confirmButtonColor: '#8b5cf6'
                        });
                        return;
                    }

                    const filesToAdd = files.slice(0, availableSlots);
                    if (files.length > availableSlots) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Image Limit',
                            text: `Only ${availableSlots} more image(s) could be added to stay within the 5-image limit.`,
                            confirmButtonColor: '#8b5cf6'
                        });
                    }

                    filesToAdd.forEach(file => {
                        if (file.size > 5 * 1024 * 1024) {
                            Swal.fire({
                                icon: 'error',
                                title: 'File Too Large',
                                text: `${file.name} exceeds 5MB limit.`,
                                confirmButtonColor: '#8b5cf6'
                            });
                            return;
                        }
                        this.newImages.push({
                            file: file,
                            url: URL.createObjectURL(file),
                            name: file.name,
                            size: (file.size / 1024 / 1024).toFixed(2) + ' MB'
                        });
                    });

                    this.syncFileInput();
                    event.target.value = '';
                },

                syncFileInput() {
                    try {
                        const dt = new DataTransfer();
                        this.newImages.forEach(img => {
                            if (img.file) dt.items.add(img.file);
                        });
                        const input = document.getElementById('new-card-images-input');
                        if (input) {
                            input.files = dt.files;
                        }
                    } catch (e) {
                        console.error('DataTransfer error', e);
                    }
                },
                
                hasReplacementVideo: false,
                currentVideoUrl: '{{ $video->video_url }}',
                videoBlob: null,
                videoDuration: 0,
                isProcessing: false,
                processProgress: 0,
                processedBlob: null,
                
                editorConfig: {
                    trimStart: 0,
                    trimEnd: 0,
                    brightness: 100,
                    contrast: 100,
                    saturation: 100,
                    rotation: 0,
                    volume: 100,
                    muted: false,
                    textOverlay: '',
                    textColor: '#ffffff',
                    textFont: 'Arial',
                    badge: '',
                    cta: ''
                },

                init() {
                    this.$nextTick(() => {
                        if (!this.isImageCard && this.currentVideoUrl) {
                            this.setupVideoPreview(this.currentVideoUrl);
                        }
                    });
                },

                handleFileUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.videoBlob = file;
                        this.hasReplacementVideo = true;
                        // Short delay to let the DOM render the previewVideo element
                        setTimeout(() => {
                            this.setupVideoPreview(URL.createObjectURL(file));
                        }, 100);
                    } else {
                        this.hasReplacementVideo = false;
                        this.videoBlob = null;
                        this.processedBlob = null;
                        if (this.currentVideoUrl) {
                            this.setupVideoPreview(this.currentVideoUrl);
                        } else {
                            const video = this.$refs.previewVideo;
                            if (video) video.src = '';
                        }
                    }
                },

                setupVideoPreview(url) {
                    const video = this.$refs.previewVideo;
                    if (!video) return;
                    
                    const setMetadata = () => {
                        if (video.duration && !isNaN(video.duration) && video.duration !== Infinity) {
                            this.videoDuration = video.duration;
                            this.editorConfig.trimEnd = this.videoDuration;
                            this.editorConfig.trimStart = 0;
                        }
                    };

                    video.onloadedmetadata = setMetadata;
                    
                    video.srcObject = null;
                    video.src = url;
                    video.controls = true;
                    video.loop = true;
                    
                    if (video.readyState >= 1) {
                        setMetadata();
                    }
                    video.ontimeupdate = () => {
                        if (video.currentTime >= this.editorConfig.trimEnd) {
                            video.currentTime = this.editorConfig.trimStart;
                            video.play();
                        }
                    };
                    video.play();
                },

                async handleNextStep() {
                    if (this.isImageCard) {
                        if (this.totalCardImagesCount < 1) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Image Required',
                                text: 'Image Cards must contain at least 1 image.',
                                confirmButtonColor: '#8b5cf6'
                            });
                            return;
                        }
                        if (this.totalCardImagesCount > 5) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Too Many Images',
                                text: 'Image Cards cannot exceed 5 images.',
                                confirmButtonColor: '#8b5cf6'
                            });
                            return;
                        }
                        if (validateStep(1)) {
                            this.step = 2;
                        }
                        return;
                    }

                    // Process if they uploaded a replacement video OR if they edited the current video
                    if (!this.processedBlob) {
                        const hasEdits = this.editorConfig.trimStart > 0 || 
                                         this.editorConfig.trimEnd < this.videoDuration || 
                                         this.editorConfig.brightness !== 100 || 
                                         this.editorConfig.contrast !== 100 || 
                                         this.editorConfig.saturation !== 100 || 
                                         this.editorConfig.rotation !== 0 || 
                                         this.editorConfig.textOverlay || 
                                         this.editorConfig.badge || 
                                         this.editorConfig.cta || 
                                         this.editorConfig.muted || 
                                         this.editorConfig.volume !== 100;
                        
                        if (hasEdits) {
                            await this.processVideoLocally();
                        } else if (this.hasReplacementVideo) {
                            this.processedBlob = this.videoBlob;
                        }
                    }

                    if (validateStep(1)) {
                        this.step = 2;
                    }
                },

                async processVideoLocally() {
                    this.isProcessing = true;
                    this.processProgress = 0;

                    const video = this.$refs.previewVideo;
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth || 720;
                    canvas.height = video.videoHeight || 1280;
                    
                    if (this.editorConfig.rotation % 180 !== 0) {
                        canvas.width = video.videoHeight || 1280;
                        canvas.height = video.videoWidth || 720;
                    }
                    const ctx = canvas.getContext('2d');
                    const stream = canvas.captureStream(30);

                    let audioCtx, source, gainNode, dest;
                    if (!this.editorConfig.muted && video.mozHasAudio !== false && video.webkitAudioDecodedByteCount !== 0) {
                        try {
                            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                            source = audioCtx.createMediaElementSource(video);
                            gainNode = audioCtx.createGain();
                            gainNode.gain.value = this.editorConfig.volume / 100;
                            dest = audioCtx.createMediaStreamDestination();
                            source.connect(gainNode);
                            gainNode.connect(dest);
                            source.connect(audioCtx.destination);
                            dest.stream.getAudioTracks().forEach(track => stream.addTrack(track));
                        } catch (e) {
                            console.warn("Audio processing failed", e);
                        }
                    }

                    const recorder = new MediaRecorder(stream, { mimeType: 'video/webm' });
                    const chunks = [];
                    recorder.ondataavailable = e => { if (e.data.size > 0) chunks.push(e.data) };
                    
                    return new Promise((resolve) => {
                        recorder.onstop = () => {
                            this.processedBlob = new Blob(chunks, { type: 'video/webm' });
                            
                            // Inject the processed blob into the form's file input using DataTransfer
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(new File([this.processedBlob], 'edited_video.webm', { type: 'video/webm' }));
                            document.getElementById('video_file_input').files = dataTransfer.files;

                            this.isProcessing = false;
                            if (audioCtx) { try { audioCtx.close(); } catch(e){} }
                            
                            video.pause();
                            video.controls = true;
                            video.src = URL.createObjectURL(this.processedBlob);
                            resolve();
                        };

                        video.currentTime = this.editorConfig.trimStart;
                        // Mute audio during rendering if Web Audio API is used to prevent echo
                        const originalMuted = video.muted;
                        video.muted = true;
                        
                        video.play().then(() => {
                            recorder.start();
                            
                            const drawFrame = () => {
                                if (video.currentTime >= this.editorConfig.trimEnd || video.ended) {
                                    recorder.stop();
                                    video.muted = originalMuted;
                                    return;
                                }

                                this.processProgress = Math.min(100, Math.round(((video.currentTime - this.editorConfig.trimStart) / (this.editorConfig.trimEnd - this.editorConfig.trimStart)) * 100));

                                ctx.save();
                                ctx.filter = `brightness(${this.editorConfig.brightness}%) contrast(${this.editorConfig.contrast}%) saturate(${this.editorConfig.saturation}%)`;
                                
                                if (this.editorConfig.rotation !== 0) {
                                    ctx.translate(canvas.width / 2, canvas.height / 2);
                                    ctx.rotate(this.editorConfig.rotation * Math.PI / 180);
                                    ctx.drawImage(video, -video.videoWidth / 2, -video.videoHeight / 2, video.videoWidth, video.videoHeight);
                                } else {
                                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                                }
                                ctx.restore();

                                if (this.editorConfig.textOverlay) {
                                    ctx.font = `bold 40px ${this.editorConfig.textFont}`;
                                    ctx.fillStyle = this.editorConfig.textColor;
                                    ctx.textAlign = 'center';
                                    ctx.fillText(this.editorConfig.textOverlay, canvas.width / 2, canvas.height - 100);
                                }
                                
                                if (this.editorConfig.badge) {
                                    ctx.font = 'bold 30px Arial';
                                    ctx.fillStyle = '#ff0000';
                                    ctx.textAlign = 'left';
                                    ctx.fillText('🔥 ' + this.editorConfig.badge, 20, 60);
                                }

                                if (this.editorConfig.cta) {
                                    ctx.fillStyle = 'rgba(59, 130, 246, 0.9)';
                                    ctx.fillRect(canvas.width / 2 - 120, canvas.height - 70, 240, 50);
                                    ctx.font = 'bold 24px Arial';
                                    ctx.fillStyle = '#ffffff';
                                    ctx.textAlign = 'center';
                                    ctx.fillText(this.editorConfig.cta, canvas.width / 2, canvas.height - 35);
                                }

                                requestAnimationFrame(drawFrame);
                            };
                            drawFrame();
                        }).catch(e => {
                            console.error("Video play failed:", e);
                            this.isProcessing = false;
                            resolve();
                        });
                    });
                }
            }));
        });
    </script>

    <!-- Include Axios for Quick Add modals -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        .wizard-progress {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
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

        .progress-step span {
            font-weight: 600;
            color: #94a3b8;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            margin-top: 0;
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

        .progress-step.active span {
            color: var(--color-primary-blue);
        }

        .progress-step.completed .step-circle {
            background: var(--color-success);
        }

        .progress-step.completed span {
            color: var(--color-success);
        }
    </style>
@endsection
