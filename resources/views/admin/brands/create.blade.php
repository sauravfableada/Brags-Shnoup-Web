@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Add New Brand</h1>
            <p>Create a new system brand for products and videos.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.brands.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        
        <input type="hidden" name="status" value="publish">

        <div class="card">
            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-tag"></i> Brand Details</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">UK Trademark Name <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="name" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('name') }}" required>
                    @error('name')
                        <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">UK Trademark Number</label>
                    <input type="text" name="trademark_number" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('trademark_number') }}">
                    @error('trademark_number')
                        <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" style="color: var(--color-drawer-text);">Description</label>
                    <textarea name="description" class="form-input" rows="4" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); height: auto;">{{ old('description') }}</textarea>
                    @error('description')
                        <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if(auth()->user()->role === 'administrator')
            <h3 class="section-title"><i class="fa-solid fa-user-tie"></i> Seller Details</h3>
            <div class="form-grid">
                <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    seller_id: '{{ old('seller_id') }}',
                    sellers: {{ json_encode($sellers) }},
                    get filteredSellers() {
                        return this.search === '' ? this.sellers : this.sellers.filter(s => 
                            s.name.toLowerCase().includes(this.search.toLowerCase()) || 
                            (s.email && s.email.toLowerCase().includes(this.search.toLowerCase()))
                        );
                    },
                    get selectedSellerText() {
                        if (!this.seller_id) return '-- Select an Approved Seller --';
                        const s = this.sellers.find(x => x.id == this.seller_id);
                        return s ? s.name : '-- Select an Approved Seller --';
                    }
                }">
                    <label class="form-label" style="color: var(--color-drawer-text);">Select Seller <span style="color: var(--color-error);">*</span></label>
                    <input type="hidden" name="seller_id" :value="seller_id">
                    
                    <div style="position: relative; width: 100%;" @click.away="open = false">
                        <div class="form-input"
                             style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                             @click="open = !open">
                            <span x-html="selectedSellerText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
                            <i class="fa-solid fa-chevron-down" style="color: #6c757d; font-size: 0.8em; margin-left: 10px;"></i>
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
                        <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            @endif

            <h3 class="section-title"><i class="fa-solid fa-box-open"></i> Physical products</h3>
            <div style="margin-bottom: 20px;">
                <ul class="info-list" style="color: var(--color-drawer-text); font-size: 0.9rem; padding-left: 20px;">
                    <li>Upload real, unedited photographs.</li>
                    <li>Ensure brand name (matching Trademark Name exactly) is clearly visible.</li>
                    <li>Minimum of 4 Photos - displaying all sides of product & packaging.</li>
                </ul>
            </div>
            
            <div class="form-group">
                <input type="file" name="image_file[]" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); padding: 8px;" multiple accept="image/*">
                @error('image_file')
                    <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="section-title"><i class="fa-solid fa-globe"></i> Services</h3>
            <div class="form-group">
                <label class="form-label" style="color: var(--color-drawer-text);">Provide a link to your website (brand name should match Registered Trademark name exactly)</label>
                <input type="url" name="website_link" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('website_link') }}">
                @error('website_link')
                    <div style="color: var(--color-error); font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.brands.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Save New Brand
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
