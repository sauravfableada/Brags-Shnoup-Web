@extends('layouts.app')

@section('content')
<style>
    [x-cloak] {
        display: none !important;
    }

    /* Tab Switcher Segmented Control */
    .media-type-tab-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 28px;
    }

    .media-type-segmented-control {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 6px;
        gap: 8px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.04), 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .segmented-tab-btn {
        border: none;
        outline: none;
        background: transparent;
        padding: 10px 24px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 0.95rem;
        color: #64748b;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.22s ease-in-out;
        user-select: none;
    }

    .segmented-tab-btn:hover:not(.active) {
        color: #1e293b;
        background: rgba(255, 255, 255, 0.7);
    }

    .segmented-tab-btn.active.video-tab {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    }

    .segmented-tab-btn.active.image-tab {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.35);
    }

    .segmented-tab-btn .tab-badge {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 12px;
        background: rgba(0, 0, 0, 0.06);
        color: #64748b;
        transition: all 0.2s;
    }

    .segmented-tab-btn.active .tab-badge {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    /* 2-Column Side-by-Side Flex Layout */
    .media-container,
    .image-card-container {
        display: flex !important;
        flex-direction: row !important;
        align-items: stretch !important;
        justify-content: center !important;
        gap: 28px !important;
        max-width: 1200px !important;
        margin: 0 auto !important;
        width: 100% !important;
        padding: 10px 0 !important;
        box-sizing: border-box !important;
    }

    /* Respect Alpine x-show when hidden */
    .media-container[style*="display: none"],
    .image-card-container[style*="display: none"],
    .media-container[hidden],
    .image-card-container[hidden] {
        display: none !important;
    }

    .media-preview-column {
        flex: 0 0 460px !important;
        max-width: 480px !important;
        width: 100% !important;
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        box-sizing: border-box !important;
    }

    .media-controls-column {
        flex: 1 1 540px !important;
        max-width: 620px !important;
        width: 100% !important;
        display: flex;
        flex-direction: column;
        gap: 15px;
        box-sizing: border-box !important;
    }

    /* Responsive adjustment for tablets & mobile */
    @media (max-width: 991px) {
        .media-container,
        .image-card-container {
            flex-direction: column !important;
            align-items: center !important;
        }
        .media-preview-column,
        .media-controls-column {
            flex: 1 1 100% !important;
            max-width: 100% !important;
        }
    }
</style>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Publish a SHNOUP</h1>
        <p>Create and publish your short-form video in just a few steps.</p>
        <p style="color: var(--color-error); font-weight: bold; margin-top: 10px;">Your SHNOUP should be no longer than 30 seconds!</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.videos.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
    </div>
</div>

<div class="card glass-card publish-wizard" x-data="videoPublisher()">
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

        <!-- Step 1: Media -->
    <div x-show="step === 1" class="wizard-step" x-transition>
        <div style="text-align: center; margin-bottom: 28px;">
            <div class="media-type-tab-wrapper">
                <div class="media-type-segmented-control">
                    <button type="button" 
                            class="segmented-tab-btn video-tab" 
                            :class="{ 'active': mediaType === 'video' }"
                            @click="mediaType = 'video'">
                        <i class="fa-solid fa-video"></i>
                        <span>Video</span>
                        <span class="tab-badge">(up to 30s)</span>
                    </button>
                    <button type="button" 
                            class="segmented-tab-btn image-tab" 
                            :class="{ 'active': mediaType === 'image' }"
                            @click="mediaType = 'image'">
                        <i class="fa-solid fa-images"></i>
                        <span>Image Card</span>
                        <span class="tab-badge">(1–5 Images)</span>
                    </button>
                </div>
            </div>

            <template x-if="mediaType === 'video'">
                <div>
                    <h2 style="font-size: 2rem; font-weight: 900; color: #0f172a; margin-bottom: 8px;">Upload or Record Video</h2>
                    <p style="color: #64748b; font-size: 1rem; font-weight: 500;">Upload a video from your device or record a new one, then edit it using the tools on the right.</p>
                </div>
            </template>
            <template x-if="mediaType === 'image'">
                <div>
                    <h2 style="font-size: 2rem; font-weight: 900; color: #0f172a; margin-bottom: 8px;">Create an Image Card</h2>
                    <p style="color: #64748b; font-size: 1rem; font-weight: 500;">Upload 1 to 5 images to showcase your product or brand in a sleek interactive image card.</p>
                </div>
            </template>
        </div>

        <div class="media-container" x-show="mediaType === 'video'" x-cloak>
            <!-- Left: Video Preview with drag & drop -->
            <div class="media-preview-column">
                
                <style>
                    .video-drop-active {
                        outline: 3px dashed #3b82f6;
                        outline-offset: 3px;
                        box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.18), 0 8px 32px rgba(0, 0, 0, 0.35) !important;
                    }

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

                    .trim-slider-new {
                        -webkit-appearance: none;
                        background: transparent;
                        pointer-events: none;
                        width: 100%;
                    }
                    .trim-slider-new::-webkit-slider-runnable-track {
                        -webkit-appearance: none;
                        height: 8px;
                        background: transparent;
                    }
                    .trim-slider-new::-webkit-slider-thumb {
                        -webkit-appearance: none;
                        height: 24px;
                        width: 24px;
                        border-radius: 50%;
                        background: #3b82f6;
                        cursor: pointer;
                        pointer-events: auto;
                        margin-top: -8px;
                        border: 3px solid white;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                    }
                    .trim-slider-new::-moz-range-thumb {
                        height: 24px;
                        width: 24px;
                        border-radius: 50%;
                        background: #3b82f6;
                        cursor: pointer;
                        pointer-events: auto;
                        border: 3px solid white;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                    }
                    
                    .volume-slider-new {
                        -webkit-appearance: none;
                        height: 6px;
                        background: #e2e8f0;
                        border-radius: 3px;
                    }
                    .volume-slider-new::-webkit-slider-thumb {
                        -webkit-appearance: none;
                        height: 20px;
                        width: 20px;
                        border-radius: 50%;
                        background: #3b82f6;
                        cursor: pointer;
                        border: 2px solid white;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                </style>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h4 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                        <div style="background: #3b82f6; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        Video Preview
                    </h4>
                    <label style="border: 1px solid #e2e8f0; background: #f8fafc; color: #3b82f6; border-radius: 8px; padding: 8px 14px; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Replace Video
                        <input type="file" accept="video/mp4,video/x-m4v,video/*" style="display: none;" @change="handleFileUpload">
                    </label>
                </div>

                <div style="background: #f1f5f9; border-radius: 12px; padding: 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1; position: relative; min-height: 500px;">
                    <div
                        style="
                            position: relative;
                            width: 100%;
                            max-width: 280px;
                            aspect-ratio: 9 / 16;
                            background: #000;
                            border-radius: 16px;
                            overflow: hidden;
                            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                            transition: box-shadow 0.2s, outline 0.2s;
                            margin: 0 auto;
                        "
                        :class="isDragging ? 'video-drop-active' : ''"
                        @dragenter.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @dragover.prevent="isDragging = true"
                        @drop.prevent="handleDropUpload($event)">
                        
                        <video id="preview-video" x-ref="previewVideo"
                            class="preview-video-layout"
                            :style="`filter: ${getVideoFilterStyle()}; transform: rotate(${editorConfig.rotation}deg);`"
                            autoplay :muted="editorConfig.muted" playsinline></video>

                        <div x-show="isDragging && !hasRecordedVideo" style="position: absolute; inset: 0; background: rgba(59,130,246,0.18); display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 30; pointer-events: none;">
                            <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2.5rem; color: #3b82f6; margin-bottom: 8px;"></i>
                            <span style="color: #3b82f6; font-weight: 800; font-size: 0.9rem;">Drop to Upload</span>
                        </div>

                        <div x-show="!hasRecordedVideo && !isRecording && !isDragging" style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; pointer-events: none;">
                            <i class="fa-solid fa-film" style="font-size: 2rem; color: rgba(255,255,255,0.2);"></i>
                            <span style="color: rgba(255,255,255,0.4); font-size: 0.85rem; font-weight: 600; text-align: center; padding: 0 20px;">Drag & drop video</span>
                        </div>

                        <div x-show="editorConfig.badge" 
                             @mousedown="startDrag($event, 'badge')"
                             @mousemove.window="onDrag($event, 'badge')"
                             @mouseup.window="stopDrag('badge')"
                             @touchstart="startDrag($event, 'badge')"
                             @touchmove.window="onDrag($event, 'badge')"
                             @touchend.window="stopDrag('badge')"
                             :style="`position: absolute; top: ${dragState.badge.posY}px; left: ${dragState.badge.posX}px; background: rgba(0,0,0,0.6); color: white; padding: 4px 10px; font-weight: 800; font-size: 11px; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.4); backdrop-filter: blur(4px); display: flex; align-items: center; gap: 6px; letter-spacing: 0.5px; border-radius: ${editorConfig.stickerRoundness}px; cursor: move; user-select: none;`">
                            <i class="fa-solid" :class="{'fa-bolt': editorConfig.badge === 'Limited Offer', 'fa-star': editorConfig.badge === 'Best Seller', 'fa-certificate': editorConfig.badge === 'Top Quality', 'fa-fire': editorConfig.badge === 'New Arrival'}" :style="editorConfig.badge === 'Limited Offer' || editorConfig.badge === 'Best Seller' ? 'color: #facc15;' : 'color: #ef4444;'"></i>
                            <span x-text="editorConfig.badge.toUpperCase()"></span>
                        </div>

                        <div x-show="isRecording" style="position: absolute; top: 12px; right: 12px; color: #ef4444; font-weight: 800; animation: pulse 1s infinite; z-index: 10; font-size: 12px; display: flex; align-items: center; gap: 4px; background: rgba(0,0,0,0.55); padding: 4px 8px; border-radius: 6px;">
                            <i class="fa-solid fa-circle" style="font-size: 10px;"></i> REC
                        </div>

                        <div x-show="editorConfig.textOverlay" 
                             @mousedown="startDrag($event, 'text')"
                             @mousemove.window="onDrag($event, 'text')"
                             @mouseup.window="stopDrag('text')"
                             @touchstart="startDrag($event, 'text')"
                             @touchmove.window="onDrag($event, 'text')"
                             @touchend.window="stopDrag('text')"
                             :style="`position: absolute; left: ${dragState.text.posX}px; top: ${dragState.text.posY}px; text-align: center; padding: 12px 18px; font-weight: 800; z-index: 10; max-width: 90%; word-wrap: break-word; line-height: 1.2; box-shadow: 0 4px 15px rgba(0,0,0,0.2); color: ${editorConfig.textColor}; font-family: ${editorConfig.textFont}; font-size: ${editorConfig.textFontSize}px; border-radius: ${editorConfig.textRoundness}px; ${getTextBgStyle()}; cursor: move; user-select: none;`" 
                             x-text="editorConfig.textOverlay"></div>

                        <div x-show="editorConfig.cta" 
                             @mousedown="startDrag($event, 'cta')"
                             @mousemove.window="onDrag($event, 'cta')"
                             @mouseup.window="stopDrag('cta')"
                             @touchstart="startDrag($event, 'cta')"
                             @touchmove.window="onDrag($event, 'cta')"
                             @touchend.window="stopDrag('cta')"
                             :style="`position: absolute; top: ${dragState.cta.posY}px; left: ${dragState.cta.posX}px; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 8px 20px; border-radius: 24px; font-weight: 700; font-size: 14px; z-index: 10; white-space: nowrap; box-shadow: 0 4px 14px rgba(59,130,246,0.5); cursor: move; user-select: none;`" 
                             x-text="editorConfig.cta"></div>
                    </div>
                </div>
            </div>

            <!-- Right: Controls -->
            <div class="media-controls-column media-controls">

                <template x-if="!hasRecordedVideo && !isUploading">
                    <div style="background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 24px;">
                        <div style="text-align: center; color: #64748b; font-size: 0.95rem; font-weight: 600;">
                            Please choose a method to start
                        </div>
                        <button type="button" class="btn" @click="startRecording" x-show="!isRecording"
                            style="display: flex; justify-content: center; align-items: center; gap: 10px; background: #3b82f6; color: white; width: 100%; padding: 12px; border-radius: 10px; font-weight: 700; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(59,130,246,0.3);">
                            <i class="fa-solid fa-camera"></i> Record Video
                        </button>
                        <button type="button" class="btn" @click="stopRecording" x-show="isRecording"
                            style="display: flex; justify-content: center; align-items: center; gap: 10px; background: #ef4444; color: white; width: 100%; padding: 12px; border-radius: 10px; font-weight: 700; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(239,68,68,0.3);">
                            <i class="fa-solid fa-stop"></i> Stop Recording
                        </button>

                        <div style="display: flex; align-items: center; width: 100%; gap: 10px; color: #cbd5e1; font-weight: 600; font-size: 0.85rem;">
                            <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                            OR
                            <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                        </div>

                        <!-- Drag & Drop Upload Zone -->
                        <label
                            for="video-file-input"
                            style="
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                justify-content: center;
                                gap: 12px;
                                border: 2px dashed #cbd5e1;
                                border-radius: 12px;
                                padding: 30px 20px;
                                cursor: pointer;
                                background: #f8fafc;
                                transition: all 0.2s;
                                text-align: center;
                                width: 100%;
                                box-sizing: border-box;
                            "
                            :style="isDragging ? 'border-color: #3b82f6; background: #eff6ff; transform: scale(1.02);' : ''"
                            @dragenter.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @dragover.prevent="isDragging = true"
                            @drop.prevent="handleDropUpload($event)">
                            <div style="
                                width: 56px; height: 56px;
                                background: #eff6ff;
                                border-radius: 50%;
                                display: flex; align-items: center; justify-content: center;
                            ">
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 1.5rem; color: #3b82f6;"></i>
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 0.95rem; color: #1e293b; margin-bottom: 6px;">Drag & drop your video here</div>
                                <div style="font-size: 0.85rem; color: #64748b;">or <span style="color: #3b82f6; font-weight: 700;">browse files</span></div>
                                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 8px;">MP4, MOV, WEBM · Max 20MB</div>
                            </div>
                            <input id="video-file-input" type="file" accept="video/mp4,video/x-m4v,video/*" style="display: none;"
                                @change="handleFileUpload">
                        </label>

                        <div x-show="showError && !hasRecordedVideo" x-transition
                            style="color: #ef4444; font-size: 0.85rem; text-align: center; font-weight: 600; padding-top: 5px;">
                            <i class="fa-solid fa-circle-exclamation"></i> Please record or upload a video before proceeding.
                        </div>
                    </div>
                </template>

                <template x-if="hasRecordedVideo && !isUploading">
                    <div class="video-editor-tools" style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); display: flex; flex-direction: column;">
                        <!-- Header -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
                            <div>
                                <h4 style="margin: 0 0 6px 0; font-size: 1.3rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                                    <div style="background: #eff6ff; color: #3b82f6; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                    </div>
                                    Edit your video
                                </h4>
                                <p style="margin: 0 0 0 46px; font-size: 0.85rem; color: #64748b; font-weight: 500;">Trim, add audio, text, filters and more to make your video perfect.</p>
                            </div>
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 14px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-regular fa-clock" style="color: #64748b;"></i> Duration: <span x-text="videoDuration ? videoDuration.toFixed(1) : '30.0'"></span>s
                            </div>
                        </div>

                        <!-- Tab Navigation -->
                        <div style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100% !important; background: #f8fafc; border-radius: 12px; padding: 6px; margin-bottom: 24px; border: 1px solid #f1f5f9; gap: 4px; box-sizing: border-box; overflow-x: auto;">
                            <div role="button" tabindex="0" @click="activeEditorTab = 'trim'" :style="activeEditorTab === 'trim' ? 'background: #3b82f6 !important; justify-content: center; display: flex; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; width: 100px; height: 50px; border-radius: 15px;' : 'background: transparent !important; color: #475569 !important; display: flex; justify-content: center; width: 100px; height: 50px; border-radius: 15px;'" style="flex: 0 0 auto !important; width: 100px !important; height: 50px !important; min-width: 100px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="fa-solid fa-scissors"></i> Trim</div>
                            </div>
                            <div role="button" tabindex="0" @click="activeEditorTab = 'audio'" :style="activeEditorTab === 'audio' ? 'background: #3b82f6 !important; justify-content: center; display: flex; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; width: 100px; height: 50px; border-radius: 15px;' : 'background: transparent !important; color: #475569 !important; display: flex; justify-content: center; width: 100px; height: 50px; border-radius: 15px;'" style="flex: 0 0 auto !important; width: 100px !important; height: 50px !important; min-width: 100px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="fa-solid fa-music"></i> Audio</div>
                            </div>
                            <div role="button" tabindex="0" @click="activeEditorTab = 'text'" :style="activeEditorTab === 'text' ? 'background: #3b82f6 !important; justify-content: center; display: flex; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; width: 100px; height: 50px; border-radius: 15px;' : 'background: transparent !important; color: #475569 !important; display: flex; justify-content: center; width: 100px; height: 50px; border-radius: 15px;'" style="flex: 0 0 auto !important; width: 100px !important; height: 50px !important; min-width: 100px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="fa-solid fa-t"></i> Text</div>
                            </div>
                            <div role="button" tabindex="0" @click="activeEditorTab = 'filters'" :style="activeEditorTab === 'filters' ? 'background: #3b82f6 !important; justify-content: center; display: flex; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; width: 100px; height: 50px; border-radius: 15px;' : 'background: transparent !important; color: #475569 !important; display: flex; justify-content: center; width: 100px; height: 50px; border-radius: 15px;'" style="flex: 0 0 auto !important; width: 100px !important; height: 50px !important; min-width: 100px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="fa-solid fa-wand-magic-sparkles"></i> Filters</div>
                            </div>
                            <div role="button" tabindex="0" @click="activeEditorTab = 'stickers'" :style="activeEditorTab === 'stickers' ? 'background: #3b82f6 !important; justify-content: center; display: flex; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; width: 100px; height: 50px; border-radius: 15px;' : 'background: transparent !important; color: #475569 !important; display: flex; justify-content: center; width: 100px; height: 50px; border-radius: 15px;'" style="flex: 0 0 auto !important; width: 100px !important; height: 50px !important; min-width: 100px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;"><i class="fa-regular fa-face-smile"></i> Stickers</div>
                            </div>
                        </div>
                        
                        <!-- Tab Contents Area -->
                        <div style="min-height: 380px;">
                            <!-- 1. Trim Tab Content -->
                            <div x-show="activeEditorTab === 'trim'" x-transition>
                                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                        <h5 style="margin: 0; font-size: 1.05rem; font-weight: 800; display: flex; align-items: center; gap: 8px; color: #1e293b;">
                                            <i class="fa-solid fa-scissors" style="color: #3b82f6;"></i> Trim Video
                                        </h5>
                                        <i class="fa-solid fa-rotate-right" style="cursor:pointer; color: #64748b; font-size: 1.1rem;" @click="editorConfig.rotation = (editorConfig.rotation + 90) % 360" title="Rotate Video"></i>
                                    </div>
                                    <p style="margin: 0 0 30px 0; font-size: 0.85rem; color: #64748b; font-weight: 500;">Select the part of your video you want to keep.</p>
                                    
                                    <!-- The Slider -->
                                    <div style="position: relative; padding-top: 10px; margin-bottom: 12px; display: flex; align-items: center; height: 24px;">
                                        <div style="position: absolute; left: 0; right: 0; height: 8px; background: #e2e8f0; border-radius: 4px;"></div>
                                        <div style="position: absolute; height: 8px; background: #3b82f6; border-radius: 4px;" :style="`left: ${(editorConfig.trimStart / videoDuration) * 100}%; right: ${100 - (editorConfig.trimEnd / videoDuration) * 100}%`"></div>
                                        
                                        <input type="range" class="trim-slider-new" min="0" :max="videoDuration" step="0.1" x-model.number="editorConfig.trimStart" style="width: 100%; position: absolute; z-index: 2; outline: none;">
                                        <input type="range" class="trim-slider-new" min="0" :max="videoDuration" step="0.1" x-model.number="editorConfig.trimEnd" style="width: 100%; position: absolute; z-index: 3; outline: none;">
                                    </div>
                                    <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: #64748b; font-weight: 700; margin-bottom: 30px;">
                                        <span>0:0s</span>
                                        <span x-text="videoDuration ? videoDuration.toFixed(1) + 's' : '30.0s'"></span>
                                    </div>
                                    
                                    <div style="display: flex; gap: 20px;">
                                        <div style="flex: 1;">
                                            <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px;">Start Time</label>
                                            <div style="position: relative;">
                                                <input type="number" step="0.1" min="0" :max="editorConfig.trimEnd" x-model.number="editorConfig.trimStart" style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem; font-weight: 600; color: #1e293b; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                                                <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; color: #94a3b8; font-weight: 700;">s</span>
                                            </div>
                                        </div>
                                        <div style="flex: 1;">
                                            <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px;">End Time</label>
                                            <div style="position: relative;">
                                                <input type="number" step="0.1" :min="editorConfig.trimStart" :max="videoDuration" x-model.number="editorConfig.trimEnd" style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem; font-weight: 600; color: #1e293b; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'">
                                                <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; color: #94a3b8; font-weight: 700;">s</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 24px; display: flex; align-items: center; gap: 20px; margin-bottom: 24px;">
                                    <i class="fa-solid" :class="editorConfig.muted ? 'fa-volume-xmark text-error' : 'fa-volume-high'" style="color: #475569; font-size: 1.2rem; cursor: pointer; width: 24px; text-align: center;" @click="editorConfig.muted = !editorConfig.muted"></i>
                                    <span style="font-weight: 800; color: #1e293b; font-size: 1rem; width: 70px;">Volume</span>
                                    <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.volume" style="flex: 1; accent-color: #3b82f6;">
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem; font-weight: 800; color: #1e293b; min-width: 60px; text-align: center;">
                                        <span x-text="editorConfig.volume"></span>%
                                    </div>
                                </div>
                                
                                <button style="border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; padding: 10px 20px; border-radius: 8px; font-size: 0.9rem; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'" @click="editorConfig.trimStart = 0; editorConfig.trimEnd = videoDuration; editorConfig.volume = 100;">
                                    <i class="fa-solid fa-arrow-rotate-left"></i> Reset
                                </button>
                            </div>

                            <!-- 2. Audio Tab -->
                            <div x-show="activeEditorTab === 'audio'" x-transition>
                                <h4 style="font-size: 1rem; margin-bottom: 20px; font-weight: bold; color: #1e293b; display: flex; justify-content: space-between; align-items: center;">
                                    Audio Mix & Volumes
                                    <button class="btn btn-warning" style="padding: 6px 14px; font-size: 0.8rem; border-radius: 8px; font-weight: 700;"><i class="fa-solid fa-play"></i> Preview Mix</button>
                                </h4>
                                
                                <div style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 25px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span style="display: flex; align-items: center; gap: 10px; width: 120px; font-size: 0.85rem; font-weight: 600; color: #475569;"><i class="fa-solid fa-video"></i> Video Sound</span>
                                        <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.volume" style="flex: 1; margin: 0 15px; accent-color: #f59e0b;">
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b; width: 40px; text-align: right;" x-text="editorConfig.volume + '%'"></span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span style="display: flex; align-items: center; gap: 10px; width: 120px; font-size: 0.85rem; font-weight: 600; color: #475569;"><i class="fa-solid fa-music"></i> Music</span>
                                        <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.musicVolume" style="flex: 1; margin: 0 15px; accent-color: #10b981;">
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b; width: 40px; text-align: right;" x-text="editorConfig.musicVolume + '%'"></span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <span style="display: flex; align-items: center; gap: 10px; width: 120px; font-size: 0.85rem; font-weight: 600; color: #475569;"><i class="fa-solid fa-microphone"></i> Voiceover</span>
                                        <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.voiceoverVolume" style="flex: 1; margin: 0 15px; accent-color: #3b82f6;">
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b; width: 40px; text-align: right;" x-text="editorConfig.voiceoverVolume + '%'"></span>
                                    </div>
                                </div>
                                
                                <div x-data="{ activeAudioSubTab: 'upload' }">
                                    <div style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100% !important; background: #f8fafc; border-radius: 12px; padding: 6px; margin-bottom: 24px; border: 1px solid #f1f5f9; gap: 4px; box-sizing: border-box; overflow-x: auto;">
                                        <div role="button" tabindex="0" @click="activeAudioSubTab = 'upload'" :style="activeAudioSubTab === 'upload' ? 'background: #3b82f6 !important; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;' : 'background: transparent !important; color: #475569 !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;'" style="flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                <i class="fa-solid fa-check" x-show="activeAudioSubTab === 'upload'"></i> Upload Audio
                                            </div>
                                        </div>
                                        <div role="button" tabindex="0" @click="activeAudioSubTab = 'royalty'" :style="activeAudioSubTab === 'royalty' ? 'background: #3b82f6 !important; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;' : 'background: transparent !important; color: #475569 !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;'" style="flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                <i class="fa-solid fa-check" x-show="activeAudioSubTab === 'royalty'" style="display: none;"></i> Royalty-Free
                                            </div>
                                        </div>
                                        <div role="button" tabindex="0" @click="activeAudioSubTab = 'voiceover'" :style="activeAudioSubTab === 'voiceover' ? 'background: #3b82f6 !important; color: white !important; box-shadow: 0 2px 8px rgba(59,130,246,0.3) !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;' : 'background: transparent !important; color: #475569 !important; flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; outline: none !important;'" style="flex: 1 1 0% !important; min-width: 120px !important; height: 50px !important; border: 0 !important; border-radius: 15px !important; padding: 0 !important; margin: 0 !important; font-size: 0.85rem; font-weight: 700; cursor: pointer; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px; transition: all 0.2s; outline: none !important;">
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                <i class="fa-solid fa-check" x-show="activeAudioSubTab === 'voiceover'" style="display: none;"></i> Voiceover
                                            </div>
                                        </div>
                                    </div>

                                    <div x-show="activeAudioSubTab === 'upload'" style="border: 2px dashed #e2e8f0; border-radius: 12px; padding: 24px; text-align: center; background: #f8fafc;">
                                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px; font-weight: 800; margin-bottom: 10px; color: #3b82f6; font-size: 1.05rem;">
                                            <i class="fa-solid fa-file-arrow-up"></i> Upload Audio File
                                        </div>
                                        <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 16px; font-weight: 500;">Must own full usage rights before uploading custom audio.</p>
                                        <label style="background: #3b82f6; color: white; border: none; border-radius: 8px; padding: 10px 24px; font-size: 0.9rem; font-weight: 700; cursor: pointer; display: inline-block;">
                                            <i class="fa-regular fa-folder-open"></i> Choose File
                                            <input type="file" accept="audio/*" style="display: none;" @change="editorConfig.audioFile = $event.target.files[0]">
                                        </label>
                                    </div>

                                    <div x-show="activeAudioSubTab === 'royalty'" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px;"
                                         x-data="{ 
                                             searchQuery: '',
                                             selectedTrack: null,
                                             playingTrack: null,
                                             tracks: [
                                                 { id: 1, name: 'Upbeat Corporate', duration: '2:15', category: 'Upbeat' },
                                                 { id: 2, name: 'Ambient Chillout', duration: '3:40', category: 'Chill' },
                                                 { id: 3, name: 'Energetic Pop', duration: '1:50', category: 'Pop' },
                                                 { id: 4, name: 'Acoustic Folk', duration: '2:25', category: 'Acoustic' },
                                                 { id: 5, name: 'Hip Hop Beat', duration: '2:10', category: 'Hip Hop' },
                                                 { id: 6, name: 'Cinematic Epic', duration: '1:35', category: 'Cinematic' },
                                                 { id: 7, name: 'Lofi Study', duration: '2:45', category: 'Lofi' }
                                             ]
                                         }">
                                        
                                        <div style="position: relative; margin-bottom: 12px;">
                                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                                            <input type="text" x-model="searchQuery" placeholder="Search music library..." style="width: 100%; padding: 10px 10px 10px 35px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.85rem; outline: none; background: white; color: #1e293b;">
                                        </div>
                                        
                                        <div style="max-height: 250px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; padding-right: 5px;" class="custom-scrollbar">
                                            <template x-for="track in tracks.filter(t => t.name.toLowerCase().includes(searchQuery.toLowerCase()) || t.category.toLowerCase().includes(searchQuery.toLowerCase()))" :key="track.id">
                                                <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                                     :style="selectedTrack === track.id ? 'border-color: #3b82f6; box-shadow: 0 2px 8px rgba(59,130,246,0.15);' : ''"
                                                     @click="selectedTrack = track.id; editorConfig.audioFile = 'library:' + track.id">
                                                    <div style="display: flex; align-items: center; gap: 12px;">
                                                        <div style="width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                                                             :style="playingTrack === track.id ? 'background: #3b82f6; color: white;' : 'background: #eff6ff; color: #3b82f6;'"
                                                             @click.stop="playingTrack = playingTrack === track.id ? null : track.id">
                                                            <i class="fa-solid" :class="playingTrack === track.id ? 'fa-pause' : 'fa-play'" style="font-size: 0.8rem;"></i>
                                                        </div>
                                                        <div>
                                                            <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;" x-text="track.name"></div>
                                                            <div style="font-size: 0.75rem; color: #64748b;" x-text="track.category"></div>
                                                        </div>
                                                    </div>
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <span style="font-size: 0.75rem; font-weight: 600; color: #94a3b8;" x-text="track.duration"></span>
                                                        <i class="fa-solid fa-circle-check" x-show="selectedTrack === track.id" style="color: #3b82f6; font-size: 1rem;"></i>
                                                    </div>
                                                </div>
                                            </template>
                                            
                                            <div x-show="tracks.filter(t => t.name.toLowerCase().includes(searchQuery.toLowerCase()) || t.category.toLowerCase().includes(searchQuery.toLowerCase())).length === 0" style="text-align: center; padding: 20px; color: #94a3b8; font-size: 0.85rem;">
                                                <i class="fa-solid fa-music" style="font-size: 2rem; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                                                No tracks match your search.
                                            </div>
                                        </div>
                                    </div>

                                    <div x-show="activeAudioSubTab === 'voiceover'" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; text-align: center;">
                                        <div style="width: 60px; height: 60px; border-radius: 50%; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 15px auto; cursor: pointer; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);">
                                            <i class="fa-solid fa-microphone"></i>
                                        </div>
                                        <h5 style="font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Record Voiceover</h5>
                                        <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 0;">Click the microphone to start recording over your video.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Text Tab -->
                            <div x-show="activeEditorTab === 'text'" x-transition>
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
                                    <input type="text" x-model="editorConfig.textOverlay" placeholder="Type text overlay (drag to move)..." style="width: 100%; background: transparent; border: none; color: #1e293b; font-size: 1.1rem; font-weight: 600; outline: none;">
                                </div>
                                
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: #475569;">Text Font Size</span>
                                    <span style="font-size: 0.85rem; font-weight: 800; color: #3b82f6;" x-text="editorConfig.textFontSize + ' px'"></span>
                                </div>
                                <input type="range" class="volume-slider-new" min="10" max="72" step="1" x-model="editorConfig.textFontSize" style="width: 100%; margin-bottom: 24px; accent-color: #3b82f6;">

                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: #475569;">Text Box Roundness</span>
                                    <span style="font-size: 0.85rem; font-weight: 800; color: #3b82f6;" x-text="editorConfig.textRoundness + ' px'"></span>
                                </div>
                                <input type="range" class="volume-slider-new" min="0" max="50" step="1" x-model="editorConfig.textRoundness" style="width: 100%; margin-bottom: 30px; accent-color: #3b82f6;">

                                <div style="margin-bottom: 24px;">
                                    <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 12px;">Text Color</span>
                                    <div style="display: flex; gap: 12px; overflow-x: auto; padding-bottom: 5px;">
                                        <template x-for="color in ['#ffffff', '#facc15', '#f97316', '#ef4444', '#ec4899', '#a855f7', '#06b6d4', '#84cc16', '#000000']">
                                            <div @click="editorConfig.textColor = color" :style="`background: ${color}; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; border: 2px solid ${editorConfig.textColor === color ? '#3b82f6' : '#e2e8f0'}; box-shadow: 0 0 0 2px ${color === '#000000' || color === '#ffffff' ? 'rgba(0,0,0,0.1)' : 'transparent'} inset; flex-shrink: 0;`"></div>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 12px;">Background Highlight</span>
                                    <div style="display: flex; gap: 12px; overflow-x: auto; padding-bottom: 5px;">
                                        <div role="button" tabindex="0" :style="editorConfig.textBgHighlight === 'dark-blur' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.textBgHighlight = 'dark-blur'">Dark Blur</div>
                                        <div role="button" tabindex="0" :style="editorConfig.textBgHighlight === 'none' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.textBgHighlight = 'none'">None</div>
                                        <div role="button" tabindex="0" :style="editorConfig.textBgHighlight === 'solid-black' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.textBgHighlight = 'solid-black'">Solid Black</div>
                                        <div role="button" tabindex="0" :style="editorConfig.textBgHighlight === 'solid-white' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 18px !important; font-size: 0.85rem !important; font-weight: 600 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.textBgHighlight = 'solid-white'">Solid White</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Filters Tab -->
                            <div x-show="activeEditorTab === 'filters'" x-transition>
                                <span style="font-size: 0.9rem; font-weight: 800; color: #1e293b; display: block; margin-bottom: 16px;">Visual Filters</span>
                                <div style="display: flex; gap: 12px; overflow-x: auto; padding-bottom: 10px;">
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'none' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'none'">None</div>
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'grayscale' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'grayscale'">Grayscale</div>
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'sepia' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'sepia'">Sepia</div>
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'vintage' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'vintage'">Vintage</div>
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'cool' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'cool'">Cool</div>
                                    <div role="button" tabindex="0" :style="editorConfig.filter === 'high-contrast' ? 'background: #3b82f6 !important; color: white !important; border: 1px solid #3b82f6 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 8px 20px !important; font-size: 0.85rem !important; font-weight: 700 !important; flex-shrink: 0 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.filter = 'high-contrast'">High Contrast</div>
                                </div>

                                <div style="margin-top: 30px; border: 1px solid #e2e8f0; padding: 20px; border-radius: 12px; background: #f8fafc;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                        <label style="font-size: 0.85rem; font-weight: 700; color: #475569;"><i class="fa-solid fa-sun"></i> Brightness</label>
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #3b82f6;" x-text="editorConfig.brightness + '%'"></span>
                                    </div>
                                    <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.brightness" style="width: 100%; margin-bottom: 24px; accent-color: #3b82f6;">
                                    
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                        <label style="font-size: 0.85rem; font-weight: 700; color: #475569;"><i class="fa-solid fa-circle-half-stroke"></i> Contrast</label>
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #3b82f6;" x-text="editorConfig.contrast + '%'"></span>
                                    </div>
                                    <input type="range" class="volume-slider-new" min="0" max="200" step="5" x-model="editorConfig.contrast" style="width: 100%; margin-bottom: 5px; accent-color: #3b82f6;">
                                </div>
                            </div>

                            <!-- 5. Stickers Tab -->
                            <div x-show="activeEditorTab === 'stickers'" x-transition>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: #475569;">Sticker Roundness</span>
                                    <span style="font-size: 0.85rem; font-weight: 800; color: #3b82f6;" x-text="editorConfig.stickerRoundness + ' px'"></span>
                                </div>
                                <input type="range" class="volume-slider-new" min="0" max="50" step="1" x-model="editorConfig.stickerRoundness" style="width: 100%; margin-bottom: 30px; accent-color: #3b82f6;">

                                <span style="font-size: 0.9rem; font-weight: 800; color: #1e293b; display: block; margin-bottom: 16px;">Business Stickers (Tap to toggle)</span>
                                <div style="display: flex; flex-wrap: wrap; gap: 12px; padding-bottom: 10px;">
                                    <div role="button" tabindex="0" :style="editorConfig.badge === 'Limited Offer' ? 'background: #3b82f6 !important; border: 1px solid #3b82f6 !important; color: white !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.badge = editorConfig.badge === 'Limited Offer' ? '' : 'Limited Offer'"><i class="fa-solid fa-bolt" :style="editorConfig.badge === 'Limited Offer' ? 'color: #facc15;' : 'color: #facc15;'" style="margin-right: 6px;"></i> LIMITED OFFER</div>
                                    <div role="button" tabindex="0" :style="editorConfig.badge === 'Best Seller' ? 'background: #3b82f6 !important; border: 1px solid #3b82f6 !important; color: white !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.badge = editorConfig.badge === 'Best Seller' ? '' : 'Best Seller'"><i class="fa-solid fa-star" :style="editorConfig.badge === 'Best Seller' ? 'color: #facc15;' : 'color: #facc15;'" style="margin-right: 6px;"></i> BEST SELLER</div>
                                    <div role="button" tabindex="0" :style="editorConfig.badge === 'Top Quality' ? 'background: #3b82f6 !important; border: 1px solid #3b82f6 !important; color: white !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.badge = editorConfig.badge === 'Top Quality' ? '' : 'Top Quality'"><i class="fa-solid fa-certificate" :style="editorConfig.badge === 'Top Quality' ? 'color: white;' : 'color: #ef4444;'" style="margin-right: 6px;"></i> TOP QUALITY</div>
                                    <div role="button" tabindex="0" :style="editorConfig.badge === 'New Arrival' ? 'background: #3b82f6 !important; border: 1px solid #3b82f6 !important; color: white !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;' : 'background: #f8fafc !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; border-radius: 20px !important; padding: 10px 18px !important; font-size: 0.85rem !important; font-weight: 700 !important; cursor: pointer !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;'" @click="editorConfig.badge = editorConfig.badge === 'New Arrival' ? '' : 'New Arrival'"><i class="fa-solid fa-fire" :style="editorConfig.badge === 'New Arrival' ? 'color: white;' : 'color: #ef4444;'" style="margin-right: 6px;"></i> NEW ARRIVAL</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                
                <template x-if="isUploading">
                    <div style="background: white; border-radius: 16px; padding: 60px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        <i class="fa-solid fa-spinner fa-spin"
                            style="font-size: 3rem; color: #3b82f6; margin-bottom: 20px;"></i>
                        <h3 style="margin: 0 0 10px 0; font-size: 1.4rem; color: #0f172a; font-weight: 800;">Uploading to Server...</h3>
                        <div style="font-size: 1.8rem; font-weight: 900; color: #3b82f6;"><span x-text="uploadProgress"></span>%</div>
                    </div>
                </template>

                <template x-if="isProcessing">
                    <div style="background: #eff6ff; border: 2px solid #bfdbfe; border-radius: 16px; padding: 60px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        <i class="fa-solid fa-gears fa-spin"
                            style="font-size: 3rem; color: #3b82f6; margin-bottom: 20px;"></i>
                        <h3 style="margin: 0 0 10px 0; font-size: 1.4rem; color: #1e3a8a; font-weight: 800;">Processing Video... <span x-text="processProgress"></span>%</h3>
                        <p style="font-size: 0.95rem; color: #3b82f6; font-weight: 500; text-align: center; margin-bottom: 5px;">Applying filters and rendering overlays.</p>
                        <p style="font-size: 0.8rem; color: #ef4444; font-weight: 700; text-align: center; animation: pulse 2s infinite;"><i class="fa-solid fa-triangle-exclamation"></i> Please keep this tab active and open until processing finishes.</p>
                        <div style="width: 100%; max-width: 300px; background: white; height: 10px; border-radius: 5px; margin-top: 20px; overflow: hidden; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
                            <div style="height: 100%; background: #3b82f6; transition: width 0.1s; border-radius: 5px;" :style="`width: ${processProgress}%`"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Image Card Container (shown when mediaType === 'image') -->
        <div class="image-card-container" x-show="mediaType === 'image'" x-cloak>
            
            <!-- Left: 9:16 Interactive Card Preview -->
            <div class="media-preview-column">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h4 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                        <div style="background: #8b5cf6; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <i class="fa-solid fa-images"></i>
                        </div>
                        Card Preview
                    </h4>
                    <span style="font-size: 0.85rem; color: #8b5cf6; font-weight: 700;" x-text="cardImages.length + ' / 5 images'"></span>
                </div>

                <div style="background: #f1f5f9; border-radius: 12px; padding: 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1; position: relative; min-height: 500px;">
                    <div style="position: relative; width: 100%; max-width: 280px; aspect-ratio: 9 / 16; background: #0b0f19; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2); margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                        
                        <!-- Empty placeholder -->
                        <template x-if="cardImages.length === 0">
                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 20px; text-align: center; color: rgba(255,255,255,0.4);">
                                <i class="fa-solid fa-images" style="font-size: 2.5rem; opacity: 0.5;"></i>
                                <span style="font-size: 0.88rem; font-weight: 600;">No images uploaded yet</span>
                                <span style="font-size: 0.75rem; color: rgba(255,255,255,0.3);">Upload 1 to 5 images to preview card</span>
                            </div>
                        </template>

                        <!-- Active Image Display -->
                        <template x-if="cardImages.length > 0">
                            <div style="position: absolute; inset: 0; width: 100%; height: 100%;">
                                <img :src="cardImages[cardActiveSlide]?.url" style="width: 100%; height: 100%; object-fit: contain;">

                                <!-- Format Pill (Top Left) -->
                                <div style="position: absolute; top: 12px; left: 12px; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); color: #c084fc; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 5px; z-index: 10; border: 1px solid rgba(168, 85, 247, 0.3);">
                                    <i class="fa-solid fa-images"></i> Image Card
                                </div>

                                <!-- Counter Pill (Top Right, e.g. 1/5) -->
                                <div style="position: absolute; top: 12px; right: 12px; background: rgba(0, 0, 0, 0.65); backdrop-filter: blur(4px); color: #fff; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.5px; z-index: 10;">
                                    <span x-text="cardActiveSlide + 1"></span> / <span x-text="cardImages.length"></span>
                                </div>

                                <!-- Arrows (Only when > 1 image as required) -->
                                <template x-if="cardImages.length > 1">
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

            <!-- Right: Upload and manage images -->
            <div class="media-controls-column media-controls">
                <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); display: flex; flex-direction: column; gap: 20px;">
                    <div>
                        <h4 style="margin: 0 0 6px 0; font-size: 1.15rem; font-weight: 800; color: #1e293b;">Upload Images</h4>
                        <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Upload between 1 and 5 images (JPEG, PNG, WebP, max 5MB each). The first image will be used as the thumbnail.</p>
                    </div>

                    <!-- Upload Input Area -->
                    <label style="border: 2px dashed #cbd5e1; border-radius: 12px; padding: 25px; cursor: pointer; background: #f8fafc; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; transition: all 0.2s;"
                           onmouseover="this.style.borderColor='#8b5cf6'; this.style.background='#fcfaff';"
                           onmouseout="this.style.borderColor='#cbd5e1'; this.style.background='#f8fafc';">
                        <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(139, 92, 246, 0.1); color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div style="text-align: center;">
                            <span style="font-weight: 700; color: #1e293b; display: block;">Click to choose images</span>
                            <span style="font-size: 0.8rem; color: #64748b;">Select 1 to 5 images (Hold Ctrl/Cmd to select multiple)</span>
                        </div>
                        <input type="file" multiple accept="image/jpeg,image/png,image/webp" style="display: none;" @change="handleCardImagesUpload">
                    </label>

                    <!-- Image List -->
                    <template x-if="cardImages.length > 0">
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <span style="font-size: 0.82rem; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px;">Attached Images (<span x-text="cardImages.length"></span>/5)</span>
                            <template x-for="(img, idx) in cardImages" :key="idx">
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; border-radius: 6px; overflow: hidden; background: #000; flex-shrink: 0;">
                                            <img :src="img.url" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; font-size: 0.88rem; color: #1e293b;" x-text="'Image ' + (idx + 1) + (idx === 0 ? ' (Thumbnail)' : '')"></div>
                                            <div style="font-size: 0.75rem; color: #64748b;" x-text="img.file ? (img.file.size / 1024 / 1024).toFixed(2) + ' MB' : ''"></div>
                                        </div>
                                    </div>
                                    <button type="button" @click="removeCardImage(idx)" 
                                            style="border: none; background: rgba(239, 68, 68, 0.1); color: #ef4444; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                            title="Remove Image">
                                        <i class="fa-solid fa-trash-can" style="font-size: 0.85rem;"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="wizard-actions" style="margin-top: 40px; display: flex; justify-content: flex-end; align-items: center; max-width: 1200px; margin-left: auto; margin-right: auto;">
            <button type="button" 
                style="background: #3b82f6; color: white; border: none; border-radius: 10px; padding: 12px 28px; font-size: 1rem; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; cursor: pointer; box-shadow: 0 4px 14px rgba(59,130,246,0.4); transition: all 0.2s;" 
                :disabled="isProcessing || isUploading"
                @click="handleNextStep()">
                <template x-if="isProcessing || isUploading">
                    <span><i class="fa-solid fa-spinner fa-spin"></i> Processing...</span>
                </template>
                <template x-if="!isProcessing && !isUploading && mediaType === 'video' && hasRecordedVideo && !videoUrl">
                    <span>Process & Upload <i class="fa-solid fa-wand-magic-sparkles"></i></span>
                </template>
                <template x-if="!isProcessing && !isUploading && !(mediaType === 'video' && hasRecordedVideo && !videoUrl)">
                    <span>Next Step <i class="fa-solid fa-arrow-right"></i></span>
                </template>
            </button>
            <div x-show="showError && mediaType === 'video' && !videoUrl && !hasRecordedVideo" x-transition x-cloak
                style="color: #ef4444; font-size: 0.9rem; font-weight: 600; margin-left: 20px; display: flex; align-items: center;">
                <i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> Please record or upload a video.
            </div>
            <div x-show="showError && mediaType === 'image' && cardImages.length === 0" x-transition x-cloak
                style="color: #ef4444; font-size: 0.9rem; font-weight: 600; margin-left: 20px; display: flex; align-items: center;">
                <i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> Please upload 1 to 5 images.
            </div>
        </div>
    </div>

