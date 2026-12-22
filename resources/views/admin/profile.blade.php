@extends('layouts.admin')

@section('content')



    <style>
        .profile-meta-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 991px) {
            .profile-meta-grid {
                grid-template-columns: 1fr;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="profile-meta-grid">
        <!-- LEFT COLUMN: PROFILE CARD -->
        <div class="card" style="align-self: start;">
            <div class="profile-card-left">
                <div class="profile-large-avatar" id="avatarPreviewContainer" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    @php
                        $avatarUrl = null;
                        if ($user->avatar) {
                            if (filter_var($user->avatar, FILTER_VALIDATE_URL)) {
                                $avatarUrl = str_replace('/public/storage/', '/storage/', $user->avatar);
                                $avatarUrl = str_replace('/public/uploads/', '/uploads/', $avatarUrl);
                            } else {
                                $avatarUrl = public_asset('storage/' . $user->avatar);
                            }
                        }
                    @endphp
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div class="profile-user-name" style="color: var(--color-primary-text-light);">{{ $user->name }}</div>
                <div class="profile-user-role">
                    @if($user->role === 'administrator')
                        <span class="status-badge danger">Administrator</span>
                    @elseif($user->role === 'seller')
                        <span class="status-badge info">Seller / Vendor</span>
                    @else
                        <span class="status-badge success">Customer</span>
                    @endif
                </div>
            </div>

            <div style="margin-top: 24px; border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
                <div class="info-list">
                    {{-- <div class="info-item">
                        <span class="info-label">Account Status</span>
                        @if($user->pw_user_status === 'approved')
                            <span class="status-badge success">Approved</span>
                        @else
                            <span class="status-badge warning">Pending</span>
                        @endif
                    </div> --}}

                    <div class="info-item">
                        <span class="info-label">Email Address</span>
                        <span class="info-value" style="font-size: 0.85rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $user->email }}">{{ $user->email }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">{{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: UPDATE FORM -->
        <div class="card">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-image"></i> Profile Picture</h3>
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="color: var(--color-drawer-text);">Avatar (Optional)</label>
                        <input type="file" name="avatar" id="avatarInput" class="form-input @error('avatar') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); padding: 8px;" accept="image/*">
                        @error('avatar')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 5px;">Upload a profile picture (JPG, PNG, WebP, AVIF, etc., max 50MB)</p>
                    </div>
                </div>

                @php
                    $nameParts = explode(' ', $user->name, 2);
                    $firstName = $nameParts[0] ?? '';
                    $lastName = $nameParts[1] ?? '';
                    $settings = is_array($user->dokan_profile_settings) ? $user->dokan_profile_settings : [];
                @endphp
                <h3 class="section-title"><i class="fa-solid fa-user-pen"></i> Personal Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">First Name <span style="color: var(--color-error);">*</span></label>
                        <input type="text" name="first_name" class="form-input @error('first_name') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('first_name', $firstName) }}" required>
                        @error('first_name')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Last Name <span style="color: var(--color-error);">*</span></label>
                        <input type="text" name="last_name" class="form-input @error('last_name') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('last_name', $lastName) }}" required>
                        @error('last_name')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Email Address <span style="color: var(--color-error);">*</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Phone Number</label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('phone', $user->phone) }}" placeholder="+1 234 567 8900">
                        @error('phone')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if($user->role === 'seller' || $user->role === 'administrator')
                <h3 class="section-title"><i class="fa-solid fa-store"></i> Store / Business Details</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Store / Business Name</label>
                        <input type="text" name="dokan_store_name" class="form-input @error('dokan_store_name') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('dokan_store_name', $user->dokan_store_name) }}">
                        @error('dokan_store_name')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Custom Business Name</label>
                        <input type="text" name="dokan_custom_business_name" class="form-input @error('dokan_custom_business_name') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('dokan_custom_business_name', $user->dokan_custom_business_name) }}">
                        @error('dokan_custom_business_name')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="color: var(--color-drawer-text);">Store Description / Bio</label>
                        <textarea name="store_description" class="form-input @error('store_description') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); min-height: 100px;">{{ old('store_description', $settings['store_description'] ?? '') }}</textarea>
                        @error('store_description')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                @endif

                <h3 class="section-title"><i class="fa-solid fa-earth-americas"></i> Address details</h3>
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="color: var(--color-drawer-text);">Address 1</label>
                        <input type="text" name="address_1" class="form-input @error('address_1') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('address_1', $settings['address_1'] ?? '') }}" placeholder="Street address, P.O. box, company name, c/o">
                        @error('address_1')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="color: var(--color-drawer-text);">Address 2 (Optional)</label>
                        <input type="text" name="address_2" class="form-input @error('address_2') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('address_2', $settings['address_2'] ?? '') }}" placeholder="Apartment, suite, unit, building, floor, etc.">
                        @error('address_2')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">City</label>
                        <input type="text" name="city" class="form-input @error('city') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('city', $settings['city'] ?? '') }}">
                        @error('city')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">State / Province</label>
                        <input type="text" name="state" class="form-input @error('state') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('state', $settings['state'] ?? '') }}">
                        @error('state')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Postal / Zip Code</label>
                        <input type="text" name="zip_code" class="form-input @error('zip_code') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('zip_code', $settings['zip_code'] ?? '') }}">
                        @error('zip_code')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Country Code</label>
                        <input type="text" name="country_code" class="form-input @error('country_code') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" value="{{ old('country_code', $user->country_code) }}" placeholder="GB">
                        @error('country_code')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h3 class="section-title"><i class="fa-solid fa-key"></i> Change Password <span style="font-weight: normal; font-size: 0.8rem; color: var(--color-secondary-text);">(Optional)</span></h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">New Password</label>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Min 8 characters">
                        @error('password')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--color-drawer-text);">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-input @error('password_confirmation') is-invalid @enderror" style="background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider);" placeholder="Confirm password">
                        @error('password_confirmation')
                            <div class="invalid-feedback" style="display:block; color: var(--color-error); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fa-solid fa-floppy-disk"></i> Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const avatarInput = document.getElementById('avatarInput');
        if (avatarInput) {
            avatarInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const container = document.getElementById('avatarPreviewContainer');
                        if (container) {
                            container.innerHTML = `<img src="${e.target.result}" alt="Avatar Preview" style="width: 100%; height: 100%; object-fit: cover;">`;
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endsection
