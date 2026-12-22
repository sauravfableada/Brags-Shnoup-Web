@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Help Topics & FAQ Chatbot Settings</h1>
            <p>Manage dynamic support topics, keywords, responses, and quick reply shortcuts for the SHNOUP Assistant.</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.support.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-headset"></i> Support Tickets
            </a>
            <a href="{{ route('admin.support.faqs.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add New Help Topic / FAQ
            </a>
        </div>
    </div>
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

        .mobile-details-row {
            display: none;
        }

        .mobile-details-row td {
            padding: 0 !important;
            border-bottom: none !important;
            border-top: none !important;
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
            .card > div:first-child {
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #faqs-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #faqs-search-form > div, #faqs-search-form > select, #faqs-search-form > button, #faqs-search-form > a {
                width: 100% !important;
                text-align: center;
            }
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card" id="faqs-card" style="padding: 0;">
        <!-- Header Controls -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-comments-question" style="color: var(--color-primary-blue);"></i> Active Help Topics & FAQs (<span id="faq-count">{{ $faqs->total() }}</span>)
            </div>

            <form action="{{ route('admin.support.faqs.index') }}" method="GET" id="faqs-search-form" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <select name="status" id="faq-status-select" class="form-input filter-select" style="height: 38px; border-radius: 8px; font-size: 0.85rem; padding: 0 10px;">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>

                <div style="position: relative; width: 280px;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="faq-search-input" value="{{ request('search') }}" placeholder="Search topics or keywords..." class="form-input" style="width: 100%; height: 38px; padding-left: 36px; border-radius: 8px; font-size: 0.85rem;">
                </div>
                <button type="submit" class="btn btn-secondary" style="height: 38px; padding: 0 14px;">Search</button>

                @if(request('status') || request('search'))
                    <a href="{{ route('admin.support.faqs.index') }}" id="clear-filters-btn" style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive" id="table-container">
            <table class="table" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="width: 60px; text-align: center;">Order</th>
                        <th>Topic Title & Slug</th>
                        <th class="hide-mobile">Trigger Keywords</th>
                        <th class="hide-mobile">Chatbot Reply Content</th>
                        <th class="hide-mobile">Quick Replies</th>
                        <th class="hide-mobile" style="width: 100px; text-align: center;">Status</th>
                        <th style="width: 160px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td class="hide-mobile" style="text-align: center; font-weight: 600; color: #64748b;">
                                {{ $faq->sort_order }}
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 0.95rem;">
                                    {{ $faq->title }}
                                </div>
                                <code style="font-size: 0.75rem; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #475569;">
                                    {{ $faq->topic_slug }}
                                </code>
                            </td>
                            <td class="hide-mobile" style="max-width: 220px;">
                                @if(!empty($faq->keywords_array))
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                        @foreach($faq->keywords_array as $kw)
                                            <span style="font-size: 0.72rem; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 12px; font-weight: 500;">
                                                {{ $kw }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 0.8rem; font-style: italic;">No keywords</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="max-width: 320px; font-size: 0.85rem; color: #334155; line-height: 1.4;">
                                {{ Str::limit(strip_tags($faq->reply), 110) }}
                            </td>
                            <td class="hide-mobile" style="max-width: 180px;">
                                @if(!empty($faq->quick_replies_array))
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                        @foreach($faq->quick_replies_array as $qr)
                                            <span style="font-size: 0.72rem; background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 6px; font-weight: 500;">
                                                {{ $qr }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 0.8rem;">-</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="text-align: center;">
                                <form action="{{ route('admin.support.faqs.toggle', $faq->id) }}" method="POST" class="toggle-faq-form">
                                    @csrf
                                    <button type="button" class="btn-toggle-faq" style="border: none; background: transparent; cursor: pointer;">
                                        @if ($faq->is_active)
                                            <span class="badge" style="background-color: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                                <i class="fa-solid fa-check"></i> Active
                                            </span>
                                        @else
                                            <span class="badge" style="background-color: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                                <i class="fa-solid fa-ban"></i> Disabled
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('admin.support.faqs.edit', $faq->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 10px; font-size: 0.8rem;" title="Edit Topic">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.support.faqs.destroy', $faq->id) }}" method="POST" class="delete-faq-form" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-delete-faq" data-title="{{ $faq->title }}" style="padding: 6px 10px; font-size: 0.8rem; background: #ef4444; color: #fff; border: none; border-radius: 6px; cursor: pointer;" title="Delete Topic">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <button class="btn btn-secondary toggle-details d-md-none">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Order</span>
                                            <span class="mobile-detail-value">{{ $faq->sort_order }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Trigger Keywords</span>
                                            <div class="mobile-detail-value">
                                                @if(!empty($faq->keywords_array))
                                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                                        @foreach($faq->keywords_array as $kw)
                                                            <span style="font-size: 0.72rem; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 12px; font-weight: 500;">
                                                                {{ $kw }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span style="color: #94a3b8; font-size: 0.8rem; font-style: italic;">No keywords</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Chatbot Reply Content</span>
                                            <span class="mobile-detail-value">{{ strip_tags($faq->reply) }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Quick Replies</span>
                                            <div class="mobile-detail-value">
                                                @if(!empty($faq->quick_replies_array))
                                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                                        @foreach($faq->quick_replies_array as $qr)
                                                            <span style="font-size: 0.72rem; background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 6px; font-weight: 500;">
                                                                {{ $qr }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span style="color: #94a3b8; font-size: 0.8rem;">-</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Status</span>
                                            <div class="mobile-detail-value">
                                                <form action="{{ route('admin.support.faqs.toggle', $faq->id) }}" method="POST" class="toggle-faq-form">
                                                    @csrf
                                                    <button type="button" class="btn-toggle-faq" style="border: none; background: transparent; cursor: pointer; padding: 0;">
                                                        @if ($faq->is_active)
                                                            <span class="badge" style="background-color: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                                                <i class="fa-solid fa-check"></i> Active
                                                            </span>
                                                        @else
                                                            <span class="badge" style="background-color: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                                                <i class="fa-solid fa-ban"></i> Disabled
                                                            </span>
                                                        @endif
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">Actions</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.support.faqs.edit', $faq->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 10px; font-size: 0.8rem;" title="Edit Topic">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.support.faqs.destroy', $faq->id) }}" method="POST" class="delete-faq-form" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm btn-delete-faq" data-title="{{ $faq->title }}" style="padding: 6px 10px; font-size: 0.8rem; background: #ef4444; color: #fff; border: none; border-radius: 6px; cursor: pointer;" title="Delete Topic">
                                                        <i class="fa-solid fa-trash"></i> Delete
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
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-circle-info" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                No help topics or FAQs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($faqs->hasPages())
            <div id="faqs-table-footer" style="padding: 15px 20px; border-top: 1px solid var(--color-drawer-divider);">
                {{ $faqs->links() }}
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let searchTimeout = null;

            // Handle Filter Select Change
            $(document).on('change', '#faq-status-select', function() {
                submitFilterAjax();
            });

            // Handle Search Input Typing
            $(document).on('keyup', '#faq-search-input', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitFilterAjax();
                } else {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(function() {
                        submitFilterAjax();
                    }, 400);
                }
            });

            // Handle Form Submit
            $(document).on('submit', '#faqs-search-form', function(e) {
                e.preventDefault();
                submitFilterAjax();
            });

            // Handle Pagination Clicks via AJAX
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                if (url) {
                    submitFilterAjax(url);
                }
            });

            // AJAX Filter function
            function submitFilterAjax(ajaxUrl = null) {
                let form = $('#faqs-search-form');
                let url = ajaxUrl || (form.attr('action') + '?' + form.serialize());

                $('#table-container').css('opacity', '0.5');

                $.ajax({
                    url: url,
                    type: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(response) {
                        // Update browser URL query string without page reload
                        window.history.pushState(null, '', url);

                        let newCard = $(response).find('#faqs-card').html();
                        if (newCard) {
                            $('#faqs-card').html(newCard);
                        }
                        $('#table-container').css('opacity', '1');
                    },
                    error: function() {
                        $('#table-container').css('opacity', '1');
                    }
                });
            }

            // Handle SweetAlert Delete Action
            $(document).on('click', '.btn-delete-faq', function(e) {
                e.preventDefault();
                const btn = $(this);
                const form = btn.closest('form');
                const title = btn.data('title') || 'this help topic';

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Are you sure you want to delete this help topic?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: form.attr('action'),
                            type: 'POST',
                            data: form.serialize(),
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: response.message || 'Help topic deleted successfully.',
                                    icon: 'success',
                                    confirmButtonColor: '#2b9ef5',
                                    timer: 1800,
                                    showConfirmButton: false
                                });
                                submitFilterAjax();
                            },
                            error: function(xhr) {
                                let msg = 'An error occurred while deleting.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    msg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', msg, 'error');
                            }
                        });
                    }
                });
            });

            // Handle Status Toggle via AJAX
            $(document).on('click', '.btn-toggle-faq', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(response) {
                        submitFilterAjax();
                    },
                    error: function() {
                        Swal.fire('Error', 'Could not update status.', 'error');
                    }
                });
            });

            // Handle Mobile Details Toggle (Vanilla JS style for non-DataTable)
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();
                e.stopPropagation();

                let tr = $(this).closest('tr');
                let btn = $(this);

                // Check if the next row is a details row
                if (tr.next().hasClass('mobile-details-row')) {
                    tr.next().remove();
                    tr.removeClass('shown');
                    btn.removeClass('expanded');
                    btn.find('i').removeClass('fa-minus').addClass('fa-plus');
                } else {
                    let templateHTML = tr.find('.mobile-details-template').html();
                    if(templateHTML) {
                        let newRow = $('<tr class="mobile-details-row"><td colspan="' + tr.children().length + '">' + templateHTML + '</td></tr>');
                        tr.after(newRow);
                        newRow.show(); // Display it
                        tr.addClass('shown');
                        btn.addClass('expanded');
                        btn.find('i').removeClass('fa-plus').addClass('fa-minus');
                    }
                }
            });
        });
    </script>
@endsection