<!-- Step 2: Information -->
<div x-show="step === 2" class="wizard-step" x-transition style="display: none;">
    <h3 style="margin-bottom: 20px; text-align: center;"><span x-text="mediaType === 'image' ? 'Image Card Details' : 'Video Details'"></span></h3>

    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label>
                Item Reference
                <span style="color:red">*</span>
            </label>

            <input type="text" x-model="formData.item_reference" class="form-input" placeholder="Item Reference"
                :style="showStep2Error && !formData.item_reference ? 'border-color: var(--color-error);' : ''">
            <div x-show="showStep2Error && !formData.item_reference" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Item Reference is required.
            </div>
        </div>
        @if (auth()->user()->role === 'administrator' && isset($sellers))
        <div class="form-group" x-data="{
                            open: false,
                            search: '',
                            sellers: {{ json_encode($sellers->map(function($s) { return ['id' => $s->id, 'name' => $s->name, 'email' => $s->email]; })) }},
                            get filteredSellers() {
                                if (this.search === '') return this.sellers;
                                return this.sellers.filter(s => (s.name + ' ' + s.email).toLowerCase().includes(this.search.toLowerCase()));
                            },
                            get selectedSellerText() {
                                const selected = this.sellers.find(s => s.id == formData.seller_id);
                                return selected ? selected.name + ' (' + selected.email + ')' : 'Select a Seller';
                            }
                        }">
            <label>Associated Seller <span style="color:red">*</span></label>

            <div style="position: relative; width: 100%;" @click.away="open = false">
                <div class="form-input"
                    style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: #fff;"
                    @click="open = !open"
                    :style="showStep2Error && !formData.seller_id ? 'border-color: var(--color-error);' : ''">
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

                        .custom-select-item:hover {
                            background-color: #f8fafc;
                        }

                        .custom-select-item.is-selected {
                            background-color: #eff6ff;
                        }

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

                        .custom-select-clear:hover {
                            background-color: #fef2f2;
                        }
                    </style>

                    <div style="padding: 6px 12px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                        <div style="position: relative; display: flex; align-items: center;">
                            <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                            <input type="text" x-model="search" class="form-input" placeholder="Search sellers..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 0.9rem; box-sizing: border-box; height: 34px;" @keydown.enter.prevent="">
                        </div>
                    </div>

                    <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: #ffffff; box-sizing: border-box;">
                        <li @click="if (formData.seller_id !== '') { formData.brand_id = ''; } formData.seller_id = ''; open = false; search = ''"
                            class="custom-select-clear">
                            <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                            <span style="font-weight: 500;">Clear Selection</span>
                        </li>

                        <template x-for="seller in filteredSellers" :key="seller.id">
                            <li @click="if (formData.seller_id !== seller.id) { formData.brand_id = ''; } formData.seller_id = seller.id; open = false; search = ''"
                                class="custom-select-item"
                                :class="formData.seller_id === seller.id ? 'is-selected' : ''">
                                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <span x-text="seller.name" style="font-weight: 600; font-size: 0.95rem; color: #1e293b;"></span>
                                    <i x-show="formData.seller_id === seller.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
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

            <div x-show="showStep2Error && !formData.seller_id" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Seller is required.
            </div>
        </div>
        @endif

        <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    get brands() {
                        @if(auth()->user()->role === 'administrator')
                            if (!formData.seller_id) {
                                return [];
                            }
                            return allBrands.filter(b => b.seller_id == formData.seller_id);
                        @else
                            return allBrands;
                        @endif
                    },
                    get filteredBrands() {
                        return this.search === '' ? this.brands : this.brands.filter(b => b.name.toLowerCase().includes(this.search.toLowerCase()));
                    },
                    get selectedBrandText() {
                        if (!formData.brand_id) return 'Select a Brand';
                        const b = allBrands.find(x => x.id == formData.brand_id);
                        return b ? b.name : 'Select a Brand';
                    }
                }">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                <label style="margin-bottom: 0;">Approved Brand <span style="color:red">*</span></label>
                <button type="button" @click="showQuickAddBrandModal = true" style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--color-primary-blue); color: #fff; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: transform 0.2s;" title="Add New Brand" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
            <div style="position: relative; width: 100%;" @click.away="open = false">
                <div class="form-select"
                    style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; height: auto;"
                    @click="open = !open"
                    :style="showStep2Error && !formData.brand_id ? 'border-color: var(--color-error);' : ''">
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

                        .custom-select-item:hover {
                            background-color: rgba(0, 0, 0, 0.05);
                        }

                        .custom-select-item.is-selected {
                            background-color: rgba(59, 130, 246, 0.1);
                        }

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

                        .custom-select-clear:hover {
                            background-color: #fef2f2;
                        }
                    </style>

                    <div style="padding: 6px 12px; border-bottom: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                        <div style="position: relative; display: flex; align-items: center;">
                            <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                            <input type="text" x-model="search" class="form-input" placeholder="Search brands..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                        </div>
                    </div>

                    <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                        <li @click="formData.brand_id = ''; open = false; search = ''"
                            class="custom-select-clear">
                            <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                            <span style="font-weight: 500;">Clear Selection</span>
                        </li>

                        <template x-for="brand in filteredBrands" :key="brand.id">
                            <li @click="formData.brand_id = brand.id; open = false; search = ''"
                                class="custom-select-item"
                                :class="formData.brand_id == brand.id ? 'is-selected' : ''">
                                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <span x-html="brand.name" style="font-weight: 600; font-size: 0.95rem;"></span>
                                    <i x-show="formData.brand_id == brand.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                </div>
                            </li>
                        </template>

                        <li x-show="@if(auth()->user()->role === 'administrator') !formData.seller_id @else false @endif" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                            <i class="fa-solid fa-hand-pointer" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                            Please select an Associated Seller first
                        </li>

                        <li x-show="@if(auth()->user()->role === 'administrator') formData.seller_id && filteredBrands.length === 0 @else filteredBrands.length === 0 @endif" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                            <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                            No approved brands found
                        </li>
                    </ul>
                </div>
            </div>
            <div x-show="showStep2Error && !formData.brand_id" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Brand selection is required.
            </div>
        </div>

        <div class="form-group">
            <label>User Destination Link (Website)</label>
            <input type="url" x-model="formData.destination_link" class="form-input"
                placeholder="https://yourstore.com/product"
                :style="destinationLinkError ? 'border-color: var(--color-error);' : ''">
            <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                Web store or product page URL where buyers can view or purchase this item.
            </small>
            <div x-show="destinationLinkError" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="destinationLinkErrorMsg || 'Please enter a valid website URL.'"></span>
            </div>
        </div>

        <div class="form-group">
            <label>WhatsApp Number (Optional)</label>
            <div style="display: flex; gap: 8px; align-items: stretch;">
                <div style="width: 145px; min-width: 120px; flex-shrink: 0;">
                    <select x-model="formData.whatsapp_country_code" @change="syncWhatsAppNumber()" class="form-input"
                        style="height: 100%; font-weight: 500; cursor: pointer; padding-left: 10px; padding-right: 10px;"
                        :style="whatsappNumberError ? 'border-color: var(--color-error);' : ''">
                        @include('partials.country-phone-options', ['selected' => '+44'])
                    </select>
                </div>
                <div style="flex: 1; position: relative; min-width: 0;">
                    <input type="tel" x-model="formData.whatsapp_local_number" @input="syncWhatsAppNumber()" class="form-input"
                        placeholder="7123 456789" style="padding-left: 42px; width: 100%;"
                        :style="whatsappNumberError ? 'border-color: var(--color-error);' : ''">
                </div>
            </div>
            <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> Select country code (e.g. UK +44) and enter number. In the basket, buyers can swipe right to message you directly.
            </small>
            <div x-show="whatsappNumberError" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="whatsappNumberErrorMsg || 'Please enter a valid WhatsApp number.'"></span>
            </div>
        </div>
        <div class="form-group">
            <label>Brag Tag (e.g. BR000175)</label>
            <input type="text" x-model="formData.brags_tag" class="form-input"
                placeholder="e.g. BR000175">
            <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                <i class="fa-solid fa-tag" style="color: var(--color-primary-blue);"></i> If available on Brags, enter Tag to generate product URL.
            </small>
        </div>
        <div class="form-group">
            <label>Amazon ASIN (Optional)</label>
            <input type="text" x-model="formData.amazon_asin" class="form-input"
                placeholder="e.g. B0H4RXG13H">
            <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">
                <i class="fa-brands fa-amazon" style="color: #ff9900;"></i> If this product is available on Amazon UK, enter the Amazon ASIN.
            </small>
        </div>
        <div class="form-group">
            <label>Product Reviews Link</label>

            <input type="url" x-model="formData.product_reviews_link" class="form-input"
                placeholder="https://example.com/reviews"
                :style="productReviewsLinkError ? 'border-color: var(--color-error);' : ''">
            <div x-show="productReviewsLinkError" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Please enter a valid web URL (e.g. https://example.com/reviews).
            </div>
        </div>
        <div class="form-group" style="display: none;">
            <label>Currency</label>
            <input type="hidden" x-model="formData.currency" value="GBP">
        </div>
        <div class="form-group">
            <label>Price (£)</label>
            <input type="number" step="0.01" x-model="formData.price" class="form-input"
                placeholder="0.00">
        </div>

        <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    get filteredCoupons() {
                        return this.search === '' ? allCoupons : allCoupons.filter(c => 
                            c.code.toLowerCase().includes(this.search.toLowerCase()) ||
                            (c.description && c.description.toLowerCase().includes(this.search.toLowerCase()))
                        );
                    },
                    get selectedCouponText() {
                        if (!formData.shnoupon_code) return 'Select a Coupon';
                        const c = allCoupons.find(x => x.code === formData.shnoupon_code);
                        return c ? c.code + (c.description ? ' - ' + c.description : '') : formData.shnoupon_code;
                    }
                }">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                <label style="margin-bottom: 0;">SHNOUPON Code (Discount Code)</label>
                <button type="button" @click="showQuickAddCouponModal = true" style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--color-primary-blue); color: #fff; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: transform 0.2s;" title="Add New Coupon" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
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

                        .custom-select-item:hover {
                            background-color: rgba(0, 0, 0, 0.05);
                        }

                        .custom-select-item.is-selected {
                            background-color: rgba(59, 130, 246, 0.1);
                        }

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

                        .custom-select-clear:hover {
                            background-color: #fef2f2;
                        }
                    </style>

                    <div style="padding: 6px 12px; border-bottom: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); position: sticky; top: 0; z-index: 2; box-sizing: border-box;">
                        <div style="position: relative; display: flex; align-items: center;">
                            <i class="fa-solid fa-search" style="position: absolute; left: 12px; color: #94a3b8; font-size: 0.9em;"></i>
                            <input type="text" x-model="search" class="form-input" placeholder="Search coupons..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                        </div>
                    </div>

                    <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                        <li @click="formData.shnoupon_code = ''; open = false; search = ''"
                            class="custom-select-clear">
                            <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                            <span style="font-weight: 500;">Clear Selection</span>
                        </li>

                        <template x-for="coupon in filteredCoupons" :key="coupon.id">
                            <li @click="formData.shnoupon_code = coupon.code; open = false; search = ''"
                                class="custom-select-item"
                                :class="formData.shnoupon_code === coupon.code ? 'is-selected' : ''">
                                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <div>
                                        <span x-html="coupon.code + ' - ' + coupon.description" style="font-weight: 600; font-size: 0.95rem;"></span>
                                        <span x-show="coupon.discount_type" x-html="coupon.discount_type == 'percentage' ? coupon.discount_value + '%' : '£' + coupon.discount_value" style="display: block; font-size: 0.8rem; color: #64748b; margin-top: 2px;"></span>
                                    </div>
                                    <i x-show="formData.shnoupon_code === coupon.code" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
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
        </div>

        <div class="form-group">
            <label>Caption <span style="color:red">*</span></label>
            <textarea x-model="formData.caption" class="form-input" rows="3" placeholder="Enter an engaging caption..."
                :style="showStep2Error && !formData.caption ? 'border-color: var(--color-error);' : ''"></textarea>
            <div x-show="showStep2Error && !formData.caption" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Caption is required.
            </div>
        </div>

        <div class="form-group">
            <label>Describe Your SHNOUP</label>
            <textarea x-model="formData.description" class="form-input" rows="4" placeholder="Enter a description..."></textarea>
        </div>
        
        <div class="form-group">
            <label>Video Thumbnail (Optional)</label>
            <div style="display: flex; align-items: center; gap: 15px; margin-top: 5px;">
                <label for="thumbnail-upload" style="cursor: pointer; padding: 10px 20px; background: #e2e8f0; border-radius: 8px; font-weight: 600; color: #475569; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.background='#cbd5e1'" onmouseout="this.style.background='#e2e8f0'">
                    <i class="fa-solid fa-image"></i> Choose Image
                </label>
                <input type="file" id="thumbnail-upload" accept="image/*" @change="handleThumbnailUpload" style="display: none;">
                
                <template x-if="thumbnailUrl">
                    <div style="position: relative; width: 60px; height: 60px; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <img :src="thumbnailUrl" style="width: 100%; height: 100%; object-fit: cover;">
                        <button type="button" @click="thumbnailUrl = ''; thumbnailBlob = null;" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-times"></i></button>
                    </div>
                </template>
                <span x-show="!thumbnailUrl" style="font-size: 0.85rem; color: #94a3b8;">No file chosen</span>
            </div>
        </div>

        {{-- <div class="form-group">
                <label>Text Overlay</label>
                <input type="text" x-model="formData.text_overlay" class="form-input" placeholder="Text to show on video...">
            </div> --}}
    </div>

    <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
        <button class="btn btn-outline" @click="step = 1"><i class="fa-solid fa-arrow-left"></i> Back</button>
        <button class="btn btn-primary" @click="validateStep2">Next Step <i
                class="fa-solid fa-arrow-right"></i></button>
    </div>
