<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerTicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Calculate stats for all tickets (unfiltered)
        $allTickets = \App\Models\SupportTicket::where('user_id', $user->id)->get();
        $total = $allTickets->count();
        $resolved = $allTickets->filter(fn($t) => strtolower($t->status) === 'resolved')->count();
        $closed = $allTickets->filter(fn($t) => strtolower($t->status) === 'closed')->count();
        $inProgress = $total - $resolved - $closed;
        
        $stats = (object)[
            'total' => $total,
            'resolved' => $resolved,
            'inProgress' => $inProgress,
            'closed' => $closed
        ];

        // Base query for datatable
        $query = \App\Models\SupportTicket::where('user_id', $user->id);
        
        // Search Filter
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }
        
        // Sorting Logic
        $sortCol = $request->get('sort_col', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        
        // Keep fallback for the dropdown select if still used
        $sort = $request->get('sort');
        if ($sort === 'oldest') {
            $sortCol = 'created_at'; $sortDir = 'asc';
        } elseif ($sort === 'active') {
            $query->whereNotIn('status', ['Closed', 'closed']);
            $sortCol = 'created_at'; $sortDir = 'desc';
        } elseif ($sort === 'closed') {
            $query->whereIn('status', ['Closed', 'closed']);
            $sortCol = 'created_at'; $sortDir = 'desc';
        }
        
        // Apply sorting
        $allowedSortCols = ['id', 'subject', 'status', 'created_at'];
        if (in_array($sortCol, $allowedSortCols)) {
            $query->orderBy($sortCol, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        // Get all tickets
        $allResults = $query->get();
        
        // Map collection to expected object format
        $tickets = $allResults->map(function($t) {
            $status = $t->status ?: 'Open';
            $lowerStatus = strtolower($status);
            return (object)[
                'id' => $t->id,
                'subject' => $t->subject,
                'message' => $t->message,
                'status' => $status,
                'is_active' => $lowerStatus !== 'closed',
                'created_at' => $t->created_at->format('M d, Y'),
                'timestamp' => $t->created_at->timestamp
            ];
        });

        return view('seller.tickets.index', compact('tickets', 'stats'));
    }

    public function show($id, Request $request)
    {
        $user = $request->user();
        $ticket = \App\Models\SupportTicket::where('id', intval($id))->where('user_id', $user->id)->first();

        if (!$ticket) {
            return redirect()->route('seller.tickets.index')->with('error', 'Ticket not found.');
        }

        $repliesData = [
            (object)[
                'id'         => 0,
                'message'    => nl2br(e($ticket->message)),
                'author'     => $ticket->name ?: 'You',
                'role'       => $user->role,
                'created_at' => $ticket->created_at->format('M d, Y H:i'),
            ]
        ];

        $logs = \App\Models\SupportTicketLog::with('user')->where('ticket_id', $ticket->id)->orderBy('created_at', 'asc')->get();
        foreach ($logs as $log) {
            $authorName = $log->user ? $log->user->name : 'Admin';
            $authorRole = $log->user ? $log->user->role : 'admin';
            
            $repliesData[] = (object)[
                'id'         => $log->id,
                'message'    => nl2br(e($log->message)),
                'author'     => $authorName,
                'role'       => $authorRole,
                'created_at' => $log->created_at->format('M d, Y H:i'),
            ];
        }

        return view('seller.tickets.show', compact('ticket', 'repliesData'));
    }
}
