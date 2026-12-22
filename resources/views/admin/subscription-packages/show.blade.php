@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Subscription Package Details</h1>
            <p>View detailed information about the subscription package.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.subscription-packages.edit', $subscriptionPackage->id) }}" class="btn btn-primary" style="margin-right: 10px;">
                <i class="fa-solid fa-pen-to-square"></i> Edit Package
            </a>
            <a href="{{ route('admin.subscription-packages.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Main Header Card -->
    <div class="card" style="margin-bottom: 24px; padding: 30px; display: flex; justify-content: space-between; align-items: center; background: linear-gradient(to right, var(--color-workspace-bg), #ffffff);">
        <div style="display: flex; gap: 20px; align-items: center;">
            <div style="width: 60px; height: 60px; border-radius: 12px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div>
                <h2 style="font-size: 1.8rem; margin: 0; color: var(--color-primary-text-light); font-weight: 700;">
                    {{ $subscriptionPackage->name }}
                </h2>
                <div style="color: var(--color-secondary-text); font-size: 0.95rem; margin-top: 5px;">
                    {{ $subscriptionPackage->short_description ?? 'No short description provided.' }}
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 2.2rem; font-weight: 700; color: var(--color-primary-text-light);">
                {{ $subscriptionPackage->price }} <span style="font-size: 1.2rem; color: var(--color-secondary-text);">{{ $subscriptionPackage->currency }}</span>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px;">
                @if($subscriptionPackage->status)
                    <span class="status-badge success" style="padding: 4px 12px; font-size: 0.85rem;"><i class="fa-solid fa-check-circle"></i> Active Plan</span>
                @else
                    <span class="status-badge warning" style="padding: 4px 12px; font-size: 0.85rem;"><i class="fa-solid fa-times-circle"></i> Inactive Plan</span>
                @endif
                <span class="status-badge" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text); padding: 4px 12px; font-size: 0.85rem;">
                    <i class="fa-regular fa-clock"></i> {{ $subscriptionPackage->duration_label ?? ($subscriptionPackage->period . ' ' . ucfirst($subscriptionPackage->period_type)) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        
        <!-- Left Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Pricing & Billing -->
            <div class="card" style="padding: 24px;">
                <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 15px;">
                    <i class="fa-solid fa-money-bill-wave" style="color: var(--color-primary-blue);"></i> Pricing Breakdown
                </h3>
                
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--color-secondary-text);"><i class="fa-solid fa-tag" style="width: 20px; opacity: 0.6;"></i> Base Price:</span>
                        <span style="font-weight: 600; color: var(--color-primary-text-light);">{{ $subscriptionPackage->price }} {{ $subscriptionPackage->currency }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--color-secondary-text);"><i class="fa-solid fa-calculator" style="width: 20px; opacity: 0.6;"></i> Price (Incl. Tax):</span>
                        <span style="font-weight: 500;">{{ $subscriptionPackage->price_incl_tax ? $subscriptionPackage->price_incl_tax . ' ' . $subscriptionPackage->currency : 'N/A' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--color-secondary-text);"><i class="fa-solid fa-minus" style="width: 20px; opacity: 0.6;"></i> Price (Excl. Tax):</span>
                        <span style="font-weight: 500;">{{ $subscriptionPackage->price_excl_tax ? $subscriptionPackage->price_excl_tax . ' ' . $subscriptionPackage->currency : 'N/A' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--color-secondary-text);"><i class="fa-solid fa-percent" style="width: 20px; opacity: 0.6;"></i> Tax Amount:</span>
                        <span style="font-weight: 500;">{{ $subscriptionPackage->tax_amount ? $subscriptionPackage->tax_amount . ' ' . $subscriptionPackage->currency : 'N/A' }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Features Description -->
            <div class="card" style="padding: 24px; flex-grow: 1;">
                <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 15px;">
                    <i class="fa-solid fa-list-check" style="color: #10b981;"></i> Package Features
                </h3>
                
                @if($subscriptionPackage->description)
                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px;">
                        @foreach(explode("\n", str_replace("\r", "", $subscriptionPackage->description)) as $feature)
                            @if(trim($feature) !== '')
                                <li style="display: flex; align-items: flex-start; gap: 10px; color: var(--color-secondary-text); line-height: 1.5;">
                                    <i class="fa-solid fa-check" style="color: #10b981; margin-top: 4px;"></i>
                                    <span>{{ trim($feature) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <div style="text-align: center; padding: 30px; color: var(--color-secondary-text); opacity: 0.6;">
                        <i class="fa-solid fa-file-lines" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <p>No detailed features description provided for this package.</p>
                    </div>
                @endif
            </div>

            <!-- System Info -->
            <div class="card" style="padding: 24px;">
                <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--color-drawer-divider); padding-bottom: 15px;">
                    <i class="fa-solid fa-server" style="color: var(--color-secondary-text);"></i> System Info
                </h3>
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.9rem;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--color-secondary-text);">ID:</span>
                        <span style="font-weight: 500;">#{{ $subscriptionPackage->id }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--color-secondary-text);">Created:</span>
                        <span style="font-weight: 500;">{{ $subscriptionPackage->created_at->format('M d, Y') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--color-secondary-text);">Updated:</span>
                        <span style="font-weight: 500;">{{ $subscriptionPackage->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
