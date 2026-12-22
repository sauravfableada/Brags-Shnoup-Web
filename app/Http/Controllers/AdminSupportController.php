<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\SupportTicketLog;
use Illuminate\Http\Request;

class AdminSupportController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with('user')->orderBy('created_at', 'desc');
        
        if (auth()->user()->role === 'seller') {
            $query->where('user_id', auth()->id());
        }
        
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
         // Save Sort
    if ($request->ajax() && $request->has('sort')) {
        session(['support_sort' => $request->sort]);
    }

    $sort = session('support_sort', 'date_desc');

    switch ($sort) {

        case 'user_asc':
            $query->orderBy('name');
            break;

        case 'user_desc':
            $query->orderByDesc('name');
            break;

        case 'subject_asc':
            $query->orderBy('subject');
            break;

        case 'subject_desc':
            $query->orderByDesc('subject');
            break;

        case 'date_asc':
            $query->orderBy('updated_at');
            break;

        default:
            $query->orderByDesc('updated_at');
            break;
    }

    $tickets = $query->paginate(10)->withQueryString();
        return view('admin.support.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = SupportTicket::with(['user', 'logs.user'])->findOrFail($id);
        
        if (auth()->user()->role === 'seller' && $ticket->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $user = $request->user();

        if ($user->role === 'seller' && $ticket->user_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'message'    => 'required|string',
            'status'     => 'required|string|in:Open,In Progress,Resolved',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,avif,pdf,doc,docx|max:10240',
        ]);

        $attachmentUrl = null;
        if ($request->hasFile('attachment')) {
            $file    = $request->file('attachment');
            $relPath = $file->store('support_attachments', 'public');
            $attachmentUrl = public_asset('storage/' . $relPath);
        }

        SupportTicketLog::create([
            'ticket_id'      => $ticket->id,
            'user_id'        => $user->id,
            'message'        => $validated['message'],
            'attachment_url' => $attachmentUrl,
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->route('admin.support.show', $ticket->id)->with('success', 'Reply sent successfully and status updated.');
    }

    public function create()
    {
        return view('admin.support.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        SupportTicket::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?: '',
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'Open',
        ]);

        return redirect()->route('admin.support.index')->with('success', 'Support ticket created successfully.');
    }
}
