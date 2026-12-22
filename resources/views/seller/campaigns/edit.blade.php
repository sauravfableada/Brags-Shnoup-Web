@extends('layouts.admin')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Edit Campaign</h1>
        <p>Update the details of your boost campaign.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('seller.campaigns.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
    </div>
</div>

@if(session('error'))
<div class="alert alert-danger" style="margin-bottom: 24px;">
    <i class="fa-solid fa-triangle-exclamation"></i>
    {{ session('error') }}
</div>
@endif

<div class="card">
    <form action="{{ route('seller.campaigns.update', $campaign->id) }}" method="POST" class="ajax-form" novalidate>
        @csrf
        @method('PUT')
        <input type="hidden" name="start_date" value="{{ date('Y-m-d') }}">
        
        <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label class="form-label" style="font-weight: 700; color: #111827; margin-bottom: 8px; display: block;">Campaign Name <span style="color: #ef4444;">*</span></label>
                <input type="text" name="campaign_name" placeholder="Enter campaign name..." value="{{ old('campaign_name', $campaign->name) }}" required class="form-input @error('campaign_name') is-invalid @enderror" style="width: 100%;">
                @error('campaign_name')
                    <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" style="font-weight: 700; color: #111827; margin-bottom: 8px; display: block;">Boost Plan <span style="color: #ef4444;">*</span> <span style="font-weight: normal; color: #6b7280; font-size: 12px;">(Cannot be changed)</span></label>
                <input type="hidden" name="boost_plan_id" id="boost_plan_id" value="{{ $campaign->boost_plan_id }}">
                <select disabled class="form-select" style="width: 100%; opacity: 1;">
                    @php
                        $planExists = $plans->contains('id', $campaign->boost_plan_id);
                    @endphp
                    @if(!$planExists)
                        <option value="{{ $campaign->boost_plan_id }}" selected>{{ $campaign->boost_plan ?: 'Legacy Plan' }} - £{{ number_format($campaign->budget, 2) }}</option>
                    @endif
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" data-max="{{ $plan->allowed_categories }}" {{ $plan->id == $campaign->boost_plan_id ? 'selected' : '' }}>{{ $plan->name }} - £{{ number_format($plan->price, 2) }} ({{ $plan->duration_days }} Days) [Max {{ $plan->allowed_categories === 999 || $plan->allowed_categories === 0 ? 'Unlimited' : $plan->allowed_categories }} Categories]</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <label class="form-label" style="font-weight: 700; color: #111827; margin: 0;">Target Categories <span style="color: #ef4444;">*</span></label>
                    <div style="display: flex; gap: 8px; font-size: 0.8rem;">
                        <button type="button" id="btn-select-all-categories" style="background: none; border: none; color: #10B981; font-weight: 600; cursor: pointer; padding: 0; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-check-double"></i> Select All
                        </button>
                        <span style="color: #cbd5e1;">|</span>
                        <button type="button" id="btn-deselect-all-categories" style="background: none; border: none; color: #ef4444; font-weight: 600; cursor: pointer; padding: 0; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-xmark"></i> Deselect All
                        </button>
                    </div>
                </div>
                <select name="category_ids[]" id="category_ids" multiple required class="form-select select2-dropdown @error('category_ids') is-invalid @enderror" style="width: 100%;">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_ids')
                    <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" style="font-weight: 700; color: #111827; margin-bottom: 8px; display: block;">SHNOUPON Code (Optional)</label>
                <input type="text" name="shnoupon_code" placeholder="Enter code..." value="{{ old('shnoupon_code', $campaign->shnoupon_code) }}" class="form-input @error('shnoupon_code') is-invalid @enderror" style="width: 100%;">
                @error('shnoupon_code')
                    <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label class="form-label" style="font-weight: 700; color: #111827; margin-bottom: 8px; display: block;">Select Videos <span style="color: #ef4444;">*</span> <span style="font-weight: normal; color: #6b7280; font-size: 12px;">(Only Approved & Published)</span></label>
            <select name="video_ids[]" id="video_ids" multiple required class="form-select select2-dropdown @error('video_ids') is-invalid @enderror" style="width: 100%;">
                @foreach($videos as $video)
                    <option value="{{ $video->id }}" data-category-id="{{ $video->category_id }}" {{ in_array($video->id, $selectedVideos) ? 'selected' : '' }}>{{ $video->caption ?: 'SHNOUP #'.$video->id }}</option>
                @endforeach
            </select>
            <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 5px;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple videos.</div>
            @error('video_ids')
                <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions" style="margin-top: 30px; display: flex; gap: 10px; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<!-- Select2 CSS CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
    .form-input, .form-select {
        height: 42px !important;
    }
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--multiple {
        background-color: var(--color-input-bg) !important;
        border: 1px solid var(--color-input-border) !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        min-height: 42px !important;
        max-height: 120px !important;
        overflow-y: auto !important;
        display: flex;
        align-items: flex-start;
        flex-wrap: wrap;
    }
    .select2-container--default .select2-search--inline .select2-search__field {
        margin-top: 0 !important;
        height: 24px !important;
        line-height: 24px !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
        margin-bottom: 0 !important;
        padding: 0 !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: var(--color-input-focus) !important;
        box-shadow: 0 0 0 3px rgba(43, 158, 245, 0.2) !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: rgba(43, 158, 245, 0.1);
        border: 1px solid rgba(43, 158, 245, 0.3);
        color: var(--color-primary-blue);
        border-radius: 4px;
        padding: 4px 10px;
        margin-top: 4px;
        margin-bottom: 4px;
        display: inline-flex;
        flex-direction: row-reverse;
        align-items: center;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: var(--color-primary-blue);
        margin-right: 0;
        margin-left: 8px;
        border-right: none;
        border-left: 1px solid rgba(43, 158, 245, 0.3);
        padding-right: 0;
        padding-left: 8px;
        position: relative;
    }
    .select2-dropdown {
        background-color: var(--color-input-bg);
        border: 1px solid var(--color-input-border);
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--color-primary-blue);
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: rgba(43, 158, 245, 0.2);
        color: var(--color-primary-text-light);
    }
    select.is-invalid + .select2-container .select2-selection {
        border-color: #ef4444 !important;
    }
    input.is-invalid, select.is-invalid, .form-input.is-invalid, .form-select.is-invalid {
        border-color: #ef4444 !important;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Remove validation errors on user input only
        $('input, select').not('.select2-dropdown').on('input change', function(e) {
            if (e.originalEvent) { // Only if triggered by a real user event
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').hide();
            }
        });
        
        // Remove errors for select2 specifically when user selects/unselects
        $('select.select2-dropdown').on('select2:select select2:unselect', function() {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').hide();
        });

        let categorySelect = $('#category_ids').select2({
            placeholder: "Select categories..."
        });
        
        // Dynamic filtering of videos based on selected categories
        let allVideos = $('#video_ids option').clone();

        let videoSelect = $('#video_ids').select2({
            placeholder: "Select videos to boost..."
        });

        $('#boost_plan_id').on('change', function() {
            let maxCats = $(this).find('option:selected').data('max');
            if (maxCats && maxCats !== 999) {
                categorySelect.select2('destroy');
                categorySelect.select2({
                    placeholder: "Select categories...",
                    maximumSelectionLength: maxCats
                });

                let currentSelection = categorySelect.val();
                if (currentSelection && currentSelection.length > maxCats) {
                    categorySelect.val(currentSelection.slice(0, maxCats)).trigger('change');
                }
            } else {
                categorySelect.select2('destroy');
                categorySelect.select2({
                    placeholder: "Select categories..."
                });
            }
        });

        $('#category_ids').on('change', function() {
            let selectedCategories = $(this).val(); 
            let currentVideos = $('#video_ids').val() || [];

            // Destroy Select2 before modifying DOM
            if ($('#video_ids').hasClass("select2-hidden-accessible")) {
                $('#video_ids').select2('destroy');
            }

            $('#video_ids').empty();

            if (!selectedCategories || selectedCategories.length === 0) {
                $('#video_ids').append(allVideos.clone());
            } else {
                allVideos.each(function() {
                    let catId = $(this).data('category-id');
                    if (catId && selectedCategories.includes(catId.toString())) {
                        $(this).clone().appendTo('#video_ids');
                    }
                });
            }

            // Re-initialize Select2
            videoSelect = $('#video_ids').select2({
                placeholder: "Select videos to boost..."
            });

            $('#video_ids').val(currentVideos).trigger('change');
        });
        
        // Trigger changes on load
        // Trigger initialization manually since input is hidden
        let planInput = $('#boost_plan_id');
        let selectedOption = $('select[disabled] option:selected');
        let maxCats = selectedOption.data('max');
        if (maxCats && maxCats !== 999) {
            categorySelect.select2('destroy');
            categorySelect.select2({
                placeholder: "Select categories...",
                maximumSelectionLength: maxCats
            });
        }
        
        // Initial filter of videos based on selected categories
        let selectedCategories = $('#category_ids').val(); 
        if (selectedCategories && selectedCategories.length > 0) {
            let currentVideos = $('#video_ids').val() || [];

            if ($('#video_ids').hasClass("select2-hidden-accessible")) {
                $('#video_ids').select2('destroy');
            }

            $('#video_ids').empty();
            allVideos.each(function() {
                let catId = $(this).data('category-id');
                if (catId && selectedCategories.includes(catId.toString())) {
                    $(this).clone().appendTo('#video_ids');
                }
            });

            videoSelect = $('#video_ids').select2({
                placeholder: "Select videos to boost..."
            });

            $('#video_ids').val(currentVideos).trigger('change');
        }
        $('#btn-select-all-categories').on('click', function(e) {
            e.preventDefault();
            let $select = $('#category_ids');
            let max = $('#boost_plan_id').find('option:selected').data('max');
            let allValues = [];
            $select.find('option').each(function() {
                if ($(this).val()) {
                    allValues.push($(this).val());
                }
            });
            if (max && max !== 999 && max > 0 && allValues.length > max) {
                allValues = allValues.slice(0, max);
            }
            $select.val(allValues).trigger('change');
        });

        $('#btn-deselect-all-categories').on('click', function(e) {
            e.preventDefault();
            $('#category_ids').val([]).trigger('change');
        });

        if ($('#category_ids').val()) {
            $('#category_ids').trigger('change');
        }
    });
</script>
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection