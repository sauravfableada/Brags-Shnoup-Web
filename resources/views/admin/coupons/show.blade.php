@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Coupon Details: {{ $coupon->code }}</h1>
            <p>View complete information about this discount coupon.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.coupons.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>

            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen"></i>
                Edit Coupon
            </a>
        </div>
    </div>

    <div class="card">
        <div class="row">

            <!-- LEFT -->

            <div class="col-lg-3">

                <div class="card text-center">

                    <div class="coupon-icon">

                        <i class="fa-solid fa-ticket"></i>

                    </div>

                    <h2>{{ $coupon->code }}</h2>

                    <small>

                        @if ($coupon->discount_type == 'percentage')
                            {{ $coupon->discount_value }}%
                        @else
                            ${{ number_format($coupon->discount_value, 2) }}
                        @endif

                    </small>

                    <br><br>

                    <span class="status-badge success">

                        {{ ucfirst($coupon->status) }}

                    </span>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-9">

                <h3 class="section-title">

                    <i class="fa-solid fa-circle-info"></i>

                    Coupon Specifications

                </h3>

                <div class="detail-row">

                    <span>Coupon Code</span>

                    <strong>{{ $coupon->code }}</strong>

                </div>

                <div class="detail-row">

                    <span>Discount Type</span>

                    <strong>{{ ucfirst($coupon->discount_type) }}</strong>

                </div>

                <div class="detail-row">

                    <span>Discount Value</span>

                    <strong>

                        @if ($coupon->discount_type == 'percentage')
                            {{ $coupon->discount_value }}%
                        @else
                            ${{ number_format($coupon->discount_value, 2) }}
                        @endif

                    </strong>

                </div>

                <div class="detail-row">

                    <span>Status</span>

                    <strong>{{ ucfirst($coupon->status) }}</strong>

                </div>

                <div class="detail-row">

                    <span>Applicable To</span>

                    <strong>{{ $coupon->applicable_to }}</strong>

                </div>

                <div class="detail-row">

                    <span>Created By</span>

                    <strong>{{ $coupon->creator->name }}</strong>

                </div>

                <div class="detail-row">

                    <span>Start Date</span>

                    <strong>

                        {{ $coupon->start_date->format('d M Y h:i A') }}

                    </strong>

                </div>

                <div class="detail-row">

                    <span>End Date</span>

                    <strong>

                        {{ $coupon->end_date->format('d M Y h:i A') }}

                    </strong>

                </div>

                <div class="detail-row">

                    <span>Usage Count</span>

                    <strong>

                        {{ $coupon->usage_count }}

                    </strong>

                </div>

                @if ($coupon->description)
                    <h3 class="section-title"><i class="fa-solid fa-align-left"></i> Description</h3>
                    <div class="detail-description">

                        {{ $coupon->description ?: 'No description available.' }}

                    </div>
                @endif


            </div>
        </div>

    </div>

    <style>
        .coupon-icon {
            width: 140px;
            height: 140px;
            margin: auto;
            border-radius: 20px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #2b9ef5;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 20px !important;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .detail-row span {
            color: #6b7280;
        }

        .detail-description {
            background: #f8fafc;
            padding: 18px;
            border-radius: 12px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.coupon-delete-form')?.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Delete coupon?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1a8ce0',
                    cancelButtonColor: '#d1d5db',
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        event.target.submit();
                    }
                });
            });
        });
    </script>
@endsection
