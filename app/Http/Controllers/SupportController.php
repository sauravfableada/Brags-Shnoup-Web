<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportTicketLog;
use App\Models\User;
use App\Models\Notification;

class SupportController extends Controller
{
    /**
     * Standard list of Support Categories.
     */
    public const CATEGORIES = [
        'Account',
        'Technical Issue',
        'Business/Seller',
        'SHNOUP Video',
        'Basket/Wishlist',
        'Report a Problem',
        'Other',
    ];

    /**
     * API: Get standard Support Categories.
     * GET /wp-json/brags/v1/customer/support-categories
     * GET /wp-json/brags/v1/vendor/support-categories
     */
    public function getCategories()
    {
        return response()->json([
            'status' => 'success',
            'data'   => [
                'categories' => self::CATEGORIES,
            ],
        ], 200);
    }

    private function listTickets(User $user)
    {
        $tickets = SupportTicket::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [];
        foreach ($tickets as $ticket) {
            $data[] = [
                'id'             => $ticket->id,
                'subject'        => $ticket->subject,
                'category'       => $ticket->category ?: 'Other',
                'status'         => $ticket->status ?: 'Open',
                'attachment_url' => $ticket->attachment_url ?: null,
                'created_at'     => $ticket->created_at->format('Y-m-d H:i:s'),
                'updated_at'     => $ticket->updated_at->format('Y-m-d H:i:s'),
            ];
        }

        return $data;
    }

    private function getTicketDetails(User $user, $ticketId)
    {
        $ticket = SupportTicket::where('id', intval($ticketId))
            ->where(function ($q) use ($user) {
                if ($user->role === 'administrator') {
                    // Admins can view any ticket
                } else {
                    $q->where('user_id', $user->id);
                }
            })->first();

        if (!$ticket) {
            return null;
        }

        // Parent message is index 0
        $repliesData = [
            [
                'id'             => 0,
                'message'        => nl2br(e($ticket->message)),
                'author'         => $ticket->name ?: 'You',
                'role'           => optional($ticket->user)->role ?? 'user',
                'attachment_url' => $ticket->attachment_url ?: null,
                'created_at'     => $ticket->created_at->format('Y-m-d H:i:s'),
            ]
        ];

        // Fetch logs
        $logs = SupportTicketLog::where('ticket_id', $ticket->id)->orderBy('created_at', 'asc')->get();
        foreach ($logs as $log) {
            $authorName = 'Admin / Agent';
            $role       = 'agent';

            if (intval($log->user_id) === intval($user->id)) {
                $authorName = $user->name ?: 'You';
                $role       = $user->role;
            } else {
                $logUser = User::find($log->user_id);
                if ($logUser) {
                    $authorName = $logUser->name;
                    $role       = $logUser->role;
                }
            }

            $repliesData[] = [
                'id'             => $log->id,
                'message'        => nl2br(e($log->message)),
                'author'         => $authorName,
                'role'           => $role,
                'attachment_url' => $log->attachment_url ?: null,
                'created_at'     => $log->created_at->format('Y-m-d H:i:s'),
            ];
        }

        return [
            'id'             => $ticket->id,
            'subject'        => $ticket->subject,
            'category'       => $ticket->category ?: 'Other',
            'status'         => $ticket->status ?: 'Open',
            'name'           => $ticket->name,
            'email'          => $ticket->email,
            'phone'          => $ticket->phone ?: '',
            'attachment_url' => $ticket->attachment_url ?: null,
            'created_at'     => $ticket->created_at->format('Y-m-d H:i:s'),
            'updated_at'     => $ticket->updated_at->format('Y-m-d H:i:s'),
            'replies'        => $repliesData,
        ];
    }

