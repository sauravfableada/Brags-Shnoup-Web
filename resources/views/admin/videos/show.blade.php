@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>{{ $video->isImageCard() ? 'Image Card Specifications' : 'Video Specifications' }} (SHNOUP #{{ $video->id }})</h1>
            <p>{{ $video->isImageCard() ? 'Detailed view of image card telemetry, credentials, and attachments.' : 'Detailed view of video telemetry, credentials, and attachments.' }}</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.videos.index') }}" class="btn"
                style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
            <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square"></i> {{ $video->isImageCard() ? 'Edit Image Card' : 'Edit Video' }}
            </a>
        </div>
    </div>

    @php
        $imageUrls = $video->getImageUrls();
        $imageCount = count($imageUrls);
    @endphp

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: VIDEO / IMAGE CARD PLAYER CARD -->
        <div class="card" style="align-self: start; text-align: center;">
            <div
                style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 0;">
                
                @if ($video->isWebCard())
                    <!-- WEB CARD 9:16 PREVIEW (Exact Design Matching Sample) -->
                    <div style="width: 100%; border-radius: 16px; overflow: hidden; background: linear-gradient(180deg, #07152d 0%, #030816 100%); margin-bottom: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.35); aspect-ratio: 9/16; max-height: 520px; position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 16px; border: 1px solid rgba(43, 158, 245, 0.25);">
                        <!-- Format Tag (Top Left) -->
                        <div style="align-self: flex-start; background: rgba(14, 165, 233, 0.2); border: 1px solid rgba(43, 158, 245, 0.4); color: #38bdf8; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-globe"></i> SHNOUP Web Card
                        </div>

                        <!-- Brand Center Hero -->
                        <div style="text-align: center; margin-top: 15px;">
                            <img src="{{ asset('images/logo.png') }}" alt="SHNOUP" style="max-height: 55px; max-width: 180px; object-fit: contain; margin: 0 auto 10px;">
                            <div style="font-size: 0.8rem; color: #94a3b8; font-weight: 500; font-style: italic;">Discover it. Swipe it. SHNOUP it.</div>
                            
                            <div style="margin: 25px 0 10px; font-size: 1.35rem; font-weight: 800; color: #ffffff; line-height: 1.3; text-shadow: 0 2px 10px rgba(43, 158, 245, 0.3);">
                                We've found a<br>website that might<br>be suitable!
                            </div>
                            <p style="font-size: 0.82rem; color: #cbd5e1; margin: 0 auto; max-width: 240px; line-height: 1.4;">
                                Here's something worth exploring based on your search.
                            </p>
                        </div>

                        <!-- Bottom Website Tile -->
                        <div style="background: #ffffff; border-radius: 14px; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                            <div style="text-align: left; overflow: hidden; padding-right: 10px;">
                                <div style="font-weight: 800; font-size: 1.05rem; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $video->website_name ?: $video->caption }}
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b; font-weight: 500;">
                                    {{ $video->website_domain ?: 'External Site' }}
                                </div>
                            </div>
                            <div style="background: #f1f5f9; width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0f172a; flex-shrink: 0;">
                                <i class="fa-solid fa-bag-shopping" style="font-size: 1.1rem;"></i>
                            </div>
                        </div>
                    </div>
                @elseif ($video->isImageCard())
                    <!-- IMAGE CARD PREVIEW CAROUSEL -->
                    <div id="imageCardGallery"
                        style="width: 100%; border-radius: 12px; overflow: hidden; background: #0b0f19; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); aspect-ratio: 9/16; max-height: 480px; position: relative; display: flex; align-items: center; justify-content: center;">
                        
                        @forelse($imageUrls as $idx => $img)
                            <img src="{{ $img }}" alt="Card Image {{ $idx + 1 }}" 
                                 class="card-carousel-slide" 
                                 data-index="{{ $idx }}"
                                 style="width: 100%; height: 100%; object-fit: contain; position: absolute; inset: 0; display: {{ $idx === 0 ? 'block' : 'none' }}; transition: opacity 0.25s ease;">
                        @empty
                            <div style="color: #94a3b8; font-size: 0.9rem; padding: 20px;">
                                <i class="fa-regular fa-image" style="font-size: 2.5rem; display: block; margin-bottom: 8px;"></i>
                                No images attached
                            </div>
                        @endforelse

                        <!-- Format Pill (Top Left) -->
                        <div style="position: absolute; top: 12px; left: 12px; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); color: #c084fc; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 5px; z-index: 10; border: 1px solid rgba(168, 85, 247, 0.3);">
                            <i class="fa-solid fa-images"></i> Image Card
                        </div>

                        <!-- Counter Pill (Top Right, e.g. 1 / 5) -->
                        @if($imageCount > 0)
                            <div id="cardImageCounter" 
                                 style="position: absolute; top: 12px; right: 12px; background: rgba(0, 0, 0, 0.65); backdrop-filter: blur(4px); color: #fff; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.5px; z-index: 10;">
                                <span id="currentImageNum">1</span> / {{ $imageCount }}
                            </div>
                        @endif

                        <!-- Tap/Click Navigation Arrows (Only shown when > 1 image as per specification!) -->
                        @if($imageCount > 1)
                            <button type="button" onclick="prevCardImage()" 
                                    style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 50%; background: rgba(0,0,0,0.55); color: #fff; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.2s;"
                                    onmouseover="this.style.background='rgba(0,0,0,0.85)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
                                    title="Previous Image">
                                <i class="fa-solid fa-chevron-left" style="font-size: 0.9rem;"></i>
                            </button>
                            <button type="button" onclick="nextCardImage()" 
                                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 50%; background: rgba(0,0,0,0.55); color: #fff; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.2s;"
                                    onmouseover="this.style.background='rgba(0,0,0,0.85)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
                                    title="Next Image">
                                <i class="fa-solid fa-chevron-right" style="font-size: 0.9rem;"></i>
                            </button>
                        @endif
                    </div>

                    <!-- Thumbnail Strip for Multi-Image Cards -->
                    @if($imageCount > 1)
                        <div style="margin-top: -10px; margin-bottom: 20px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            @foreach($imageUrls as $idx => $img)
                                <div class="card-thumb-item" 
                                     onclick="setCardImage({{ $idx }})" 
                                     data-thumb-idx="{{ $idx }}"
                                     style="width: 48px; height: 48px; border-radius: 8px; overflow: hidden; cursor: pointer; border: 2px solid {{ $idx === 0 ? 'var(--color-primary-blue, #3b82f6)' : 'transparent' }}; opacity: {{ $idx === 0 ? '1' : '0.6' }}; transition: all 0.2s; background: #000;">
                                    <img src="{{ $img }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <!-- STANDARD VIDEO PLAYER -->
                    <div
                        style="width: 100%; border-radius: 12px; overflow: hidden; background: #000; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); aspect-ratio: 9/16; max-height: 480px;">
                        <video src="{{ $video->video_url }}" controls
                            style="width: 100%; height: 100%; object-fit: cover;"></video>
                    </div>
                @endif

                <h2 style="margin: 0; font-size: 1.3rem; color: var(--color-primary-text-light);">{{ $video->caption }}</h2>
                <p style="margin: 6px 0 16px 0; font-size: 0.9rem; color: var(--color-secondary-text);">Uploaded by
                    <strong>{{ $video->seller ? $video->seller->name : 'Unknown Seller' }}</strong></p>

                <div style="display: flex; gap: 8px; align-items: center; justify-content: center; flex-wrap: wrap;">
                    @if ($video->status === 'publish')
                        <span class="status-badge success">Published / Active</span>
                    @elseif($video->status === 'pending')
                        <span class="status-badge warning"
                            style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">Pending Approval</span>
                    @else
                        <span class="status-badge"
                            style="background-color: rgba(255, 255, 255, 0.05); color: var(--text-muted)">Draft</span>
                    @endif

                    @if ($video->isImageCard())
                        <span class="status-badge" style="background-color: rgba(139, 92, 246, 0.15); color: #8b5cf6; font-weight: 600;">
                            <i class="fa-solid fa-images"></i> Image Card ({{ $imageCount }})
                        </span>
                    @else
                        <span class="status-badge" style="background-color: rgba(59, 130, 246, 0.15); color: #3b82f6; font-weight: 600;">
                            <i class="fa-solid fa-video"></i> Video
                        </span>
                    @endif
                </div>
            </div>

            <!-- Thumbnail image preview -->
            @if ($video->thumbnail_url)
                <div
                    style="margin-top: 20px; border-top: 1px solid var(--color-drawer-divider); padding-top: 15px; display: flex; flex-direction: column; align-items: center;">
                    <span
                        style="font-size: 0.8rem; color: var(--color-secondary-text); font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Thumbnail
                        Image</span>
                    <div
                        style="width: 160px; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid var(--color-drawer-divider); background: #f8fafc; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ $video->thumbnail_url }}" alt="Thumbnail"
                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                </div>
            @endif
        </div>

        <!-- RIGHT COLUMN: DETAILS & STATS -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <!-- Video Stats Card -->
            <div class="card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-chart-line"></i> Engagement Analytics
                </h3>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 12px; margin-top: 15px;">
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: var(--color-primary-blue); display: block;">{{ number_format($video->views) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Total Views</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #6366f1; display: block;">{{ number_format($video->unique_views) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Unique Views</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #10b981; display: block;">{{ number_format($video->likes) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Likes</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #f59e0b; display: block;">{{ number_format($video->link_clicks ?: $video->clicks) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Link Clicks</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #ec4899; display: block;">{{ number_format($video->shares) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Shares</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #8b5cf6; display: block;">{{ number_format($video->saves) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Saves / Wishlists</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #06b6d4; display: block;">{{ number_format($video->shnoupon_claims_count) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">Claims</span>
                    </div>
                    <div
                        style="background: var(--color-workspace-bg); padding: 12px; border-radius: 10px; text-align: center; border: 1px solid var(--color-drawer-divider);">
                        <span
                            style="font-size: 1.5rem; font-weight: 700; color: #64748b; display: block;">{{ number_format($video->comments_count) }}</span>
                        <span style="font-size: 0.75rem; color: var(--color-secondary-text);">
                            Comments 
                            @if($video->comments_enabled ?? true)
                                <span class="status-badge success" style="font-size: 0.65rem; padding: 2px 5px;">On</span>
                            @else
                                <span class="status-badge" style="font-size: 0.65rem; padding: 2px 5px; background: #fee2e2; color: #dc2626;">Off</span>
                            @endif
                        </span>
                    </div>
                </div>

                @if ($video->watch_time_seconds > 0)
                    <div
                        style="margin-top: 15px; padding: 10px 15px; background: rgba(59, 130, 246, 0.05); border-radius: 8px; color: var(--color-primary-blue); font-size: 0.9rem; text-align: center;">
                        <i class="fa-solid fa-clock"></i> Cumulative Watch Time:
                        <strong>{{ number_format($video->watch_time_seconds / 60, 2) }} minutes</strong>
                    </div>
                @endif
            </div>

            <!-- Details Card -->
            <div class="card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-circle-info"></i> {{ $video->isImageCard() ? 'Image Card Meta Data' : 'Video Meta Data' }}
                </h3>

                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Media Format</span>
                        <span class="info-value">
                            @if ($video->isImageCard())
                                <span class="status-badge" style="background-color: rgba(139, 92, 246, 0.15); color: #8b5cf6; font-weight: 600;">
                                    <i class="fa-solid fa-images"></i> Image Card ({{ $imageCount }} {{ Str::plural('image', $imageCount) }})
                                </span>
                            @else
                                <span class="status-badge" style="background-color: rgba(59, 130, 246, 0.15); color: #3b82f6; font-weight: 600;">
                                    <i class="fa-solid fa-video"></i> Video
                                </span>
                            @endif
                        </span>
                    </div>
                    {{-- <div class="info-item">
                        <span class="info-label">Associated Seller</span>
                        <span class="info-value">
                            @if ($video->seller)
                                <a href="{{ route('sellers.show', $video->seller_id) }}" style="color: var(--color-primary-blue); font-weight: 600;">{{ $video->seller->name }}</a>
                            @else
                                <span style="color: var(--color-secondary-text);">None</span>
                            @endif
                        </span>
                    </div> --}}
                    <div class="info-item">
                        <span class="info-label">Item Reference</span>
                        <span class="info-value">
                            {{ $video->item_reference ?: 'N/A' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Approved Brand</span>
                        <span class="info-value">
                            @if ($video->brand)
                                <a href="{{ route('admin.brands.show', $video->brand_id) }}"
                                    style="color: var(--color-primary-blue); font-weight: 600;">{{ $video->brand->name }}</a>
                            @else
                                <span style="color: var(--color-secondary-text);">None</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Category</span>
                        <span class="info-value">
                            @if ($video->category)
                                {{ $video->category->name }}
                            @else
                                <span style="color: var(--color-secondary-text);">None</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Price</span>
                        <span class="info-value">{{ $video->price ? '$' . number_format($video->price, 2) : 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Currency</span>
                        <span class="info-value">
                            {{ $video->currency ?: 'GBP' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Location Tag</span>
                        <span class="info-value">{{ $video->location ?: 'N/A' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">18+ Restricted</span>
                        <span class="info-value"
                            style="font-weight: bold; color: {{ $video->age_restriction === 'yes' ? 'var(--color-error)' : '#10b981' }}">
                            @if ($video->age_restriction == '18+')
                                <span style="color:red;font-weight:600;">18+ Only</span>
                            @else
                                <span style="color:#10b981;font-weight:600;">All Ages</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Shnoupon Discount Code</span>
                        <span class="info-value"><code>{{ $video->shnoupon_code ?: 'None' }}</code></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Amazon ASIN</span>
                        <span class="info-value">
                            @if($video->amazon_asin)
                                <code>{{ $video->amazon_asin }}</code> 
                                <a href="https://www.amazon.co.uk/dp/{{ $video->amazon_asin }}/" target="_blank" style="margin-left: 8px; color: #0d6efd;"><i class="fa-solid fa-arrow-up-right-from-square"></i> View on Amazon UK</a>
                            @else
                                None
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Brag Search Keywords</span>
                        <span class="info-value">{{ $video->keywords ?: 'None' }}</span>
                    </div>

                    {{-- <div class="info-item">
                        <span class="info-label">Brag Tag / Tagline</span>
                        <span class="info-value"><code>{{ $video->brags_tag ?: 'None' }}</code></span>
                    </div> --}}

                    {{-- <div class="info-item">
                        <span class="info-label">Text Overlay Caption</span>
                        <span class="info-value">{{ $video->text_overlay ?: 'None' }}</span>
                    </div> --}}

                    @if ($video->whatsapp_number)
                        <div class="info-item">
                            <span class="info-label">WhatsApp Contact</span>
                            <span class="info-value">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $video->whatsapp_number) }}" target="_blank" style="color: #25D366; font-weight: 600;">
                                    <i class="fa-brands fa-whatsapp"></i> {{ $video->whatsapp_number }}
                                </a>
                            </span>
                        </div>
                    @endif
                </div>

                @if ($video->destination_link || $video->product_reviews_link || $video->whatsapp_number)
                    <h3 class="section-title"><i class="fa-solid fa-link"></i> Shoppable & Contact Links</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @if ($video->destination_link)
                            <a href="{{ $video->destination_link }}" target="_blank" class="btn"
                                style="background-color: rgba(59, 130, 246, 0.1); color: var(--color-primary-blue); justify-content: start;">
                                <i class="fa-solid fa-cart-shopping"></i> User Destination Link:
                                {{ $video->destination_link }}
                            </a>
                        @endif
                        @if ($video->whatsapp_number)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $video->whatsapp_number) }}" target="_blank" class="btn"
                                style="background-color: rgba(37, 211, 102, 0.12); color: #25D366; justify-content: start;">
                                <i class="fa-brands fa-whatsapp"></i> Message Seller on WhatsApp:
                                {{ $video->whatsapp_number }}
                            </a>
                        @endif
                        @if ($video->product_reviews_link)
                            <a href="{{ $video->product_reviews_link }}" target="_blank" class="btn"
                                style="background-color: rgba(16, 185, 129, 0.1); color: #10b981; justify-content: start;">
                                <i class="fa-solid fa-comments"></i> Product Reviews Link:
                                {{ $video->product_reviews_link }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($video->isImageCard() && $imageCount > 1)
    <script>
        let currentSlideIdx = 0;
        const totalSlides = {{ $imageCount }};
        const slides = document.querySelectorAll('.card-carousel-slide');
        const thumbs = document.querySelectorAll('.card-thumb-item');
        const counterEl = document.getElementById('currentImageNum');

        function updateCardSlide(newIdx) {
            if (newIdx < 0) newIdx = totalSlides - 1;
            if (newIdx >= totalSlides) newIdx = 0;
            currentSlideIdx = newIdx;

            slides.forEach((s, i) => {
                s.style.display = (i === currentSlideIdx) ? 'block' : 'none';
            });

            thumbs.forEach((t, i) => {
                if (i === currentSlideIdx) {
                    t.style.border = '2px solid #3b82f6';
                    t.style.opacity = '1';
                } else {
                    t.style.border = '2px solid transparent';
                    t.style.opacity = '0.6';
                }
            });

            if (counterEl) counterEl.textContent = (currentSlideIdx + 1);
        }

        function prevCardImage() {
            updateCardSlide(currentSlideIdx - 1);
        }

        function nextCardImage() {
            updateCardSlide(currentSlideIdx + 1);
        }

        function setCardImage(idx) {
            updateCardSlide(idx);
        }
    </script>
    @endif
@endsection
