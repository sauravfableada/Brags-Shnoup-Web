@extends('layouts.admin')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--multiple {
            background-color: var(--color-workspace-bg);
            border: 1px solid var(--color-drawer-divider);
            border-radius: 6px;
            padding: 4px;
            min-height: 44px;
            max-height: 120px;
            overflow-y: auto;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: rgba(43, 158, 245, 0.1);
            border: 1px solid rgba(43, 158, 245, 0.3);
            color: var(--color-primary-blue);
            border-radius: 4px;
            padding: 4px 10px;
            margin-top: 4px;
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
            background-color: var(--color-workspace-bg);
            border: 1px solid var(--color-drawer-divider);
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

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Create New Boost Campaign</h1>
            <p>Manually create a video boost campaign for a seller.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.campaigns.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('admin.campaigns.store') }}" method="POST" class="ajax-form" novalidate>
            @csrf
            
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    seller_id: '{{ old('seller_id') }}',
                    sellers: {{ json_encode($sellers->map(fn($u) => ['id' => $u->id, 'name' => $u->name, 'email' => $u->email])->values()) }},
                    get filteredSellers() {
                        return this.search === '' ? this.sellers : this.sellers.filter(s => 
                            s.name.toLowerCase().includes(this.search.toLowerCase()) || 
                            (s.email && s.email.toLowerCase().includes(this.search.toLowerCase()))
                        );
                    },
                    get selectedSellerText() {
                        if (!this.seller_id) return 'Select Seller';
                        const s = this.sellers.find(x => x.id == this.seller_id);
                        return s ? `${s.name} (${s.email})` : 'Select Seller';
                    }
                }"
                x-init="$watch('seller_id', value => {
                    // Dispatch change event so Select2 for videos can update
                    $nextTick(() => {
                        let event = new Event('change', { bubbles: true });
                        document.getElementById('seller_id_hidden').dispatchEvent(event);
                        // Also trigger jQuery change for Select2 compat if needed
                        if(typeof $ !== 'undefined') $('#seller_id_hidden').trigger('change');
                    });
                })">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Seller <span style="color: #ef4444;">*</span></label>
                    <input type="hidden" name="seller_id" id="seller_id_hidden" :value="seller_id">
                    
                    <div style="position: relative; width: 100%;" @click.away="open = false">
                        <div class="form-select @error('seller_id') is-invalid @enderror"
                             style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; height: auto;"
                             @click="open = !open">
                            <span x-html="selectedSellerText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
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
                                    <input type="text" x-model="search" class="form-input" placeholder="Search sellers..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                                </div>
                            </div>
                            
                            <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                                <li @click="seller_id = ''; open = false; search = ''" 
                                    class="custom-select-clear">
                                    <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                    <span style="font-weight: 500;">Clear Selection</span>
                                </li>
                                
                                <template x-for="seller in filteredSellers" :key="seller.id">
                                    <li @click="seller_id = seller.id; open = false; search = ''" 
                                        class="custom-select-item"
                                        :class="seller_id == seller.id ? 'is-selected' : ''">
                                        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                            <div>
                                                <span x-html="seller.name" style="font-weight: 600; font-size: 0.95rem;"></span>
                                                <span x-show="seller.email" x-html="seller.email" style="display: block; font-size: 0.8rem; color: #64748b; margin-top: 2px;"></span>
                                            </div>
                                            <i x-show="seller_id == seller.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                        </div>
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
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Campaign Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Summer Boost 2026">
                    @error('name')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Boost Plan <span style="color: #ef4444;">*</span></label>
                    <select name="boost_plan_id" class="form-select @error('boost_plan_id') is-invalid @enderror">
                        <option value="">Select Plan</option>
                        @foreach($boostPlans as $plan)
                            <option value="{{ $plan->id }}" {{ old('boost_plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }} (£{{ number_format($plan->price, 2) }})</option>
                        @endforeach
                    </select>
                    @error('boost_plan_id')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Status <span style="color: #ef4444;">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused" {{ old('status') == 'paused' ? 'selected' : '' }}>Paused</option>
                        <option value="ended" {{ old('status') == 'ended' ? 'selected' : '' }}>Ended</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Budget (GBP) <span style="color: #ef4444;">*</span></label>
                    <input type="number" step="0.01" name="budget" class="form-input @error('budget') is-invalid @enderror" value="{{ old('budget') }}" placeholder="50.00">
                    @error('budget')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Start Date <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="start_date" class="form-input @error('start_date') is-invalid @enderror" value="{{ old('start_date') ? \Carbon\Carbon::parse(old('start_date'))->format('Y-m-d') : '' }}">
                    @error('start_date')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">End Date <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="end_date" class="form-input @error('end_date') is-invalid @enderror" value="{{ old('end_date') ? \Carbon\Carbon::parse(old('end_date'))->format('Y-m-d') : '' }}">
                    @error('end_date')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label class="form-label" style="color: var(--color-drawer-text); margin: 0;">Target Categories <span style="color: #ef4444;">*</span></label>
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
                    <select name="category_ids[]" id="category_ids" multiple required class="form-select @error('category_ids') is-invalid @enderror" style="width: 100%;">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ in_array($category->id, old('category_ids', [])) ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_ids')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">SHNOUPON Code (Optional)</label>
                    <input type="text" name="shnoupon_code" placeholder="Enter code..." class="form-input @error('shnoupon_code') is-invalid @enderror" value="{{ old('shnoupon_code') }}" style="width: 100%;">
                    @error('shnoupon_code')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); margin-bottom: 8px; display: block;">Videos <span style="color: #ef4444;">*</span> <span style="color: var(--color-secondary-text); font-size: 0.8rem;">(Select multiple)</span></label>
                    <select name="video_ids[]" id="video_ids" class="form-select @error('video_ids') is-invalid @enderror" multiple required>
                        <option value="" disabled>Please select a seller first</option>
                    </select>
                    <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 5px;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple videos.</div>
                    @error('video_ids')
                        <div class="invalid-feedback" style="display:block; color: #ef4444; font-size: 0.85rem; margin-top: 4px;"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group" style="margin-top: 10px; margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--color-drawer-text);">
                    <input type="checkbox" name="process_payment" value="1" style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-weight: 600;">Redirect to Stripe Checkout (Generate Payment Link)</span>
                </label>
                <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 4px; padding-left: 26px;">
                    Check this box if you want to generate a Stripe payment link for this campaign instead of creating it manually.
                </div>
            </div>

            <div class="form-actions" style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Campaign
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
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
    });
