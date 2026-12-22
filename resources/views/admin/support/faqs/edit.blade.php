@extends('layouts.admin')

@section('content')
<div class="page-header" style="margin-bottom: 25px;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('admin.support.faqs.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Help Topics
        </a>
        <div class="page-title">
            <h1 style="margin: 0;">Edit Help Topic: {{ $faq->title }}</h1>
            <p style="margin: 4px 0 0 0; color: #64748b;">Update topic parameters, keywords, and chatbot response for SHNOUP users.</p>
        </div>
    </div>
</div>

<form action="{{ route('admin.support.faqs.update', $faq->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card" style="padding: 30px; border-radius: 12px; max-width: 900px; margin: 0 auto;">
        <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-pen-to-square" style="color: var(--color-primary-blue);"></i> Edit Topic Details
        </h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Topic Title <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" value="{{ old('title', $faq->title) }}" class="form-input" placeholder="e.g. How to use SHNOUP" required style="width: 100%; height: 42px; border-radius: 8px;">
                @error('title')
                    <span style="color: #ef4444; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Topic Slug (Code identifier)</label>
                <input type="text" name="topic_slug" value="{{ old('topic_slug', $faq->topic_slug) }}" class="form-input" placeholder="e.g. how_to_use" style="width: 100%; height: 42px; border-radius: 8px;">
                @error('topic_slug')
                    <span style="color: #ef4444; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Trigger Keywords (Comma separated)</label>
            <input type="text" name="keywords" value="{{ old('keywords', $faq->keywords) }}" class="form-input" placeholder="e.g. how to use, how shnoup works, guide, tutorial, about shnoup" style="width: 100%; height: 42px; border-radius: 8px;">
            <span style="font-size: 0.78rem; color: #64748b; margin-top: 4px; display: block;">Chatbot matches incoming messages against these keywords to trigger this topic automatically.</span>
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Chatbot Reply Message <span style="color: #ef4444;">*</span></label>
            <textarea name="reply" rows="6" class="form-input" placeholder="Write the response text or Markdown message for users..." required style="width: 100%; padding: 12px; border-radius: 8px; line-height: 1.5;">{{ old('reply', $faq->reply) }}</textarea>
            @error('reply')
                <span style="color: #ef4444; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 25px;">
            <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Quick Reply Button Suggestions (Comma separated)</label>
            <input type="text" name="quick_replies" value="{{ old('quick_replies', $faq->quick_replies) }}" class="form-input" placeholder="e.g. Finding deals, Browse Brands, Contact Support" style="width: 100%; height: 42px; border-radius: 8px;">
            <span style="font-size: 0.78rem; color: #64748b; margin-top: 4px; display: block;">Buttons displayed below the chatbot message for instant follow-up options.</span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; align-items: center;">
            <div>
                <label class="form-label" style="display: block; font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 6px;">Display Order (Sort Order)</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order) }}" class="form-input" placeholder="0" style="width: 100%; height: 42px; border-radius: 8px;">
            </div>

            <div>
                <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; color: #334155; font-size: 0.9rem; cursor: pointer; margin-top: 24px;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--color-primary-blue);">
                    Enable this Help Topic in Chatbot Menu & Search
                </label>
            </div>
        </div>

        <div style="display: flex; gap: 15px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
            <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-rotate"></i> Update Help Topic
            </button>
            <a href="{{ route('admin.support.faqs.index') }}" class="btn btn-secondary" style="text-decoration: none;">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection
