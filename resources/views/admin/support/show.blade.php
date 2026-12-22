@extends('layouts.app')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('admin.support.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
            <i class="fa-solid fa-arrow-left-long"></i> Back to List
        </a>
        <div class="page-title">
            <h1 style="margin: 0; display: flex; align-items: center; gap: 10px;">
                Support Ticket #{{ $ticket->id }}
                @if($ticket->category)
                    <span style="font-size: 0.8rem; background-color: rgba(43, 158, 245, 0.15); color: var(--color-primary-blue); padding: 4px 12px; border-radius: 20px; font-weight: 700;">
                        <i class="fa-solid fa-tag"></i> {{ $ticket->category }}
                    </span>
                @endif
            </h1>
            <p style="margin: 5px 0 0 0;">Subject: <strong>{{ $ticket->subject }}</strong></p>
        </div>
    </div>
</div>

@php
    // Helper function to resolve attachment image/file URL
    if (!function_exists('resolveSupportAttachment')) {
        function resolveSupportAttachment($explicitUrl, $messageText, $extraText) {
            if (!empty($explicitUrl)) {
                return $explicitUrl;
            }
            $combined = $messageText . ' ' . $extraText;
            if (preg_match('/\[Attachment:\s*([^\]]+)\]/i', $combined, $matches)) {
                $file = trim($matches[1]);
                if (filter_var($file, FILTER_VALIDATE_URL)) {
                    return $file;
                }
                return public_asset('storage/support_attachments/' . $file);
            }
            return null;
        }
    }
@endphp

<div class="grid-2-1" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    {{-- Left Column: Conversation Thread & Reply Form --}}
    <div style="display: flex; flex-direction: column; gap: 30px;">
        
        {{-- Conversation Box --}}
        <div class="card" style="padding: 24px;">
            <h4 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-comments" style="color: var(--color-primary-blue);"></i> Conversation Thread
            </h4>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                {{-- Initial Ticket Description --}}
                @php
                    $mainAttachment = resolveSupportAttachment($ticket->attachment_url, $ticket->message, $ticket->extra_text);
                    $cleanMainMessage = preg_replace('/\[Attachment:\s*[^\]]+\]/i', '', $ticket->message);
                @endphp
                <div style="background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); padding: 20px; border-radius: var(--border-radius);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem;">
                        <strong style="color: var(--color-primary-text-light);">{{ $ticket->name ?: 'Customer/Seller' }}</strong>
                        <small style="color: var(--color-secondary-text);">{{ $ticket->created_at->format('Y-m-d h:i A') }}</small>
                    </div>
                    <p style="white-space: pre-wrap; color: var(--color-primary-text-light); margin: 0; line-height: 1.5;">{{ trim($cleanMainMessage) }}</p>
                    
                    @if($ticket->extra_text && !str_contains($ticket->extra_text, '[Attachment:'))
                        <div style="margin-top: 12px; font-size: 0.8rem; color: var(--color-primary-blue); background-color: rgba(43, 158, 245, 0.1); display: inline-block; padding: 4px 10px; border-radius: 4px; font-weight: 500;">
                            {{ $ticket->extra_text }}
                        </div>
                    @endif

                    {{-- Attachment Preview & Download --}}
                    @if($mainAttachment)
                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed var(--color-drawer-divider);">
                            <div style="font-size: 0.85rem; font-weight: 700; color: #64748b; margin-bottom: 8px;">
                                <i class="fa-solid fa-paperclip" style="color: var(--color-primary-blue);"></i> Attachment:
                            </div>
                            @php
                                $isImg = preg_match('/\.(jpg|jpeg|png|gif|webp|avif|bmp)($|\?)/i', $mainAttachment);
                            @endphp
                            @if($isImg)
                                <div style="margin-bottom: 10px; max-width: 320px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                    <a href="{{ $mainAttachment }}" target="_blank" title="Click to view full size">
                                        <img src="{{ $mainAttachment }}" alt="Attachment Preview" style="width: 100%; max-height: 240px; object-fit: cover; display: block;">
                                    </a>
                                </div>
                            @endif
                            <a href="{{ $mainAttachment }}" target="_blank" class="btn btn-sm" style="display: inline-flex; align-items: center; gap: 6px; background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 0.85rem; font-weight: 600;">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Attachment
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Reply Thread Logs --}}
                @foreach($ticket->logs as $log)
                    @php
                        $isAdminReplier = $log->user && $log->user->hasRole('administrator');
                        $logAttachment = resolveSupportAttachment($log->attachment_url, $log->message, '');
                        $cleanLogMessage = preg_replace('/\[Attachment:\s*[^\]]+\]/i', '', $log->message);
                    @endphp
                    <div style="padding: 20px; border-radius: var(--border-radius); border: 1px solid var(--color-drawer-divider); 
                                background-color: {{ $isAdminReplier ? 'rgba(43, 158, 245, 0.05)' : 'var(--color-workspace-bg)' }}; 
                                margin-left: {{ $isAdminReplier ? '40px' : '0' }};">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem;">
                            <strong>
                                <span style="color: var(--color-primary-text-light);">{{ $log->user ? $log->user->name : 'System' }}</span>
                                @if($isAdminReplier)
                                    <span style="font-size: 0.75rem; background-color: var(--color-primary-blue); color: white; padding: 2px 8px; border-radius: 4px; margin-left: 6px; font-weight: 600;">Support Agent</span>
                                @endif
                            </strong>
                            <small style="color: var(--color-secondary-text);">{{ $log->created_at->format('Y-m-d h:i A') }}</small>
                        </div>
                        <p style="white-space: pre-wrap; color: var(--color-primary-text-light); margin: 0; line-height: 1.5;">{{ trim($cleanLogMessage) }}</p>

                        @if($logAttachment)
                            <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed var(--color-drawer-divider);">
                                <div style="font-size: 0.85rem; font-weight: 700; color: #64748b; margin-bottom: 6px;">
                                    <i class="fa-solid fa-paperclip" style="color: var(--color-primary-blue);"></i> Attachment:
                                </div>
                                @php
                                    $isLogImg = preg_match('/\.(jpg|jpeg|png|gif|webp|avif|bmp)($|\?)/i', $logAttachment);
                                @endphp
                                @if($isLogImg)
                                    <div style="margin-bottom: 8px; max-width: 280px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
                                        <a href="{{ $logAttachment }}" target="_blank">
                                            <img src="{{ $logAttachment }}" alt="Attachment Preview" style="width: 100%; max-height: 200px; object-fit: cover; display: block;">
                                        </a>
                                    </div>
                                @endif
                                <a href="{{ $logAttachment }}" target="_blank" class="btn btn-sm" style="display: inline-flex; align-items: center; gap: 6px; background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 0.8rem; font-weight: 600;">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Attachment
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Reply Form Section --}}
            <div style="margin-top: 35px; border-top: 1px solid var(--color-drawer-divider); padding-top: 25px;">
                <form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label class="form-label" style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Type your reply <span style="color: var(--color-error);">*</span></label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Write details here..." style="width: 100%; border-radius: 8px; border: 1px solid #e2e8f0; padding: 12px; background: #fff; line-height: 1.5;"></textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label class="form-label" style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Attach Screenshot or Document (Optional)</label>
                        <input type="file" name="attachment" class="form-control" accept="image/*,.pdf,.doc,.docx" style="width: 100%; max-width: 400px; padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff;">
                    </div>

                    <div style="margin-bottom: 25px; max-width: 300px;">
                        <label class="form-label" style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Update Ticket Status</label>
                        <select name="status" class="form-control" style="width: 100%; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 0 40px 0 10px; background-position: right 10px center; background: #fff;">
                            <option value="Open" {{ $ticket->status === 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ $ticket->status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane"></i> Send Reply & Update Ticket
                    </button>
                </form>
            </div>
        </div>
        
    </div>
    
    {{-- Right Column: Ticket Metadata --}}
    <div style="display: flex; flex-direction: column; gap: 30px;">
        
        {{-- Metadata Card --}}
        <div class="card" style="padding: 24px;">
            <h4 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-circle-info" style="color: var(--color-primary-blue);"></i> Ticket Details
            </h4>
            
            <div style="display: flex; flex-direction: column; gap: 18px; font-size: 0.95rem;">
                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Status</strong>
                    @if($ticket->status === 'Open')
                        <span class="status-badge error" style="font-size: 0.8rem; padding: 4px 10px;">Open</span>
                    @elseif($ticket->status === 'In Progress')
                        <span class="status-badge warning" style="font-size: 0.8rem; padding: 4px 10px;">In Progress</span>
                    @else
                        <span class="status-badge success" style="font-size: 0.8rem; padding: 4px 10px;">Resolved</span>
                    @endif
                </div>

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Support Category</strong>
                    <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-primary-blue); background-color: rgba(43, 158, 245, 0.1); padding: 4px 10px; border-radius: 4px; display: inline-block;">
                        <i class="fa-solid fa-layer-group"></i> {{ $ticket->category ?: 'Other' }}
                    </span>
                </div>

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Submitted By</strong>
                    <span style="color: var(--color-primary-text-light);">{{ $ticket->name ?: 'Guest' }}</span>
                </div>

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Email Address</strong>
                    <span style="color: var(--color-primary-text-light); font-size: 0.9rem;">{{ $ticket->email }}</span>
                </div>

                @if($ticket->phone)
                    <div>
                        <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Phone</strong>
                        <span style="color: var(--color-primary-text-light);">{{ $ticket->phone }}</span>
                    </div>
                @endif

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Platform Account</strong>
                    @if($ticket->user)
                        @if($ticket->user->role === 'customer')
                            <a href="{{ route('admin.customers.show', $ticket->user->id) }}" style="color: var(--color-primary-blue); text-decoration: underline; font-weight: 500;">
                                View Account ({{ ucfirst($ticket->user->role) }})
                            </a>
                        @else
                            <a href="{{ route('sellers.show', $ticket->user->id) }}" style="color: var(--color-primary-blue); text-decoration: underline; font-weight: 500;">
                                View Account ({{ ucfirst($ticket->user->role) }})
                            </a>
                        @endif
                    @else
                        <span style="color: var(--color-secondary-text);">Guest / Not Registered</span>
                    @endif
                </div>

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Created On</strong>
                    <span style="color: var(--color-primary-text-light);">{{ $ticket->created_at->format('Y-m-d H:i:s') }}</span>
                </div>

                <div>
                    <strong style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Last Updated</strong>
                    <span style="color: var(--color-primary-text-light);">{{ $ticket->updated_at->format('Y-m-d H:i:s') }}</span>
                </div>
            </div>
        </div>
        
    </div>
    
</div>
@endsection