    private function createTicket(?User $user, Request $request)
    {
        $subject  = trim($request->input('subject', ''));
        $message  = trim($request->input('message', ''));
        $category = trim($request->input('category', 'Other'));
        if (!in_array($category, self::CATEGORIES)) {
            $category = 'Other';
        }

        if (empty($subject) || empty($message)) {
            return [
                'error'   => true,
                'code'    => 'missing_fields',
                'message' => 'Subject and message are required fields.',
            ];
        }

        $userName  = $user ? $user->name : trim($request->input('name', 'Customer'));
        $userEmail = $user ? $user->email : trim($request->input('email', ''));
        $userPhone = $user ? ($user->phone ?: '') : trim($request->input('phone', ''));
        $userId    = $user ? $user->id : 1;

        if (empty($userEmail)) {
            return [
                'error'   => true,
                'code'    => 'missing_fields',
                'message' => 'Email address is required.',
            ];
        }

        // Handle attachment file upload if present
        $attachmentUrl = null;
        if ($request->hasFile('attachment')) {
            $file     = $request->file('attachment');
            $relPath  = $file->store('support_attachments', 'public');
            $attachmentUrl = public_asset('storage/' . $relPath);
        } elseif ($request->filled('attachment_url')) {
            $attachmentUrl = $request->input('attachment_url');
        }

        $ticket = SupportTicket::create([
            'user_id'        => $userId,
            'name'           => $userName,
            'email'          => $userEmail,
            'phone'          => $userPhone,
            'subject'        => $subject,
            'category'       => $category,
            'message'        => $message,
            'attachment_url' => $attachmentUrl,
            'status'         => 'Open',
        ]);

        // Notify Administrator team
        $admins = User::where('role', 'administrator')->get();
        foreach ($admins as $admin) {
            try {
                Notification::create([
                    'user_id'      => $admin->id,
                    'type'         => 'info',
                    'title'        => 'New Support Ticket',
                    'message'      => "New ticket (#{$ticket->id}) created: {$subject} ({$category})",
                    'icon'         => 'fa-solid fa-headset',
                    'action_url'   => route('admin.support.show', $ticket->id),
                    'action_label' => 'View Ticket',
                ]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to create admin notification for ticket: " . $e->getMessage());
            }
        }

        return [
            'error' => false,
            'data'  => [
                'ticket_id'      => $ticket->id,
                'subject'        => $ticket->subject,
                'category'       => $ticket->category,
                'status'         => $ticket->status,
                'attachment_url' => $ticket->attachment_url,
                'message'        => "Your support ticket has been submitted successfully. We'll get back to you as soon as possible.",
            ]
        ];
    }

    private function replyTicket(User $user, $ticketId, Request $request)
    {
        $message = trim($request->input('message', ''));

        if (empty($message)) {
            return [
                'error'   => true,
                'code'    => 'missing_fields',
                'message' => 'Message is required to reply to ticket.',
            ];
        }

        $ticket = SupportTicket::where('id', intval($ticketId))
            ->where(function ($q) use ($user) {
                if ($user->role === 'administrator') {
                    // Admins can reply to any ticket
                } else {
                    $q->where('user_id', $user->id);
                }
            })->first();

        if (!$ticket) {
            return [
                'error'   => true,
                'code'    => 'ticket_not_found',
                'message' => 'Ticket not found or permission denied.',
            ];
        }

        // Handle attachment file upload if present
        $attachmentUrl = null;
        if ($request->hasFile('attachment')) {
            $file     = $request->file('attachment');
            $relPath  = $file->store('support_attachments', 'public');
            $attachmentUrl = public_asset('storage/' . $relPath);
        } elseif ($request->filled('attachment_url')) {
            $attachmentUrl = $request->input('attachment_url');
        }

        $log = SupportTicketLog::create([
            'ticket_id'      => $ticket->id,
            'user_id'        => $user->id,
            'message'        => $message,
            'attachment_url' => $attachmentUrl,
        ]);

        $ticket->touch();

        return [
            'error' => false,
            'data'  => [
                'reply_id'       => $log->id,
                'message'        => $log->message,
                'attachment_url' => $log->attachment_url,
                'created_at'     => $log->created_at->format('Y-m-d H:i:s'),
            ]
        ];
    }

    // ── Generic Auth User Endpoints ──

    public function getAuthCases(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'status'  => 'success',
            'message' => 'Support cases retrieved.',
            'data'    => $this->listTickets($user),
        ], 200);
    }

    public function getAuthCaseDetails(Request $request, $id)
    {
        $user = $request->user();
        $details = $this->getTicketDetails($user, $id);

        if (!$details) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'ticket_not_found',
                'message' => 'Ticket not found or permission denied.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Support case details retrieved.',
            'data'    => $details,
        ], 200);
    }

    public function createAuthCase(Request $request)
    {
        $user = $request->user();
        $res  = $this->createTicket($user, $request);

        if (isset($res['error']) && $res['error']) {
            return response()->json([
                'status'  => 'error',
                'code'    => $res['code'] ?? 'error',
                'message' => $res['message'] ?? 'An error occurred.',
            ], 400);
        }

        try {
            if (function_exists('configureMailSettings')) {
                configureMailSettings();
            }
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SupportAutoResponderMail());
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Support Auto-Responder Mail Error: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Support case created successfully.',
            'data'    => $res['data'] ?? null,
        ], 201);
    }

    // ── Customer Endpoints ──

    public function getCustomerTickets(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'status'  => 'success',
            'message' => 'Support cases retrieved.',
            'data'    => $this->listTickets($user),
        ], 200);
    }

    public function createCustomerTicket(Request $request)
    {
        $user = $request->user();
        $res  = $this->createTicket($user, $request);

        if ($res['error']) {
            return response()->json([
                'status'  => 'error',
                'code'    => $res['code'],
                'message' => $res['message'],
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => "Your support ticket has been submitted successfully. We'll get back to you as soon as possible.",
            'data'    => $res['data'],
        ], 201);
    }

    public function getCustomerTicketDetails(Request $request, $id)
    {
        $user    = $request->user();
        $details = $this->getTicketDetails($user, $id);

        if (!$details) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ticket not found or access denied.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Support case details retrieved.',
            'data'    => $details,
        ], 200);
    }

    public function customerReplyTicket(Request $request, $id)
    {
        $user = $request->user();
        $res  = $this->replyTicket($user, $id, $request);

        if ($res['error']) {
            return response()->json([
                'status'  => 'error',
                'code'    => $res['code'],
                'message' => $res['message'],
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Reply posted successfully.',
            'data'    => $res['data'],
        ], 201);
    }

    // ── Vendor Endpoints ──

    public function getVendorTickets(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'status'  => 'success',
            'message' => 'Support cases retrieved.',
            'data'    => $this->listTickets($user),
        ], 200);
    }

    public function createVendorTicket(Request $request)
    {
        $user = $request->user();
        $res  = $this->createTicket($user, $request);

        if ($res['error']) {
            return response()->json([
                'status'  => 'error',
                'code'    => $res['code'],
                'message' => $res['message'],
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => "Your support ticket has been submitted successfully. We'll get back to you as soon as possible.",
            'data'    => $res['data'],
        ], 201);
    }

    public function getVendorTicketDetails(Request $request, $id)
    {
        $user    = $request->user();
        $details = $this->getTicketDetails($user, $id);

        if (!$details) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ticket not found or access denied.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Support case details retrieved.',
            'data'    => $details,
        ], 200);
    }

    public function vendorReplyTicket(Request $request, $id)
    {
        $user = $request->user();
        $res  = $this->replyTicket($user, $id, $request);

        if ($res['error']) {
            return response()->json([
                'status'  => 'error',
                'code'    => $res['code'],
                'message' => $res['message'],
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Reply added successfully.',
            'data'    => $res['data'],
        ], 201);
    }
}
