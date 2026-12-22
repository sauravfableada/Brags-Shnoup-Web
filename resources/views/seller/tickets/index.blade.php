@extends('layouts.app')

@section('scripts')
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
@endsection

@section('content')
<style>
    .tickets-container {
        /* padding: 30px; */
        background-color: transparent;
        font-family: 'Inter', 'Poppins', sans-serif;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .page-header { 
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    
    .header-text h1 {
        font-size: 1.8rem;
        margin: 0 0 4px 0;
        font-weight: 800;
        color: #111827;
    }
    
    .header-text p {
        font-size: 0.95rem;
        color: #6b7280;
        margin: 0;
    }
    
    .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .log-ticket-btn {
        background-color: #3b82f6;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s;
    }
    
    .log-ticket-btn:hover {
        background-color: #2563eb;
    }
    
    /* Stats Grid */
    .stats-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .stat-item {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
    }
    
    /* Separators between stats */
    .stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -10px;
        top: 10%;
        height: 80%;
        width: 1px;
        background-color: #e5e7eb;
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .icon-blue { background-color: #eff6ff; color: #3b82f6; }
    .icon-green { background-color: #f0fdf4; color: #10b981; }
    .icon-orange { background-color: #fff7ed; color: #f59e0b; }
    .icon-gray { background-color: #f3f4f6; color: #6b7280; }
    
    .stat-info h3 {
        font-size: 1.4rem;
        font-weight: 800;
        color: #111827;
        margin: 0 0 4px 0;
        line-height: 1;
    }
    
    .stat-info p.label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 2px 0;
    }
    
    .stat-info p.desc {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
    }

    /* Tickets Table */
    .tickets-table-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    
    .table-inner-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 32px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .table-inner-header h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }
    
    .table-search-container {
        position: relative;
    }
    
    .table-search-input {
        padding: 10px 16px 10px 40px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        color: #4b5563;
        width: 300px;
        outline: none;
        transition: border-color 0.2s;
    }
    
    .table-search-input:focus {
        border-color: #3b82f6;
    }
    
    .table-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.9rem;
    }
    
    .tickets-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    
    .tickets-table th {
        background-color: #ffffff;
        padding: 20px 32px;
        font-size: 0.75rem;
        font-weight: 800;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .tickets-table td {
        padding: 24px 32px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    
    .tickets-table tr:last-child td {
        border-bottom: none;
    }
    
    .tickets-table tr:hover {
        background-color: #f8fafc;
    }
    
    .ticket-id-text {
        font-weight: 700;
        color: #9ca3af;
        font-size: 0.85rem;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #3b82f6;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
    }
    
    .user-details {
        display: flex;
        flex-direction: column;
    }
    
    .user-name {
        font-weight: 700;
        color: #1f2937;
        font-size: 0.9rem;
    }
    
    .user-email {
        color: #9ca3af;
        font-size: 0.8rem;
        margin-top: 2px;
    }
    
    .subject-main {
        font-weight: 700;
        color: #1f2937;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }
    
    .subject-sub {
        color: #9ca3af;
        font-size: 0.8rem;
    }
    
    .status-text {
        font-weight: 700;
        font-size: 0.85rem;
        color: #1f2937;
    }
    
    .date-text {
        color: #9ca3af;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #eff6ff;
        color: #3b82f6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    
    .action-btn:hover {
        background-color: #dbeafe;
    }
    
    /* Modal Styles */
    .ticket-modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    .ticket-modal {
        background: #fff;
        width: 100%;
        max-width: 500px;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
    }
    .ticket-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .modal-back-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #3b82f6;
        color: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        background: transparent;
    }
    .modal-logo {
        height: 30px;
        color: #3b82f6;
        font-size: 1.5rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ticket-modal h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 24px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-size: 0.95rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.95rem;
        background-color: #f9fafb;
        color: #111827;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.2s;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: #3b82f6;
    }
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    .btn-submit-modal {
        width: 100%;
        background-color: #f59e0b;
        color: white;
        border: none;
        padding: 16px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-submit-modal:hover {
        background-color: #d97706;
    }
    
    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-item:nth-child(2)::after { display: none; }
        .tickets-table-container { overflow-x: auto; }
    }
    
    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; gap: 16px; }
        .stats-grid { grid-template-columns: 1fr; }
        .stat-item::after { display: none; }
    }
</style>

<div class="tickets-container">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Ticket History</h1>
            <p>View and manage all your support tickets in one place.</p>
        </div>
        <div class="header-actions">
            <button class="log-ticket-btn"><i class="fa-solid fa-plus"></i> Log New Ticket</button>
        </div>
    </div>
    
    <div class="stats-card">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-ticket"></i></div>
                <div class="stat-info">
                    <h3 id="stat-total">{{ $stats->total }}</h3>
                    <p class="label">Total Tickets</p>
                    <p class="desc">All time</p>
                </div>
            </div>
            
            <div class="stat-item">
                <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-info">
                    <h3 id="stat-resolved">{{ $stats->resolved }}</h3>
                    <p class="label">Resolved</p>
                    <p class="desc">All resolved</p>
                </div>
            </div>
            
            <div class="stat-item">
                <div class="stat-icon icon-orange"><i class="fa-solid fa-clock"></i></div>
                <div class="stat-info">
                    <h3 id="stat-progress">{{ $stats->inProgress }}</h3>
                    <p class="label">In Progress</p>
                    <p class="desc">Currently open</p>
                </div>
            </div>
            
            <div class="stat-item">
                <div class="stat-icon icon-gray"><i class="fa-solid fa-circle-xmark"></i></div>
                <div class="stat-info">
                    <h3 id="stat-closed">{{ $stats->closed }}</h3>
                    <p class="label">Closed</p>
                    <p class="desc">All closed</p>
                </div>
            </div>
        </div>
    </div>

    <div class="tickets-table-container">
        <div class="table-inner-header">
            <h2>All Support Tickets</h2>
            <div class="table-search-container">
                <i class="fa-solid fa-magnifying-glass table-search-icon"></i>
                <input type="text" id="searchInput" class="table-search-input" placeholder="Search tickets...">
            </div>
        </div>
        <table class="tickets-table" id="ticketsTable">
            <thead>
                <tr>
                    <th>TICKET ID</th>
                    <th>USER (SENDER)</th>
                    <th>SUBJECT</th>
                    <th>STATUS</th>
                    <th>LAST UPDATED</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td><span class="ticket-id-text">#TCK-{{ $ticket->id }}</span></td>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                                <div class="user-details">
                                    <span class="user-name">{{ auth()->user()->name }}</span>
                                    <span class="user-email">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="subject-main">{{ Str::limit($ticket->subject, 40) }}</div>
                            <div class="subject-sub">{{ Str::limit(strip_tags($ticket->message ?? ''), 40) }}</div>
                        </td>
                        <td>
                            <span class="status-text">{{ $ticket->status }}</span>
                        </td>
                        <td>
                            <span class="date-text">{{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y') }}</span>
                        </td>
                        <td>
                            <a href="{{ route('seller.tickets.show', $ticket->id) }}" class="action-btn" title="View Details">
                                <i class="fa-solid fa-comment"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                            No support tickets found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Log New Ticket Modal -->
<div class="ticket-modal-overlay" id="ticketModal">
    <div class="ticket-modal">
        <div class="ticket-modal-header">
            <button class="modal-back-btn" id="closeTicketModal"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="modal-logo">
                SHNOUP<i class="fa-solid fa-hand-pointer" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        
        <h2>Log New Ticket</h2>
        
        <form id="newTicketForm">
            <div class="form-group">
                <label>Subject</label>
                <input type="text" id="ticketSubject" placeholder="Enter ticket subject" required>
            </div>
            
            <div class="form-group">
                <label>Message</label>
                <textarea id="ticketMessage" placeholder="Describe your issue..." required></textarea>
            </div>
            
            <button type="submit" class="btn-submit-modal" id="submitTicketBtn">Submit Ticket</button>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    
    // Modal Logic
    const ticketModal = document.getElementById('ticketModal');
    const openBtn = document.querySelector('.log-ticket-btn');
    const closeBtn = document.getElementById('closeTicketModal');
    const ticketForm = document.getElementById('newTicketForm');
    const submitBtn = document.getElementById('submitTicketBtn');

    openBtn.addEventListener('click', () => {
        ticketModal.style.display = 'flex';
    });

    closeBtn.addEventListener('click', () => {
        ticketModal.style.display = 'none';
        ticketForm.reset();
    });

    ticketModal.addEventListener('click', (e) => {
        if (e.target === ticketModal) {
            ticketModal.style.display = 'none';
            ticketForm.reset();
        }
    });

    ticketForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const subject = document.getElementById('ticketSubject').value;
        const message = document.getElementById('ticketMessage').value;
        
        if (!subject || !message) return;
        
        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
        
        fetch('/seller/tickets/create', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ subject: subject, message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                ticketModal.style.display = 'none';
                ticketForm.reset();
                
                Swal.fire({
                    title: 'Success!',
                    text: 'Ticket created successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#1a8ce0'
                }).then(() => {
                    window.location.reload();
                });
            } else {  
                Swal.fire({
                    title: 'Error!',
                    text: data.message || 'Error submitting ticket.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#1a8ce0'
                });
            }
        })
        .catch(error => {
            console.error('Error submitting ticket:', error);
            Swal.fire({
                title: 'Error!',
                text: 'Failed to submit ticket.',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#1a8ce0'
            });
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Submit Ticket';
        });
    });

    if ($('.tickets-table').length) {
        if ($('#ticketsTable tbody tr:first td').attr('colspan')) {
            return;
        }

        if ($.fn.DataTable.isDataTable('#ticketsTable')) {
            $('#ticketsTable').DataTable().destroy();
        }

        let table = $('#ticketsTable').DataTable({
            paging: true,
            pageLength: 10,
            searching: true,
            info: true,
            ordering: true,
            order: [], // No initial sorting
            columnDefs: [
                { orderable: false, targets: -1 } // Disable sort on Actions column
            ],
            autoWidth: false,
            language: { emptyTable: "No tickets found." },
            dom: 't<"bottom"p>' // Hide default search bar to use custom one
        });

        // Connect custom search box
        $('#searchInput').on('keyup', function() {
            table.search(this.value).draw();
        });
    }
});
</script>
@endsection
