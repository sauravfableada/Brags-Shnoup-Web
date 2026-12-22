@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Category</h1>
            <p>Update category details and parental association.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <form class="ajax-form" action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="card">
            @if($category->image || $category->icon)
                <div style="margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 20px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 20px;">
                    @if($category->image)
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="profile-avatar" style="width: 60px; height: 60px; border-radius: 8px; background: white; border: 1px solid var(--color-drawer-divider); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <img src="{{ $category->image }}" alt="Category Image" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <div>
                                <span style="font-size: 0.8rem; color: var(--color-secondary-text); display: block;">Current Image</span>
                            </div>
                        </div>
                    @endif

                    @if($category->icon)
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="profile-avatar" style="width: 60px; height: 60px; border-radius: 8px; background: white; border: 1px solid var(--color-drawer-divider); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <img src="{{ $category->icon }}" alt="Category Icon" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <div>
                                <span style="font-size: 0.8rem; color: var(--color-secondary-text); display: block;">Current Icon</span>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-layer-group"></i> Category Information</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text);">Category Name <span style="color: var(--color-error);">*</span></label>
                    <input type="text" name="name" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('name', $category->name) }}">
                    @error('name')
                        <span style="display: block; margin-top: 6px; color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span>Slug</span>
                        @error('slug')
                            <span style="color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="slug" class="form-input" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('slug', $category->slug) }}">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    parent: '{{ old('parent', $category->parent) }}',
                    categories: {{ json_encode(collect($parentCategories)->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'indented_name' => $c->indented_name])->values()) }},
                    get filteredCategories() {
                        return this.search === '' ? this.categories : this.categories.filter(c => 
                            c.indented_name.toLowerCase().includes(this.search.toLowerCase())
                        );
                    },
                    get selectedCategoryText() {
                        if (this.parent == 0 || this.parent == null || this.parent === '') return 'None (Make it a Parent Category)';
                        const c = this.categories.find(x => x.id == this.parent);
                        return c ? c.indented_name : 'None (Make it a Parent Category)';
                    }
                }">
                    <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span>Parent Category</span>
                        @error('parent')
                            <span style="color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="hidden" name="parent" :value="parent">
                    
                    <div style="position: relative; width: 100%;" @click.away="open = false">
                        <div class="form-input"
                             style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);"
                             @click="open = !open">
                            <span x-html="selectedCategoryText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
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
                                    <input type="text" x-model="search" class="form-input" placeholder="Search categories..." style="margin-bottom: 0; width: 100%; padding: 6px 12px 6px 34px !important; border-radius: 4px; border: 1px solid var(--color-drawer-divider); font-size: 0.9rem; box-sizing: border-box; height: 34px; background: var(--color-workspace-bg); color: var(--color-drawer-text);" @keydown.enter.prevent="">
                                </div>
                            </div>
                            
                            <ul style="flex: 1; max-height: 250px; overflow-y: auto; padding: 0; margin: 0; list-style: none; background: var(--color-workspace-bg); box-sizing: border-box;">
                                <li @click="parent = '0'; open = false; search = ''" 
                                    class="custom-select-clear">
                                    <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                    <span style="font-weight: 500;">None (Make it a Parent Category)</span>
                                </li>
                                
                                <template x-for="category in filteredCategories" :key="category.id">
                                    <li @click="parent = category.id; open = false; search = ''" 
                                        class="custom-select-item"
                                        :class="parent == category.id ? 'is-selected' : ''">
                                        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                            <span x-html="category.indented_name" style="font-weight: 600; font-size: 0.95rem;"></span>
                                            <i x-show="parent == category.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                        </div>
                                    </li>
                                </template>
                                
                                <li x-show="filteredCategories.length === 0" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                    <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                    No categories found
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span>Category Image (Optional)</span>
                        @error('image_file')
                            <span style="color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="file" name="image_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-drawer-divider); padding: 8px; background-color: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>
            </div>

            <h3 class="section-title"><i class="fa-solid fa-icons"></i> Media & Details</h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span>Category Icon (Optional)</span>
                        @error('icon_file')
                            <span style="color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="file" name="icon_file" class="form-input" accept="image/*" style="border: 1px solid var(--color-drawer-divider); padding: 8px; background-color: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label class="form-label" style="color: var(--color-drawer-text); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span>Description</span>
                    @error('description')
                        <span style="color: var(--color-error); font-size: 0.8rem; font-weight: 500;">{{ $message }}</span>
                    @enderror
                </label>
                <textarea name="description" class="form-input" rows="4" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);">{{ old('description', $category->description) }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 24px;">
                <a href="{{ route('admin.categories.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