</div>

<!-- Step 3: Categorization & Promotion -->
<div x-show="step === 3" class="wizard-step" x-transition style="display: none;">
    <h3 style="margin-bottom: 20px; text-align: center;">Categorization & Promotion</h3>

    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label>Main Category <span style="color:red">*</span></label>
            <select x-model="formData.category_id" class="form-input"
                :style="showStep3Error && !formData.category_id ? 'border-color: var(--color-error);' : ''">
                <option value="">Select Category</option>
                @foreach ($parentCategories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <div x-show="showStep3Error && !formData.category_id" x-transition
                style="color: var(--color-error); font-size: 0.85rem; margin-top: 5px;">
                <i class="fa-solid fa-circle-exclamation"></i> Main Category is required.
            </div>
        </div>

        <div class="form-group">
            <label>Sub Category</label>
            <select x-model="formData.child_category_id" class="form-input">
                <option value="">Select Sub Category (Optional)</option>
                @foreach ($childCategories as $cat)
                <option value="{{ $cat->id }}" x-show="!formData.category_id || formData.category_id == '{{ $cat->parent }}'">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Keywords (comma separated)</label>
            <input type="text" x-model="formData.keywords" class="form-input"
                placeholder="fashion, shoes, summer">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" x-model="formData.location" class="form-input" placeholder="London, UK">
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
            <label style="display:none;">Age Restriction</label>

            <div class="age-restriction-box">
                <label class="age-checkbox">
                    <input type="checkbox" :checked="formData.age_restriction === '18+'"
                        @change="formData.age_restriction = $event.target.checked ? '18+' : 'all'">

                    <span class="checkmark"></span>

                    <span class="age-text">
                        <strong>Age Restriction:</strong>
                        This video is not suitable for anyone aged under 18.
                    </span>
                </label>
            </div>

            <div class="age-restriction-box" style="margin-top: 12px;">
                <label class="age-checkbox">
                    <input type="checkbox" :checked="formData.comments_enabled"
                        @change="formData.comments_enabled = $event.target.checked">

                    <span class="checkmark"></span>

                    <span class="age-text">
                        <strong>Enable Comments:</strong>
                        Allow viewers to post comments on this video.
                    </span>
                </label>
            </div>
        </div>
    </div>

    @if(isset($boostPlans) && $boostPlans->count() > 0)
    <!-- Boost Campaign Section -->
    <div style="margin-top: 28px; border-top: 1px solid var(--color-drawer-divider); padding-top: 24px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(245,158,11,0.3);">
                <i class="fa-solid fa-rocket" style="color: white; font-size: 0.9rem;"></i>
            </div>
            <div>
                <div style="font-weight: 800; font-size: 1rem; color: var(--color-drawer-text);">Option to BOOST: Increase Video Visibility</div>
                <div style="font-size: 0.78rem; color: var(--color-secondary-text); margin-top: 1px;">Select a boost plan to promote your video to more viewers after publishing.</div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 14px;">
            @foreach($boostPlans as $plan)
            <label
                style="display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; border: 2px solid var(--color-drawer-divider); border-radius: 12px; cursor: pointer; transition: all 0.2s; background: var(--color-input-bg);"
                :style="formData.boost_plan_id == '{{ $plan->id }}' ? 'border-color: #f59e0b; background: rgba(245,158,11,0.05);' : ''"
                onmouseover="this.style.borderColor='#f59e0b'; this.style.background='rgba(245,158,11,0.04)';"
                onmouseout="if(!this.querySelector('input').checked){ this.style.borderColor='var(--color-drawer-divider)'; this.style.background='var(--color-input-bg)'; }">
                <!-- Checkbox (Single Select Logic) -->
                <div style="flex-shrink: 0; margin-top: 2px;">
                    <input type="checkbox"
                        :checked="formData.boost_plan_id == '{{ $plan->id }}'"
                        value="{{ $plan->id }}"
                        style="width: 18px; height: 18px; accent-color: #f59e0b; cursor: pointer;"
                        @change="
                                if($event.target.checked) {
                                    formData.boost_plan_id = '{{ $plan->id }}';
                                } else {
                                    formData.boost_plan_id = null;
                                }
                            ">
                </div>

                <!-- Plan Info -->
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-weight: 800; font-size: 0.95rem; color: var(--color-drawer-text);">{{ $plan->name }}</span>
                            @if($plan->allowed_categories == 0)
                            <span style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.3px;">ALL CATEGORIES</span>
                            @else
                            <span style="background: rgba(99,102,241,0.1); color: #6366f1; padding: 2px 8px; border-radius: 20px; font-size: 0.68rem; font-weight: 700; border: 1px solid rgba(99,102,241,0.25);">MAX {{ $plan->allowed_categories }} {{ $plan->allowed_categories == 1 ? 'CATEGORY' : 'CATEGORIES' }}</span>
                            @endif
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 1.1rem; font-weight: 900; color: #f59e0b;">£{{ number_format($plan->price, 2) }}</span>
                            <span style="font-size: 0.8rem; color: var(--color-secondary-text); background: var(--color-drawer-divider); padding: 3px 8px; border-radius: 6px; font-weight: 600;">
                                <i class="fa-regular fa-clock" style="margin-right: 3px;"></i>{{ $plan->duration_days }} {{ $plan->duration_days == 1 ? 'Day' : 'Days' }}
                            </span>
                        </div>
                    </div>
                    @if($plan->description)
                    <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 5px; line-height: 1.4;">{{ $plan->description }}</div>
                    @endif
                </div>
            </label>
            @endforeach
        </div>

        <!-- Boost summary -->
        <div x-show="formData.boost_plan_id"
            x-cloak
            x-transition
            style="margin-top: 12px; padding: 10px 14px; background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.3); border-radius: 8px; font-size: 0.82rem; color: #92400e; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-info" style="color: #f59e0b;"></i>
            Boost plan selected — you'll be redirected to payment after submission.
        </div>
    </div>
    @endif

    <div class="wizard-actions" style="margin-top: 30px; display: flex; justify-content: space-between;">
        <button class="btn btn-outline" @click="step = 2"><i class="fa-solid fa-arrow-left"></i> Back</button>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-outline" @click="saveDraft" :disabled="isSaving"
                style="color: var(--color-accent-orange); border-color: var(--color-accent-orange);">
                <i class="fa-solid fa-spinner fa-spin" x-show="isSaving && actionType === 'draft'"></i>
                <i class="fa-solid fa-save" x-show="!(isSaving && actionType === 'draft')"></i>
                <span x-text="(isSaving && actionType === 'draft') ? 'Saving...' : 'Save Draft'"></span>
            </button>
            <button class="btn btn-secondary" @click="publishVideo" :disabled="isSaving">
                <i class="fa-solid fa-spinner fa-spin" x-show="isSaving && actionType === 'publish'"></i>
                <i class="fa-solid fa-paper-plane" x-show="!(isSaving && actionType === 'publish')"></i>
                <span
                    x-text="(isSaving && actionType === 'publish') ? 'Submitting...' : 'Submit for Approval'"></span>
            </button>
        </div>
    </div>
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
</div>

<!-- Add Alpine.js for frontend interactivity if not already present in app.blade.php -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const customSwal = Swal.mixin({
        confirmButtonColor: '#1a8ce0', // Match the app's primary blue color
        customClass: {
            confirmButton: 'btn btn-primary'
        },
        buttonsStyling: false
    });
    window.Swal = customSwal;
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

    .progress-step span {
        font-weight: 600;
        color: #94a3b8;
        font-size: 0.9rem;
        margin-top: 5px;
    }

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

    .progress-step.active span {
        color: var(--color-primary-blue);
    }

    .progress-step.completed .step-circle {
        background: var(--color-success);
    }

    .progress-step.completed span {
        color: var(--color-success);
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }

        100% {
            opacity: 1;
        }
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('videoPublisher', () => ({
            step: 1,
            showError: false,
            showStep2Error: false,
            showStep3Error: false,
            isAdultOnly: false,
            isRecording: false,
            hasRecordedVideo: false,
            actualRecordedDuration: 0,
            recordingStartTime: 0,
            isUploading: false,
            uploadProgress: 0,
            videoUrl: '',
            thumbnailUrl: '',
            mediaStream: null,
            mediaRecorder: null,
            recordedChunks: [],
            videoBlob: null,
            isSaving: false,
            destinationLinkError: false,
            destinationLinkErrorMsg: '',
            whatsappNumberError: false,
            whatsappNumberErrorMsg: '',
            productReviewsLinkError: false,

            allBrands: {!! json_encode($brands) !!},
            allCoupons: {!! json_encode($coupons) !!},
            showQuickAddBrandModal: false,
            showQuickAddCouponModal: false,
            newBrandName: '',
            newBrandUrl: '',
            newBrandSellerId: '',
            newBrandImageFile: null,
            isSavingBrand: false,
            newCouponCode: '',
            newCouponValue: '',
            newCouponType: 'percentage',
            newCouponDesc: '',
            newCouponSellerId: '',
            isSavingCoupon: false,

            handleNewBrandImageChange(e) {
                this.newBrandImageFile = e.target.files[0] || null;
            },

            async submitQuickAddBrand() {
                if (!this.newBrandName || !this.newBrandName.trim()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Required Field',
                        text: 'Please enter a brand name.'
                    });
                    return;
                }
                @if(auth()->user()->role === 'administrator')
                if (!this.newBrandSellerId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Required Field',
                        text: 'Please select an associated seller.'
                    });
                    return;
                }
                @endif
                if (!this.newBrandImageFile) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Required Field',
                        text: 'Please upload a brand image.'
                    });
                    return;
                }
                this.isSavingBrand = true;
                try {
                    const fd = new FormData();
                    fd.append('name', this.newBrandName);
                    if (this.newBrandUrl) fd.append('website_link', this.newBrandUrl);
                    if (this.newBrandSellerId) {
                        fd.append('seller_id', this.newBrandSellerId);
                    } else if (this.formData.seller_id) {
                        fd.append('seller_id', this.formData.seller_id);
                    }
                    fd.append('image_file', this.newBrandImageFile);

                    const res = await axios.post('{{ route("brands.quick-store") }}', fd, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    if (res.data.success) {
                        const newB = res.data.brand;
                        const existing = this.allBrands.find(b => b.id == newB.id);
                        if (!existing) {
                            this.allBrands.push(newB);
                        }
                        this.formData.brand_id = newB.id;
                        this.showQuickAddBrandModal = false;
                        this.newBrandName = '';
                        this.newBrandUrl = '';
                        this.newBrandImageFile = null;
                        const imgInput = document.getElementById('quick-brand-image-input');
                        if (imgInput) imgInput.value = '';
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.data.message || 'Brand added successfully!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } catch (err) {
                    const msg = err.response?.data?.errors?.image_file?.[0] || err.response?.data?.message || 'Failed to add brand.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg
                    });
                } finally {
                    this.isSavingBrand = false;
                }
            },

            async submitQuickAddCoupon() {
                if (!this.newCouponCode || !this.newCouponCode.trim()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Required Field',
                        text: 'Please enter a coupon code.'
                    });
                    return;
                }
                @if(auth()->user()->role === 'administrator')
                if (!this.newCouponSellerId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Required Field',
                        text: 'Please select an associated seller.'
                    });
                    return;
                }
                @endif
                this.isSavingCoupon = true;
                try {
                    const payload = {
                        code: this.newCouponCode.toUpperCase(),
                        discount_type: this.newCouponType,
                        discount_value: this.newCouponValue,
                        description: this.newCouponDesc
                    };

                    if (this.newCouponSellerId) {
                        payload.seller_id = this.newCouponSellerId;
                    } else if (this.formData.seller_id) {
                        payload.seller_id = this.formData.seller_id;
                    }

                    const res = await axios.post('{{ route("coupons.quick-store") }}', payload);
                    if (res.data.success) {
                        const newC = res.data.coupon;
                        const existing = this.allCoupons.find(c => c.code === newC.code);
                        if (!existing) {
                            this.allCoupons.push(newC);
                        }
                        this.formData.shnoupon_code = newC.code;
                        this.showQuickAddCouponModal = false;
                        this.newCouponCode = '';
                        this.newCouponValue = '';
                        this.newCouponDesc = '';
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.data.message || 'Coupon added successfully!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: err.response?.data?.message || 'Failed to add coupon.'
                    });
                } finally {
                    this.isSavingCoupon = false;
                }
            },

            isValidUrl(url) {
                if (!url || !url.trim()) return true;
                let str = url.trim();
                if (!/^https?:\/\//i.test(str)) {
                    str = 'https://' + str;
                }
                try {
                    const parsed = new URL(str);
                    return (parsed.protocol === 'http:' || parsed.protocol === 'https:') && parsed.hostname.includes('.');
                } catch (_) {
                    return false;
                }
            },

            formatUrlIfFilled(url) {
                if (!url || !url.trim()) return '';
                let str = url.trim();
                if (!/^https?:\/\//i.test(str)) {
                    str = 'https://' + str;
                }
                return str;
            },

            isValidPhone(phone) {
                if (!phone || !phone.trim()) return true;
                const cleaned = phone.replace(/[\s\-\(\)\.]/g, '');
                return /^\+?[0-9]{7,18}$/.test(cleaned);
            },

            validateStep2() {
                let isValid = true;
                if (!this.formData.item_reference) isValid = false;
                if (!this.formData.caption) isValid = false;
                if (!this.formData.brand_id) isValid = false;

                @if(auth()->user()->role === 'administrator' && isset($sellers))
                if (!this.formData.seller_id) isValid = false;
                @endif

                const hasLink = this.formData.destination_link && this.formData.destination_link.trim() !== '';
                this.syncWhatsAppNumber();
                const hasWhatsApp = this.formData.whatsapp_number && this.formData.whatsapp_number.trim() !== '';

                if (!hasLink && !hasWhatsApp) {
                    this.destinationLinkError = true;
                    this.destinationLinkErrorMsg = 'Please provide a Destination Link, a WhatsApp number, or both.';
                    this.whatsappNumberError = true;
                    this.whatsappNumberErrorMsg = 'Please provide a Destination Link, a WhatsApp number, or both.';
                    isValid = false;
                } else {
                    if (hasLink && !this.isValidUrl(this.formData.destination_link)) {
                        this.destinationLinkError = true;
                        this.destinationLinkErrorMsg = 'Please enter a valid website URL (e.g. https://yourstore.com/product).';
                        isValid = false;
                    } else {
                        this.destinationLinkError = false;
                        this.destinationLinkErrorMsg = '';
                        if (hasLink) {
                            this.formData.destination_link = this.formatUrlIfFilled(this.formData.destination_link);
                        }
                    }

                    if (hasWhatsApp && !this.isValidPhone(this.formData.whatsapp_number)) {
                        this.whatsappNumberError = true;
                        this.whatsappNumberErrorMsg = 'Please enter a valid phone number with country code (e.g. +44 7123 456789).';
                        isValid = false;
                    } else {
                        this.whatsappNumberError = false;
                        this.whatsappNumberErrorMsg = '';
                    }
                }

                if (!this.formData.price && this.formData.price !== 0 && this.formData.price !== '0') {
                    this.formData.price = '0';
                }

                if (this.formData.product_reviews_link && !this.isValidUrl(this.formData.product_reviews_link)) {
                    this.productReviewsLinkError = true;
                    isValid = false;
                } else {
                    this.productReviewsLinkError = false;
                    if (this.formData.product_reviews_link) {
                        this.formData.product_reviews_link = this.formatUrlIfFilled(this.formData.product_reviews_link);
                    }
                }

                if (!isValid) {
                    this.showStep2Error = true;
                } else {
                    this.showStep2Error = false;
                    this.step = 3;
                }
            },

            syncWhatsAppNumber() {
                let raw = (this.formData.whatsapp_local_number || '').trim();
                if (!raw) {
                    this.formData.whatsapp_number = '';
                    return;
                }
                let code = (this.formData.whatsapp_country_code || '+44').trim();
                let codeDigits = code.replace(/[^0-9]/g, '');
                let numDigits = raw.replace(/[^0-9]/g, '');
                if (codeDigits && numDigits.startsWith(codeDigits)) {
                    numDigits = numDigits.substring(codeDigits.length);
                }
                if (numDigits.startsWith('0')) {
                    numDigits = numDigits.replace(/^0+/, '');
                }
                this.formData.whatsapp_number = numDigits ? (code + ' ' + numDigits) : '';
            },

            mediaType: 'video', // 'video' or 'image'
            cardImages: [],
            cardActiveSlide: 0,

            handleCardImagesUpload(event) {
                const files = Array.from(event.target.files || []);
                if (!files.length) return;
                if (this.cardImages.length + files.length > 5) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Maximum 5 Images',
                        text: 'Image cards can have at most 5 images.'
                    });
                    return;
                }
                for (let f of files) {
                    if (!f.type.startsWith('image/')) continue;
                    if (f.size > 5 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'File Too Large',
                            text: 'Image "' + f.name + '" exceeds the 5MB limit.'
                        });
                        continue;
                    }
                    this.cardImages.push({
                        file: f,
                        url: URL.createObjectURL(f)
                    });
                }
                this.cardActiveSlide = 0;
            },

            removeCardImage(index) {
                this.cardImages.splice(index, 1);
                if (this.cardActiveSlide >= this.cardImages.length) {
                    this.cardActiveSlide = Math.max(0, this.cardImages.length - 1);
                }
            },

            prevCardSlide() {
                if (this.cardImages.length <= 1) return;
                this.cardActiveSlide = (this.cardActiveSlide - 1 + this.cardImages.length) % this.cardImages.length;
            },

            nextCardSlide() {
                if (this.cardImages.length <= 1) return;
                this.cardActiveSlide = (this.cardActiveSlide + 1) % this.cardImages.length;
            },

            formData: {
                media_type: 'video',
                item_reference: '',
                caption: '',
                description: '',
                seller_id: '',
                brand_id: '',
                destination_link: '',
                whatsapp_country_code: '+44',
                whatsapp_local_number: '',
                whatsapp_number: '',
                brags_tag: '',
                amazon_asin: '',
                price: '0',
                shnoupon_code: '',
                text_overlay: '',
                category_id: '',
                child_category_id: '',
                keywords: '',
                location: '',
                age_restriction: 'all',
                comments_enabled: true,
                video_url: '',
                thumbnail_url: '',
                boost_plan_id: null
            },

            // Editor State
            activeEditorTab: 'trim', // trim, audio, text, filters, stickers
            editorConfig: {
                trimStart: 0,
                trimEnd: 0,
                brightness: 100,
                contrast: 100,
                saturation: 100,
                rotation: 0,
                filter: 'none',
                volume: 100, // Video Sound
                musicVolume: 100,
                voiceoverVolume: 100,
                audioFile: null,
                muted: false,
                textOverlay: '',
                textColor: '#ffffff',
                textFont: 'Arial',
                textFontSize: 24,
                textRoundness: 12,
                textBgHighlight: 'none',
                badge: '',
                stickerRoundness: 29,
                cta: ''
            },
            
            dragState: {
                badge: { dragging: false, posX: 15, posY: 15, startX: 0, startY: 0 },
                text: { dragging: false, posX: 30, posY: 150, startX: 0, startY: 0 },
                cta: { dragging: false, posX: 50, posY: 300, startX: 0, startY: 0 }
            },
            
            startDrag(event, type) {
                this.dragState[type].dragging = true;
                let clientX = event.clientX || (event.touches && event.touches[0].clientX);
                let clientY = event.clientY || (event.touches && event.touches[0].clientY);
                this.dragState[type].startX = clientX - this.dragState[type].posX;
                this.dragState[type].startY = clientY - this.dragState[type].posY;
            },
            onDrag(event, type) {
                if (this.dragState[type].dragging) {
                    event.preventDefault();
                    let clientX = event.clientX || (event.touches && event.touches[0].clientX);
                    let clientY = event.clientY || (event.touches && event.touches[0].clientY);
                    this.dragState[type].posX = clientX - this.dragState[type].startX;
                    this.dragState[type].posY = clientY - this.dragState[type].startY;
                }
            },
            stopDrag(type) {
                this.dragState[type].dragging = false;
            },
            videoDuration: 0,
            isProcessing: false,
            processProgress: 0,
            isDragging: false,

            thumbnailBlob: null,

            getVideoFilterStyle() {
                let filterStr = `brightness(${this.editorConfig.brightness}%) contrast(${this.editorConfig.contrast}%) saturate(${this.editorConfig.saturation}%)`;
                if (this.editorConfig.filter === 'grayscale') filterStr += ' grayscale(100%)';
                if (this.editorConfig.filter === 'sepia') filterStr += ' sepia(100%)';
                if (this.editorConfig.filter === 'vintage') filterStr += ' sepia(50%) contrast(120%) hue-rotate(-30deg)';
                if (this.editorConfig.filter === 'cool') filterStr += ' hue-rotate(180deg) saturate(150%)';
                if (this.editorConfig.filter === 'high-contrast') filterStr += ' contrast(150%)';
                return filterStr;
            },
            
            getTextBgStyle() {
                if (this.editorConfig.textBgHighlight === 'dark-blur') return 'background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);';
                if (this.editorConfig.textBgHighlight === 'solid-black') return 'background: black;';
                if (this.editorConfig.textBgHighlight === 'solid-white') return 'background: white; text-shadow: none;';
                return 'background: transparent;';
            },

            async initCamera() {
                try {
                    this.mediaStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: true
                    });
                    this.$refs.previewVideo.srcObject = this.mediaStream;
                } catch (err) {
                    console.error("Camera access denied", err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Camera Error',
                        text: 'Could not access camera. Please upload a video instead.'
                    });
                }
            },

            startRecording() {
                if (!this.mediaStream) {
                    this.initCamera().then(() => {
                        if (this.mediaStream) this.beginRecording();
                    });
                } else {
                    this.beginRecording();
                }
            },

            beginRecording() {
                this.recordedChunks = [];
                this.recordingStartTime = Date.now();
                this.mediaRecorder = new MediaRecorder(this.mediaStream, {
                    mimeType: 'video/webm'
                });
                this.mediaRecorder.ondataavailable = (event) => {
                    if (event.data.size > 0) {
                        this.recordedChunks.push(event.data);
                    }
                };
                this.mediaRecorder.onstop = () => {
                    this.videoBlob = new Blob(this.recordedChunks, {
                        type: 'video/webm'
                    });
                    this.setupVideoPreview(URL.createObjectURL(this.videoBlob));
                    this.hasRecordedVideo = true;
                };
                this.mediaRecorder.start();
                this.isRecording = true;
            },

            stopRecording() {
                this.mediaRecorder.stop();
                this.isRecording = false;
                this.actualRecordedDuration = (Date.now() - this.recordingStartTime) / 1000;
                if (this.mediaStream) {
                    this.mediaStream.getTracks().forEach(track => track.stop());
                }
            },

            retakeVideo() {
                this.hasRecordedVideo = false;
                this.actualRecordedDuration = 0;
                this.videoBlob = null;
                this.videoUrl = '';
                this.$refs.previewVideo.src = '';
                this.$refs.previewVideo.controls = false;
                this.initCamera();
            },

            handleFileUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.videoBlob = file;
                    this.actualRecordedDuration = 0;
                    this.setupVideoPreview(URL.createObjectURL(file));
                    this.hasRecordedVideo = true;
                }
            },

            handleDropUpload(event) {
                this.isDragging = false;
                const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
                if (file && file.type.startsWith('video/')) {
                    this.videoBlob = file;
                    this.setupVideoPreview(URL.createObjectURL(file));
                    this.hasRecordedVideo = true;
                } else if (file) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File',
                        text: 'Please drop a video file (MP4, MOV, WEBM).'
                    });
                }
            },

            setupVideoPreview(url) {
                const video = this.$refs.previewVideo;
                if (!video) return;

                const setMetadata = () => {
                    if (video.duration && !isNaN(video.duration) && video.duration !== Infinity) {
                        let finalDuration = video.duration;
                        
                        // Workaround for Chrome WebM duration bug: 
                        // MediaRecorder often generates blobs with broken metadata that report completely inaccurate durations.
                        // If we recorded the video and the difference is massive, we override it with our known wall-clock duration.
                        if (this.actualRecordedDuration > 0 && Math.abs(video.duration - this.actualRecordedDuration) > 1.5) {
                            finalDuration = this.actualRecordedDuration;
                        }

                        this.videoDuration = finalDuration;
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

            async processAndUpload() {
                if (!this.videoBlob) return;
                
                const trimmedDuration = this.editorConfig.trimEnd - this.editorConfig.trimStart;
                if (trimmedDuration > 30) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Video Too Long',
                        text: 'This video is longer than 30 seconds - please trim it down!'
                    });
                    return;
                }

                this.isProcessing = true;
                this.uploadProgress = 0;

                const video = this.$refs.previewVideo;

                // If no edits applied, upload directly
                const hasEdits = this.editorConfig.trimStart > 0 ||
                    this.editorConfig.trimEnd < this.videoDuration ||
                    this.editorConfig.brightness !== 100 ||
                    this.editorConfig.contrast !== 100 ||
                    this.editorConfig.saturation !== 100 ||
                    this.editorConfig.rotation !== 0 ||
                    this.editorConfig.filter !== 'none' ||
                    this.editorConfig.audioFile !== null ||
                    this.editorConfig.textOverlay ||
                    this.editorConfig.badge ||
                    this.editorConfig.cta ||
                    this.editorConfig.muted ||
                    this.editorConfig.volume !== 100;

                if (!hasEdits) {
                    this.isProcessing = false;
                    await this.uploadToServer(this.videoBlob);
                    return;
                }

                // Process video using Canvas & MediaRecorder
                const canvas = document.createElement('canvas');
                // Max dimensions to ensure fast processing (720p max)
                let targetWidth = video.videoWidth || 720;
                let targetHeight = video.videoHeight || 1280;
                
                if (targetHeight > 1280 || targetWidth > 1280) {
                    const ratio = Math.min(1280 / targetHeight, 1280 / targetWidth);
                    targetHeight = Math.round(targetHeight * ratio);
                    targetWidth = Math.round(targetWidth * ratio);
                }

                if (this.editorConfig.rotation % 180 !== 0) {
                    canvas.width = targetHeight;
                    canvas.height = targetWidth;
                } else {
                    canvas.width = targetWidth;
                    canvas.height = targetHeight;
                }
                const ctx = canvas.getContext('2d');
                const stream = canvas.captureStream(30);

                let dest, gainNode;
                let customAudioSource, customGain, customAudioEl;

                const hasVideoAudio = !this.editorConfig.muted;
                const hasCustomAudio = this.editorConfig.audioFile !== null && this.editorConfig.audioFile !== undefined;

                if (hasVideoAudio || hasCustomAudio) {
                    try {
                        if (!this.globalAudioCtx) {
                            this.globalAudioCtx = new(window.AudioContext || window.webkitAudioContext)();
                        }
                        const audioCtx = this.globalAudioCtx;
                        
                        if (audioCtx.state === 'suspended') {
                            await audioCtx.resume();
                        }

                        dest = audioCtx.createMediaStreamDestination();
                        
                        if (hasVideoAudio) {
                            if (!this.globalVideoSource) {
                                this.globalVideoSource = audioCtx.createMediaElementSource(video);
                            }
                            // Disconnect previous connections
                            this.globalVideoSource.disconnect();
                            
                            gainNode = audioCtx.createGain();
                            gainNode.gain.value = this.editorConfig.volume / 100;
                            this.globalVideoSource.connect(gainNode);
                            gainNode.connect(dest);
                        }

                        if (hasCustomAudio) {
                            let audioSrc;
                            if (this.editorConfig.audioFile instanceof File) {
                                audioSrc = URL.createObjectURL(this.editorConfig.audioFile);
                            } else {
                                // Fallback placeholder for dummy library tracks
                                audioSrc = 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3';
                            }

                            customAudioEl = new Audio();
                            customAudioEl.loop = true;
                            customAudioEl.crossOrigin = "anonymous";
                            
                            customAudioSource = audioCtx.createMediaElementSource(customAudioEl);
                            
                            customGain = audioCtx.createGain();
                            customGain.gain.value = (this.editorConfig.musicVolume !== undefined ? this.editorConfig.musicVolume : 100) / 100;
                            
                            customAudioSource.connect(customGain);
                            customGain.connect(dest);
                            
                            customAudioEl.src = audioSrc;
                            const playPromise = customAudioEl.play();
                            if (playPromise !== undefined) {
                                playPromise.catch(e => console.warn("Custom audio play blocked:", e));
                            }
                        }
                        
                        dest.stream.getAudioTracks().forEach(track => stream.addTrack(track));
                    } catch (e) {
                        console.warn("Audio processing failed, continuing without audio", e);
                    }
                }

                const recorder = new MediaRecorder(stream, {
                    mimeType: 'video/webm'
                });
                const chunks = [];
                recorder.ondataavailable = e => {
                    if (e.data.size > 0) chunks.push(e.data)
                };

                return new Promise((resolve) => {
                    recorder.onstop = async () => {
                        const processedBlob = new Blob(chunks, {
                            type: 'video/webm'
                        });
                        this.isProcessing = false;
                        
                        // Reconnect video audio to speakers for previewing the processed result
                        if (this.globalVideoSource && this.globalAudioCtx) {
                            this.globalVideoSource.disconnect();
                            this.globalVideoSource.connect(this.globalAudioCtx.destination);
                        }
                        
                        if (typeof customAudioEl !== 'undefined' && customAudioEl) {
                            customAudioEl.pause();
                            customAudioEl.src = '';
                        }
                        video.pause();
                        video.controls = true;
                        // Switch preview to processed blob
                        video.src = URL.createObjectURL(processedBlob);
                        await this.uploadToServer(processedBlob);
                        resolve();
                    };

                    video.currentTime = this.editorConfig.trimStart;
                    const originalMuted = video.muted;
                    video.muted = false; // Must not be muted for AudioContext to capture it in some browsers

                    video.play().then(() => {
                        recorder.start();

                        let lastFrameTime = 0;
                        const drawFrame = (now) => {
                            if (video.currentTime >= this.editorConfig.trimEnd || video.ended) {
                                recorder.stop();
                                video.muted = originalMuted;
                                return;
                            }

                            // Limit processing to ~30 FPS to save resources (1000ms / 30 = 33.3ms)
                            if (now - lastFrameTime < 33.3) {
                                requestAnimationFrame(drawFrame);
                                return;
                            }
                            lastFrameTime = now;

                            // Calculate Progress
                            this.processProgress = Math.min(100, Math.round(((video.currentTime - this.editorConfig.trimStart) / (this.editorConfig.trimEnd - this.editorConfig.trimStart)) * 100));

                            ctx.save();
                            
                            const filterStyle = this.getVideoFilterStyle();
                            if (filterStyle !== 'brightness(100%) contrast(100%) saturate(100%)') {
                                ctx.filter = filterStyle;
                            } else {
                                ctx.filter = 'none';
                            }

                            if (this.editorConfig.rotation !== 0) {
                                ctx.translate(canvas.width / 2, canvas.height / 2);
                                ctx.rotate(this.editorConfig.rotation * Math.PI / 180);
                                ctx.drawImage(video, -targetWidth / 2, -targetHeight / 2, targetWidth, targetHeight);
                            } else {
                                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                            }
                            ctx.restore();

                            // Overlay Text
                            if (this.editorConfig.textOverlay) {
                                ctx.font = `bold 40px ${this.editorConfig.textFont}`;
                                ctx.fillStyle = this.editorConfig.textColor;
                                ctx.textAlign = 'center';
                                ctx.fillText(this.editorConfig.textOverlay, canvas.width / 2, canvas.height - 100);
                            }

                            // Overlay Badge
                            if (this.editorConfig.badge) {
                                ctx.font = 'bold 30px Arial';
                                ctx.fillStyle = '#ff0000';
                                ctx.textAlign = 'left';
                                ctx.fillText('🔥 ' + this.editorConfig.badge, 20, 60);
                            }

                            // Overlay CTA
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
            },

            handleThumbnailUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.thumbnailBlob = file;
                    this.thumbnailUrl = URL.createObjectURL(file);
                }
            },

            async uploadToServer(blobToUpload) {
                if (!blobToUpload) blobToUpload = this.videoBlob;
                if (!blobToUpload) return;

                this.isUploading = true;
                this.uploadProgress = 0;

                let formData = new FormData();
                formData.append('video', blobToUpload, 'recorded_video.webm');

                try {
                    const response = await axios.post('/videos/upload', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                            'X-CSRF-TOKEN': document.querySelector(
                                'meta[name="csrf-token"]')?.getAttribute('content')
                        },
                        onUploadProgress: (progressEvent) => {
                            const percentCompleted = Math.round((progressEvent
                                .loaded * 100) / progressEvent.total);
                            this.uploadProgress = percentCompleted;
                        }
                    });

                    if (response.data.status === 'success') {
                        this.videoUrl = response.data.data.video_url;
                        this.formData.video_url = this.videoUrl;
                    }
                } catch (error) {
                    console.error("Upload error", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: 'Error uploading video.'
                    });
                } finally {
                    this.isUploading = false;
                }
            },

            async handleNextStep() {
                if (this.mediaType === 'image') {
                    if (this.cardImages.length < 1) {
                        this.showError = true;
                        Swal.fire({
                            icon: 'warning',
                            title: 'Images Required',
                            text: 'Please upload between 1 and 5 images for your Image Card.'
                        });
                        return;
                    }
                    this.showError = false;
                    this.step = 2;
                    return;
                }

                if (!this.videoUrl) {
                    if (this.hasRecordedVideo) {
                        // User hasn't saved yet, auto-save for them
                        await this.processAndUpload();
                        if (this.videoUrl) {
                            this.showError = false;
                            this.step = 2;
                        } else {
                            this.showError = true;
                        }
                    } else {
                        this.showError = true;
                    }
                } else {
                    this.showError = false;
                    this.step = 2;
                }
            },

            async submitVideo(endpoint) {
                if (this.mediaType === 'video' && !this.formData.video_url) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Video',
                        text: 'Video URL is missing. Please upload the video first.'
                    });
                    return;
                }
                if (this.mediaType === 'image' && this.cardImages.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Images',
                        text: 'Please upload between 1 and 5 images for your Image Card.'
                    });
                    return;
                }

                this.isSaving = true;

                let submitData = new FormData();
                this.formData.media_type = this.mediaType;
                for (let key in this.formData) {
                    if (this.formData[key] !== null && this.formData[key] !== undefined) {
                        submitData.append(key, this.formData[key]);
                    }
                }
                if (this.mediaType === 'image') {
                    for (let i = 0; i < this.cardImages.length; i++) {
                        submitData.append('images[]', this.cardImages[i].file);
                    }
                }
                if (this.thumbnailBlob) {
                    submitData.append('thumbnail', this.thumbnailBlob);
                }

                try {
                    const response = await axios.post(endpoint, submitData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                            'X-CSRF-TOKEN': document.querySelector(
                                'meta[name="csrf-token"]')?.getAttribute('content')
                        }
                    });

                    if (response.data.status === 'success') {
                        const isDraft = (this.actionType === 'draft');
                        Swal.fire({
                            icon: 'success',
                            title: isDraft ? 'Saved as Draft' : 'Success',
                            text: isDraft ? 'Your SHNOUP has been successfully saved to your Drafts.' : response.data.message
                        }).then(() => {
                            if (response.data.stripe_url) {
                                window.location.href = response.data.stripe_url;
                            } else {
                                window.location.href = '/videos'; // Redirect to videos list
                            }
                        });
                    }
                } catch (error) {
                    console.error("Submit error", error);
                    let errMsg = "An error occurred.";
                    if (error.response && error.response.data && error.response.data.message) {
                        errMsg = error.response.data.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errMsg
                    });
                } finally {
                    this.isSaving = false;
                }
            },

            saveDraft() {
                this.actionType = 'draft';
                this.submitVideo('/videos/draft');
            },
            publishVideo() {
                this.actionType = 'publish';

                if (!this.formData.category_id) {
                    this.showStep3Error = true;
                    return;
                }

                this.showStep3Error = false;

                this.submitVideo('/videos/publish');
            }
            // publishVideo() {
            //     this.actionType = 'publish';
            //     if (!this.formData.category_id) {
            //         this.showStep3Error = true;
            //         return;
            //     }
            //     this.showStep3Error = false;
            //     @if (auth()->user()->role === 'administrator')
            //         if (!this.formData.seller_id) {
            //             Swal.fire({
            //                 icon: 'warning',
            //                 title: 'Required Field',
            //                 text: 'Please select an Associated Seller before publishing.'
            //             });
            //             return;
            //         }
            //     @endif
            //     this.submitVideo('/videos/publish');
            // }
        }));
    });
</script>
@endsection