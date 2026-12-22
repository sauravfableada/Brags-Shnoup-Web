@extends('layouts.app')

@section('content')
<style>
    .ticket-container {
        padding: 20px 40px;
        background-color: transparent;
        font-family: 'Inter', 'Poppins', sans-serif;
        max-width: 1300px;
        margin: 0 auto;
    }
    
    .ticket-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .btn-back {
        background-color: #e5e7eb;
        color: #374151;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s;
    }
    
    .btn-back:hover {
        background-color: #d1d5db;
    }
    
    .header-text h1 {
        font-size: 1.4rem;
        margin: 0 0 4px 0;
        font-weight: 800;
        color: #111827;
    }
    
    .header-text p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
        font-weight: 500;
    }
    
    .alert-success {
        display: none;
        background-color: #f0fdf4;
        color: #16a34a;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 24px;
        align-items: center;
        gap: 8px;
        border: 1px solid #bbf7d0;
    }
    
    .layout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }
    
    .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    
    .card-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
    }
    
    .card-title i {
        color: #3b82f6;
    }
    
    .chat-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 24px;
        max-height: 500px;
        overflow-y: auto;
    }
    
    .chat-bubble {
        background-color: #f9fafb;
        border: 1px solid #f3f4f6;
        border-radius: 8px;
        padding: 16px;
    }
    
    .chat-bubble.agent {
        background-color: #f0f9ff;
        border-color: #e0f2fe;
    }
    
    .chat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .chat-author {
        font-weight: 700;
        color: #111827;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .badge-agent {
        background-color: #3b82f6;
        color: white;
        font-size: 0.7rem;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 700;
    }
    
    .chat-date {
        font-size: 0.8rem;
        color: #9ca3af;
    }
    
    .chat-body {
        font-size: 0.95rem;
        color: #374151;
        line-height: 1.6;
    }
    
    .reply-form {
        border-top: 1px solid #e5e7eb;
        padding-top: 24px;
    }
    
    .reply-form label {
        display: block;
        font-size: 0.9rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .reply-form label span {
        color: #ef4444;
    }
    
    .reply-form textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: 'Inter', sans-serif;
        resize: vertical;
        min-height: 120px;
        margin-bottom: 16px;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }
    
    .reply-form textarea:focus {
        border-color: #3b82f6;
    }
    
    .btn-send {
        background-color: #3b82f6;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s;
    }
    
    .btn-send:hover {
        background-color: #2563eb;
    }
    
    .status-update-section {
        margin-bottom: 20px;
    }
    
    .status-update-section label {
        display: block;
        font-size: 0.9rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .status-update-section select {
        width: 100%;
        max-width: 300px;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.95rem;
        font-family: 'Inter', sans-serif;
        outline: none;
        background-color: #fff;
    }
    
    .detail-group {
        margin-bottom: 20px;
    }
    
    .detail-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    
    .detail-value {
        font-size: 0.95rem;
        color: #111827;
        font-weight: 500;
    }
    
    @media (max-width: 768px) {
        .layout-grid { grid-template-columns: 1fr; }
        .ticket-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="ticket-container">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Support Ticket #{{ $ticket->id }}</h1>
            <p>Subject: {{ $ticket->subject }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('seller.tickets.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="alert-success" id="successAlert">
        <i class="fa-solid fa-circle-check"></i> Reply sent successfully.
    </div>
    
    <div class="layout-grid" id="layoutGrid">
        <!-- Left Col -->
        <div class="card">
            <div class="card-title">
                <i class="fa-solid fa-comments"></i> Conversation Thread
            </div>
            
            <div class="chat-container" id="chatContainer">
                @foreach($repliesData as $reply)
                    @php
                        $isAgent = ($reply->role === 'administrator' || $reply->role === 'agent');
                        $bubbleClass = $isAgent ? 'chat-bubble agent' : 'chat-bubble';
                    @endphp
                    <div class="{{ $bubbleClass }}">
                        <div class="chat-header">
                            <div class="chat-author">
                                {{ $reply->author }} 
                                @if($isAgent)
                                    <span class="badge-agent">Support Agent</span>
                                @endif
                            </div>
                            <div class="chat-date">{{ $reply->created_at }}</div>
                        </div>
                        <div class="chat-body">{!! $reply->message !!}</div>
                    </div>
                @endforeach
            </div>
            
            <form class="reply-form" id="replyForm">
                <label>Type your reply <span>*</span></label>
                <textarea id="replyMessage" placeholder="Write details here..." required></textarea>
                
                @if(auth()->user()->role === 'administrator')
                <div class="status-update-section">
                    <label>Update Ticket Status</label>
                    <select id="ticketStatusUpdate">
                        <option value="Open" {{ $ticket->status == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="Closed" {{ $ticket->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                @endif
                
                <button type="submit" class="btn-send" id="btnSend"><i class="fa-solid fa-paper-plane"></i> {{ auth()->user()->role === 'administrator' ? 'Send Reply & Update Ticket' : 'Send Reply' }}</button>
            </form>
        </div>
        
        <!-- Right Col -->
        <div class="card">
            <div class="card-title">
                <i class="fa-solid fa-circle-info"></i> Ticket Details
            </div>
            
            <div class="detail-group">
                <div class="detail-label">STATUS</div>
                <div class="detail-value" id="detailStatus" style="font-weight: 700;">{{ $ticket->status ?: 'Open' }}</div>
            </div>
            
            <div class="detail-group">
                <div class="detail-label">SUBMITTED BY</div>
                <div class="detail-value">{{ $ticket->name }}</div>
            </div>
            
            <div class="detail-group">
                <div class="detail-label">EMAIL ADDRESS</div>
                <div class="detail-value">{{ $ticket->email }}</div>
            </div>
            
            <div class="detail-group">
                <div class="detail-label">PHONE</div>
                <div class="detail-value">{{ $ticket->phone ?: 'N/A' }}</div>
            </div>
            

            
            <div class="detail-group">
                <div class="detail-label">CREATED ON</div>
                <div class="detail-value" id="detailCreated">{{ $ticket->created_at }}</div>
            </div>
            
            <div class="detail-group">
                <div class="detail-label">LAST UPDATED</div>
                <div class="detail-value" id="detailUpdated">{{ $ticket->updated_at }}</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ticketId = {{ $ticket->id }};
    const chatContainer = document.getElementById('chatContainer');
    const successAlert = document.getElementById('successAlert');
    
    // Scroll to bottom of chat automatically
    setTimeout(() => {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }, 100);
    
    // Reply Form
    document.getElementById('replyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = document.getElementById('replyMessage').value;
        const statusEl = document.getElementById('ticketStatusUpdate');
        const newStatus = statusEl ? statusEl.value : null;
        const btnSend = document.getElementById('btnSend');
        
        if (!message) return;
        
        btnSend.disabled = true;
        btnSend.innerHTML = 'Sending...';
        
        fetch(`/seller/tickets/${ticketId}/reply`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            // Assuming the backend can take a 'status' field when replying, 
            // otherwise we'd need to add that logic to SellerTicketController@reply.
            body: JSON.stringify({ message: message, status: newStatus })
        })
        .then(r => r.json())
        .then(data => {
            if (data.error === false || data.status === 'success' || !data.error) {
                document.getElementById('replyMessage').value = '';
                successAlert.style.display = 'flex';
                // Reload the page to show the new message and status
                setTimeout(() => { 
                    window.location.reload(); 
                }, 1000);
            } else {
                alert(data.message || 'Failed to send reply.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Failed to send reply.');
        })
        .finally(() => {
            btnSend.disabled = false;
            btnSend.innerHTML = '<i class="fa-solid fa-paper-plane"></i> ' + (document.getElementById('ticketStatusUpdate') ? 'Send Reply & Update Ticket' : 'Send Reply');
        });
    });
});
</script>
@endsection