</script>
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Remove validation errors on user input only
        $('input, select').not('.select2-hidden-accessible').on('input change', function(e) {
            if (e.originalEvent) { // Only if triggered by a real user event
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').hide();
            }
        });
        
        // Remove errors for select2 specifically when user selects/unselects
        $('select.select2-hidden-accessible').on('select2:select select2:unselect', function() {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').hide();
        });

        $('#video_ids').select2({
            placeholder: "Select videos",
            allowClear: true,
            width: '100%'
        });

        let categorySelect = $('#category_ids').select2({
            placeholder: "Select categories...",
            width: '100%'
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const sellerSelect = document.getElementById('seller_id_hidden');
        const videosSelect = document.getElementById('video_ids');
        
        const oldVideoIds = @json(old('video_ids', []));
        const oldSellerId = '{{ old('seller_id') }}';
        let fetchedVideos = [];
        let isFirstRender = true;
        
        function renderVideos() {
            const selectedCats = $('#category_ids').val() || [];
            let currentSelectedVideos = $('#video_ids').val() || [];
            
            if (isFirstRender && (!currentSelectedVideos || currentSelectedVideos.length === 0)) {
                currentSelectedVideos = oldVideoIds;
            }
            isFirstRender = false;

            if ($('#video_ids').hasClass('select2-hidden-accessible')) {
                $('#video_ids').select2('destroy');
            }
            videosSelect.innerHTML = '';

            let filtered = fetchedVideos;
            if (selectedCats.length > 0) {
                filtered = fetchedVideos.filter(v => selectedCats.includes(v.category_id ? v.category_id.toString() : ''));
            }

            if (filtered.length === 0) {
                videosSelect.innerHTML = '<option value="" disabled>No videos match selected categories</option>';
            } else {
                filtered.forEach(video => {
                    const option = document.createElement('option');
                    option.value = video.id;
                    option.textContent = `#${video.id} - ${video.caption || 'No Caption'}`;
                    if (currentSelectedVideos.includes(video.id.toString()) || currentSelectedVideos.includes(video.id) || currentSelectedVideos.includes(Number(video.id))) {
                        option.selected = true;
                    }
                    videosSelect.appendChild(option);
                });
            }

            $('#video_ids').select2({
                placeholder: "Select videos",
                allowClear: true,
                width: '100%'
            }).trigger('change');
        }

        $('#category_ids').on('change', function() {
            renderVideos();
        });
        
        function fetchVideos(sellerId, selectedVideos = []) {
            if (!sellerId) {
                videosSelect.innerHTML = '<option value="" disabled>Please select a seller first</option>';
                return;
            }
            if ($('#video_ids').hasClass('select2-hidden-accessible')) {
                $('#video_ids').select2('destroy');
            }
            
            videosSelect.innerHTML = '<option value="" disabled>Loading videos...</option>';
            
            fetch(`/admin/campaigns/seller-videos/${sellerId}`)
                .then(response => response.json())
                .then(data => {
                    fetchedVideos = data;
                    renderVideos();
                    
                    // Remove errors on load if videos are selected
                    if (selectedVideos.length > 0) {
                        $('#video_ids').removeClass('is-invalid');
                        $('#video_ids').siblings('.invalid-feedback').hide();
                    }
                })
                .catch(error => {
                    console.error('Error fetching videos:', error);
                    videosSelect.innerHTML = '<option value="" disabled>Error loading videos</option>';
                    $('#video_ids').select2({ placeholder: "Select videos", allowClear: true, width: '100%' }).trigger('change');
                });
        }
        
        sellerSelect.addEventListener('change', function() {
            fetchVideos(this.value);
        });
        
        if (oldSellerId) {
            fetchVideos(oldSellerId, oldVideoIds);
        }
    });
</script>
@endsection
