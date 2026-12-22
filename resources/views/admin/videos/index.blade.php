@extends('layouts.admin')

@section('content')
    <style>
        button.btn.toggle-details.d-md-none {
            background: transparent;
            color: #2B9EF5;
            border: 2px solid #2B9EF5;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.2s ease;
        }

        button.btn.toggle-details.d-md-none.expanded {
            background: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        .dt-hasChild td {
            border-bottom: none !important;
        }

        .mobile-details-row td {
            padding: 0 !important;
            border-bottom: none !important;
        }

        .mobile-details-wrapper {
            padding: 15px 20px;
            background-color: #f8fafc;
            border-left: 3px solid #2B9EF5;
        }

        .mobile-detail-item {
            display: flex;
            flex-direction: column;
            margin-bottom: 12px;
        }

        .mobile-detail-item:last-child {
            margin-bottom: 0;
        }

        .mobile-detail-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--color-secondary-text);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .mobile-detail-value {
            font-size: 0.9rem;
            color: var(--color-primary-text);
        }
        
        @media (min-width: 768px) {
            .d-md-none {
                display: none !important;
            }
        }

        @media (max-width: 767px) {
            .hide-mobile {
                display: none !important;
            }
            .desktop-actions {
                display: none !important;
            }
            .page-header {
                padding: 15px;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 16px;
            }
            .page-actions, .page-actions .btn {
                width: 100%;
            }
            #videos-search-form {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
            }
            #videos-search-form select,
            #videos-search-form .form-input,
            #videos-search-form > div {
                width: 100% !important;
                max-width: none !important;
            }
            .video-status-select {
                width: 100% !important;
                max-width: none !important;
            }
        }
    </style>

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Video Moderation & Submissions</h1>
            <p>Review and moderate uploaded videos, shoppable links, and user flagging status across the platform.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add New Video
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Videos
            </div>

            <form action="{{ route('admin.videos.index') }}" method="GET" id="videos-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; flex: 1; gap: 12px; margin-left: auto;">

                <select name="category_id" class="form-input filter-select"
                    style="height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text); padding: 0 12px;     width: auto;">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-input filter-select"
                    style="height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text); padding: 0 12px;     width: auto;">
                    <option value="">All Statuses</option>
                    <option value="publish" {{ request('status') == 'publish' ? 'selected' : '' }}>Published</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>

                <select name="media_type" class="form-input filter-select"
                    style="height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text); padding: 0 12px; width: auto;">
                    <option value="">All Formats</option>
                    <option value="video" {{ request('media_type') === 'video' ? 'selected' : '' }}>Videos</option>
                    <option value="image" {{ request('media_type') === 'image' ? 'selected' : '' }}>Image Cards</option>
                    <option value="web" {{ request('media_type') === 'web' ? 'selected' : '' }}>Web Cards</option>
                </select>

                <div style="position: relative; width: 250px;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" class="form-input" id="videos-search-input"
                        placeholder="Search by brand, seller..." value="{{ request('search') }}"
                        style="
                            width: 100%;
                            height: 38px;
                            padding-left: 36px;
                            border-radius: 8px;
                            border: 1px solid var(--color-drawer-divider);
                            background: var(--color-workspace-bg);
                            color: var(--color-drawer-text);
                                width: auto;
                        ">
                </div>

                @if (request('search') || request('category_id') || request('status') || request('media_type'))
                    <a href="{{ route('admin.videos.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div id="table-container" style="overflow-x: hidden;">
            <table class="admin-table" id="videosTable" style="margin: 0; width: 100%; word-break: break-word;">
                <thead>
                    <tr>
                        <th style="padding: 12px 20px;">VIDEO ID</th>
                        @if(auth()->user()->role !== 'seller')
                           <th class="hide-mobile">SELLER</th>
                        @endif
                        <th class="hide-mobile">BRAND</th>
                        <th class="hide-mobile">CATEGORY</th>
                        <th>DETAILS</th>
                        <th class="hide-mobile">STATUS</th>
                        <th class="hide-mobile">UPLOADED</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $index => $vid)
                        <tr>
                            <td style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                #{{ $vid->id }}
                            </td>
                            @if(auth()->user()->role !== 'seller')
                                <td class="hide-mobile">
                                    @if($vid->seller)
                                        <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                            {{ $vid->seller->name }}
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                            {{ $vid->seller->email }}
                                        </div>
                                    @else
                                        <span style="color: var(--color-secondary-text);">Unknown</span>
                                    @endif
                                </td>
                            @endif
                            <td class="hide-mobile">
                                <span style="color: var(--color-primary-text-light); font-weight: 500;">
                                    {{ $vid->brand ? $vid->brand->name : 'N/A' }}
                                </span>
                            </td>
                            <td class="hide-mobile">
                                <span style="color: var(--color-primary-text-light); font-weight: 500;">
                                    {{ $vid->category ? $vid->category->name : 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div style="max-width: 250px;">
                                    <div style="margin-bottom: 4px;">
                                        @if($vid->isWebCard())
                                            <span class="status-badge" style="background-color: rgba(14, 165, 233, 0.12); color: #0284c7; font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-solid fa-globe"></i> Web Card ({{ $vid->website_domain ?: 'Web' }})
                                            </span>
                                        @elseif($vid->isImageCard())
                                            <span class="status-badge" style="background-color: rgba(139, 92, 246, 0.12); color: #8b5cf6; font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-solid fa-images"></i> Image Card ({{ is_array($vid->image_attachment_ids) ? count($vid->image_attachment_ids) : 1 }})
                                            </span>
                                        @else
                                            <span class="status-badge" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-solid fa-video"></i> Video
                                            </span>
                                        @endif
                                    </div>
                                    <strong style="display: block; color: var(--color-primary-text-light); font-weight: 600;">
                                        {{ Str::limit($vid->caption, 40) ?: 'No Caption' }}
                                    </strong>
                                    <small style="color: var(--color-secondary-text); display: block; margin-top: 4px; line-height: 1.4;">
                                        <i class="fa-solid fa-eye" style="font-size:0.75rem;"></i> {{ number_format($vid->views) }} | 
                                        <i class="fa-solid fa-heart" style="font-size:0.75rem;"></i> {{ number_format($vid->likes) }} | 
                                        <i class="fa-solid fa-arrow-pointer" style="font-size:0.75rem;"></i> {{ number_format($vid->link_clicks ?: $vid->clicks) }} | 
                                        <i class="fa-solid fa-comment" style="font-size:0.75rem;"></i> {{ $vid->comments_enabled ? 'On' : 'Off' }}
                                    </small>
                                    @if($vid->destination_link)
                                    <small style="color: var(--color-secondary-text); display: block; margin-top: 2px;">
                                        <a href="{{ $vid->destination_link }}" target="_blank" 
                                            style="color: var(--color-primary-blue); text-decoration: none; word-break: break-all;">
                                            <i class="fa-solid fa-link" style="font-size:0.7rem;"></i> {{ Str::limit($vid->destination_link, 30) }}
                                        </a>
                                    </small>
                                    @endif
                                    @if($vid->is_onboarding_demo)
                                        <div style="margin-top: 6px;">
                                            <span class="status-badge" 
                                                style="background-color: rgba(168, 85, 247, 0.15); color: #9333ea; font-size: 0.75rem; padding: 4px 8px; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; font-weight: 600;" 
                                                title="Onboarding Demonstration Video Step {{ $vid->onboarding_order }}">
                                                <i class="fa-solid fa-graduation-cap"></i> Onboarding Step {{ $vid->onboarding_order }}: {{ match((int)$vid->onboarding_order) { 1 => 'Scroll', 2 => 'Wishlist', 3 => 'Basket', default => '' } }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($vid->reports->count() > 0)
                                        <div style="margin-top: 8px;">
                                            <span class="status-badge" 
                                                style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 0.75rem; padding: 4px 8px; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px;" 
                                                title="Flagged reasons: {{ $vid->reports->pluck('reason')->unique()->implode(', ') }}">
                                                <i class="fa-solid fa-triangle-exclamation"></i> Flagged ({{ $vid->reports->count() }})
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="hide-mobile">
                                @if(auth()->user()->role === 'administrator')
                                <form action="{{ route('admin.videos.update-status', $vid->id) }}" method="POST" style="display: inline;" class="video-status-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select video-status-select"
                                        style="padding: 6px 30px 6px 10px !important; background-position: right 10px center !important; font-size: 0.85rem; width: auto; max-width: 120px; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); cursor: pointer;">
                                        <option value="publish" {{ $vid->status === 'publish' ? 'selected' : '' }}>Published</option>
                                        <option value="pending" {{ $vid->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="draft" {{ $vid->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.videos.set-onboarding-demo', $vid->id) }}" method="POST" style="display: inline-block; margin-top: 6px;" class="onboarding-demo-form">
                                    @csrf
                                    <select name="onboarding_order" class="form-select onboarding-demo-select"
                                        style="padding: 4px 26px 4px 8px !important; background-position: right 8px center !important; font-size: 0.78rem; width: auto; max-width: 135px; border-radius: 6px; background-color: rgba(168, 85, 247, 0.08); border: 1px solid rgba(168, 85, 247, 0.3); color: #7e22ce; font-weight: 600; cursor: pointer;"
                                        title="Set as Onboarding Demonstration Video">
                                        <option value="0" {{ !$vid->is_onboarding_demo ? 'selected' : '' }}>Not Onboarding</option>
                                        <option value="1" {{ $vid->is_onboarding_demo && $vid->onboarding_order == 1 ? 'selected' : '' }}>Step 1 (Scroll)</option>
                                        <option value="2" {{ $vid->is_onboarding_demo && $vid->onboarding_order == 2 ? 'selected' : '' }}>Step 2 (Wishlist)</option>
                                        <option value="3" {{ $vid->is_onboarding_demo && $vid->onboarding_order == 3 ? 'selected' : '' }}>Step 3 (Basket)</option>
                                    </select>
                                </form>
                                @else
                                    <span style="padding: 6px 12px; font-size: 0.85rem; width: auto; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); display: inline-block; color: var(--color-primary-text-light);">
                                        @if($vid->status === 'publish') Published
                                        @elseif($vid->status === 'pending') Pending
                                        @else Draft
                                        @endif
                                    </span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ $vid->created_at->format('d M Y') }}
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <button class="btn toggle-details d-md-none" type="button" style="margin-right:8px;">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.videos.show', $vid->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);"
                                        title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.videos.edit', $vid->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);"
                                        title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.videos.destroy', $vid->id) }}" method="POST"
                                        class="ajax-action-form" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                            data-color="#ef4444"
                                            style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);"
                                            title="Delete">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        @if(auth()->user()->role !== 'seller')
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">SELLER</span>
                                            <span class="mobile-detail-value">
                                                @if($vid->seller)
                                                    {{ $vid->seller->name }} ({{ $vid->seller->email }})
                                                @else
                                                    Unknown
                                                @endif
                                            </span>
                                        </div>
                                        @endif

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">FORMAT</span>
                                            <span class="mobile-detail-value">
                                                @if($vid->isImageCard())
                                                    <span style="color: #8b5cf6; font-weight: 600;"><i class="fa-solid fa-images"></i> Image Card ({{ is_array($vid->image_attachment_ids) ? count($vid->image_attachment_ids) : 1 }} images)</span>
                                                @else
                                                    <span style="color: #3b82f6; font-weight: 600;"><i class="fa-solid fa-video"></i> Video</span>
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">BRAND</span>
                                            <span class="mobile-detail-value">{{ $vid->brand ? $vid->brand->name : 'N/A' }}</span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">CATEGORY</span>
                                            <span class="mobile-detail-value">{{ $vid->category ? $vid->category->name : 'N/A' }}</span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <div class="mobile-detail-value">
                                                @if(auth()->user()->role === 'administrator')
                                                <form action="{{ route('admin.videos.update-status', $vid->id) }}" method="POST" style="display: inline;" class="video-status-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="form-select video-status-select"
                                                        style="padding: 6px 30px 6px 10px !important; background-position: right 10px center !important; font-size: 0.85rem; width: auto; max-width: 120px; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); cursor: pointer;">
                                                        <option value="publish" {{ $vid->status === 'publish' ? 'selected' : '' }}>Published</option>
                                                        <option value="pending" {{ $vid->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="draft" {{ $vid->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                    </select>
                                                </form>
                                                @else
                                                    <span style="padding: 6px 12px; font-size: 0.85rem; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); display: inline-block;">
                                                        @if($vid->status === 'publish') Published
                                                        @elseif($vid->status === 'pending') Pending
                                                        @else Draft
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">UPLOADED</span>
                                            <span class="mobile-detail-value">{{ $vid->created_at->format('d M Y') }}</span>
                                        </div>
                                        
                                        <div class="mobile-detail-item" style="margin-top:12px;">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.videos.show', $vid->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                                    title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.videos.edit', $vid->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                                    title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('admin.videos.destroy', $vid->id) }}" method="POST"
                                                    class="ajax-action-form" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                                        data-color="#ef4444"
                                                        style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border-radius: 6px;"
                                                        title="Delete">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'seller' ? 7 : 8 }}" 
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-video" 
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No videos found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer: Count + Pagination -->
        <div id="videos-table-footer"
            style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid var(--color-drawer-divider);">
            <div style="font-size: 0.875rem; color: var(--color-secondary-text);">
                @if($videos->total())
                    Showing {{ $videos->firstItem() }} to {{ $videos->lastItem() }} of {{ $videos->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $videos->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <style>
        /* Force table contents to wrap and avoid horizontal scrolling */
        table.dataTable td, table.dataTable th {
            white-space: normal !important;
            word-break: break-word;
        }
        .admin-table {
            table-layout: auto;
            width: 100% !important;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            
            // function initDataTable() {
            //     // Destroy existing DataTable if it exists
            //     if ($.fn.DataTable.isDataTable('#videosTable')) {
            //         $('#videosTable').DataTable().destroy();
            //     }
                
            //     // Initialize DataTable
            //     $('#videosTable').DataTable({
            //         paging: false,
            //         searching: false,
            //         info: false,
            //         ordering: true,
            //         order: [], // No initial sorting
            //         columnDefs: [
            //             { orderable: false, targets: [{{ auth()->user()->role === 'seller' ? 6 : 7 }}] } // Disable sort on Actions column only
            //         ],
            //         autoWidth: false,
            //         language: {
            //             emptyTable: "No videos found"
            //         }
            //     });
            // }
function initDataTable() {

    // Don't initialize DataTable when only the "No records" row exists
    if ($('#videosTable tbody tr:first td').attr('colspan')) {
        return;
    }

    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#videosTable')) {
        $('#videosTable').DataTable().destroy();
    }

    // Initialize DataTable
    $('#videosTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        order: [],
        columnDefs: [
            {
                orderable: false,
                targets: [{{ auth()->user()->role === 'seller' ? 6 : 7 }}]
            }
        ],
        autoWidth: false,
        language: {
            emptyTable: "No videos found"
        }
    });
}
            // Initialize DataTable on load
            setTimeout(function() {
                initDataTable();
            }, 100);

            // Mobile Toggle Details using DataTables Child Row API
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();
                let btn = $(this);
                let tr = btn.closest('tr');
                let table = $('#videosTable').DataTable();
                
                if (!$.fn.DataTable.isDataTable('#videosTable')) {
                    return;
                }
                
                let row = table.row(tr);
                
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    btn.removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
                } else {
                    let templateHtml = tr.find('.mobile-details-template').html();
                    
                    table.rows().every(function() {
                        if (this.child.isShown()) {
                            this.child.hide();
                            $(this.node()).removeClass('shown');
                            $(this.node()).find('.toggle-details').removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
                        }
                    });
                    
                    row.child(templateHtml, 'mobile-details-row').show();
                    tr.addClass('shown');
                    btn.addClass('expanded').html('<i class="fa-solid fa-minus"></i>');
                }
            });

            // Handle Video Status Change
            $(document).on('change', '.video-status-select', function() {
                let select = $(this);
                let form = select.closest('form');
                let newStatus = select.val();
                let statusText = select.find('option:selected').text();

                Swal.fire({
                    title: 'Update Status?',
                    text: 'Change video status to ' + statusText + '?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1a8ce0',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: form.attr('action'),
                            type: 'POST',
                            data: form.serialize(),
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        title: 'Updated!',
                                        text: response.message,
                                        icon: 'success',
                                        confirmButtonColor: '#1a8ce0'
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: response.message || 'Something went wrong',
                                        icon: 'error',
                                        confirmButtonColor: '#1a8ce0'
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'An error occurred',
                                    icon: 'error',
                                    confirmButtonColor: '#1a8ce0'
                                });
                            }
                        });
                    }
                });
            });

            // Handle AJAX Filtering
            let searchTimeout = null;
            $('#videos-search-form .filter-select').on('change', function() {
                submitFilterAjax();
            });

            $('#videos-search-input').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitFilterAjax();
                } else {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(function() {
                        submitFilterAjax();
                    }, 500);
                }
            });

            $('#videos-search-form').on('submit', function(e) {
                e.preventDefault();
                submitFilterAjax();
            });

            // Handle Pagination via AJAX
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                submitFilterAjax(url);
            });

            function submitFilterAjax(ajaxUrl = null) {
                let form = $('#videos-search-form');
                let url = ajaxUrl || (form.attr('action') + '?' + form.serialize());
                
                // Show a small loading indicator on the table if desired (optional)
                $('#videosTable').css('opacity', '0.5');

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        // We extract the table container and footer from the full HTML response
                        let newTable = $(response).find('#table-container').html();
                        let newFooter = $(response).find('#videos-table-footer').html();
                        
                        $('#table-container').html(newTable);
                        if (newFooter) {
                            $('#videos-table-footer').html(newFooter);
                        }
                        
                        // Re-initialize DataTable if needed
                        setTimeout(function() {
                            initDataTable();
                        }, 100);
                        
                        // Update clear button visibility (only if we didn't click a pagination link)
                        if (!ajaxUrl) {
                            let hasSearch = $('#videos-search-input').val().trim() !== '';
                            let hasCategory = $('select[name="category_id"]').val() !== '';
                            let hasStatus = $('select[name="status"]').val() !== '';
                            
                            let clearBtn = $('#videos-search-form > a');
                            if (hasSearch || hasCategory || hasStatus) {
                                if (clearBtn.length === 0) {
                                    form.append('<a href="' + form.attr('action') + '" style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">Clear</a>');
                                }
                            } else {
                                clearBtn.remove();
                            }
                        }
                    },
                    error: function() {
                        $('#videosTable').css('opacity', '1');
                    }
                });
            }
            // Handle Onboarding Demo select change
            $(document).on('change', '.onboarding-demo-select', function() {
                let form = $(this).closest('form');
                let url = form.attr('action');
                let data = form.serialize();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            // Refresh feed to update badges
                            submitFilterAjax();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to update onboarding demonstration setting.',
                            icon: 'error'
                        });
                    }
                });
            });
        });
    </script>
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
