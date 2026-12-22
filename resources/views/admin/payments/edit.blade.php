@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Payment #INV-{{ date('Y', strtotime($payment->created_at)) }}-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</h1>
            <p>Update the details of this existing payment or transaction.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.payments.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                <i class="fa-solid fa-arrow-left-long"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card">
        <form class="ajax-form" action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group" x-data="{
                    open: false,
                    search: '',
                    user_id: '{{ old('user_id', $payment->user_id) }}',
                    users: {{ json_encode($users->map(fn($u) => ['id' => $u->id, 'name' => $u->name, 'email' => $u->email])->values()) }},
                    get filteredUsers() {
                        return this.search === '' ? this.users : this.users.filter(u => 
                            u.name.toLowerCase().includes(this.search.toLowerCase()) || 
                            (u.email && u.email.toLowerCase().includes(this.search.toLowerCase()))
                        );
                    },
                    get selectedUserText() {
                        if (!this.user_id) return 'Select Seller';
                        const u = this.users.find(x => x.id == this.user_id);
                        return u ? `${u.name} (${u.email})` : 'Select Seller';
                    }
                }">
                    <label class="form-label">Seller <span style="color: red;">*</span></label>
                    <input type="hidden" name="user_id" :value="user_id">
                    
                    <div style="position: relative; width: 100%;" @click.away="open = false">
                        <div class="form-select"
                             style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; height: auto;"
                             @click="open = !open">
                            <span x-html="selectedUserText" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></span>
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
                                <li @click="user_id = ''; open = false; search = ''" 
                                    class="custom-select-clear">
                                    <i class="fa-solid fa-times" style="margin-right: 6px;"></i>
                                    <span style="font-weight: 500;">Clear Selection</span>
                                </li>
                                
                                <template x-for="user in filteredUsers" :key="user.id">
                                    <li @click="user_id = user.id; open = false; search = ''" 
                                        class="custom-select-item"
                                        :class="user_id == user.id ? 'is-selected' : ''">
                                        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                            <div>
                                                <span x-html="user.name" style="font-weight: 600; font-size: 0.95rem;"></span>
                                                <span x-show="user.email" x-html="user.email" style="display: block; font-size: 0.8rem; color: #64748b; margin-top: 2px;"></span>
                                            </div>
                                            <i x-show="user_id == user.id" class="fa-solid fa-check" style="color: #3b82f6; font-size: 1em;"></i>
                                        </div>
                                    </li>
                                </template>
                                
                                <li x-show="filteredUsers.length === 0" style="padding: 16px 12px !important; text-align: center; color: #94a3b8; font-size: 0.95rem; box-sizing: border-box;">
                                    <i class="fa-solid fa-inbox" style="display: block; font-size: 1.8rem; margin-bottom: 10px; opacity: 0.4;"></i>
                                    No sellers found
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                </div>

                <div class="form-group">
                    <label class="form-label">Subscription Plan <span style="color: red;">*</span></label>
                    <select name="plan_id" id="plan_select" class="form-select">
                        <option value="" data-price="">Select Plan</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" data-price="{{ $plan->price }}" {{ old('plan_id', $payment->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->name }} - £{{ number_format($plan->price, 2) }}</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="type" value="subscription">
                    
                </div>

                <div class="form-group">
                    <label class="form-label">Amount (GBP) <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" id="total_amount" name="total" class="form-input" value="{{ old('total', $payment->total) }}" placeholder="100.00">
                    
                </div>

                <div class="form-group">
                    <label class="form-label">Status <span style="color: red;">*</span></label>
                    <select name="status" class="form-select">
                        <option value="completed" {{ old('status', $payment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="processing" {{ old('status', $payment->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ old('status', $payment->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ old('status', $payment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    
                </div>

                <div class="form-group">
                    <label class="form-label">Gateway Reference (Optional)</label>
                    <input type="text" name="stripe_payment_intent_id" class="form-input" value="{{ old('stripe_payment_intent_id', $payment->stripe_payment_intent_id) }}" placeholder="pi_xxxxxx or leave blank for manual">
                    <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 5px;">Leave blank if this is a manual / direct payment.</div>
                    
                </div>
            </div>

            <div class="form-actions" style="margin-top: 30px; display: flex; gap: 10px;">
                <a href="{{ route('admin.payments.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text); padding: 10px 20px;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    <i class="fa-solid fa-floppy-disk"></i> Update Payment
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const planSelect = document.getElementById('plan_select');
        const amountInput = document.getElementById('total_amount');
        
        if (planSelect && amountInput) {
            planSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.dataset.price) {
                    amountInput.value = selectedOption.dataset.price;
                    amountInput.dispatchEvent(new Event('input', { bubbles: true }));
                    amountInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }
    });
</script>
@endsection
