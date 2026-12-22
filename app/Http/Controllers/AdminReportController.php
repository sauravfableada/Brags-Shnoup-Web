<?php

namespace App\Http\Controllers;

use App\Models\ContentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Video;

class AdminReportController extends Controller
{
    /**
     * Display a listing of all reports.
     */
    public function index(Request $request)
    {
        // $query = ContentReport::with('user', 'reportable')
        //     ->orderBy('created_at', 'desc');

        $query = ContentReport::with('user', 'reportable')
    ->orderBy('id', 'asc');

// Seller should only see reports for their own videos
if (auth()->user()->role == 'seller') {

    $videoIds = Video::where('seller_id', auth()->id())
        ->pluck('id');

    $query->where('reportable_type', Video::class)
          ->whereIn('reportable_id', $videoIds);
}

        // Search by customer name, reason, or report ID
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('reason', 'like', "%{$search}%")
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by report type (reportable_type)
        if ($request->filled('reportable_type')) {
            $query->where('reportable_type', $request->input('reportable_type'));
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $perPage = $request->input('per_page', 10);
        $reports = $query->paginate($perPage)->withQueryString();

        // Get distinct report types for filter dropdown
        $reportTypes = ContentReport::distinct()
            ->pluck('reportable_type')
            ->toArray();

        // Dashboard statistics
        // $statistics = [
        //     'total' => ContentReport::count(),
        //     'pending' => ContentReport::where('status', 'pending')->count(),
        //     'approved' => ContentReport::where('status', 'approved')->count(),
        //     'rejected' => ContentReport::where('status', 'rejected')->count(),
        // ];

        $statisticsQuery = ContentReport::query();

if (auth()->user()->role == 'seller') {

    $videoIds = Video::where('seller_id', auth()->id())
        ->pluck('id');

    $statisticsQuery->where('reportable_type', Video::class)
                    ->whereIn('reportable_id', $videoIds);
}

$statistics = [
    'total' => (clone $statisticsQuery)->count(),
    'pending' => (clone $statisticsQuery)->where('status', 'pending')->count(),
    'approved' => (clone $statisticsQuery)->where('status', 'approved')->count(),
    'rejected' => (clone $statisticsQuery)->where('status', 'rejected')->count(),
];

        return view('admin.reports.index', compact('reports', 'reportTypes', 'statistics'));
    }

    /**
     * Display a specific report.
     */
    public function show($id)
    {
        $report = ContentReport::with('user', 'reportable')->findOrFail($id);

        return view('admin.reports.show', compact('report'));
    }

    /**
     * Update the status of a report via AJAX or form submission.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $report = ContentReport::findOrFail($id);
        $report->update(['status' => $validated['status']]);

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Report status updated successfully.',
                'status' => $report->status,
            ]);
        }

        return redirect()->route('admin.reports.show', $report->id)
            ->with('success', 'Report status updated successfully.');
    }

    /**
     * Delete a report.
     */
    public function destroy(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        $report->delete();

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Report deleted successfully.',
            ]);
        }

        return redirect()->route('admin.reports.index')
            ->with('success', 'Report deleted successfully.');
    }

    /**
     * Bulk update status (for future use with checkboxes).
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:content_reports,id',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        ContentReport::whereIn('id', $validated['ids'])
            ->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Reports updated successfully.',
            'count' => count($validated['ids']),
        ]);
    }

    /**
     * Export reports to CSV (optional enhancement).
     */
    public function export(Request $request)
    {
        $query = ContentReport::with('user', 'reportable')
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('reason', 'like', "%{$search}%")
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $reports = $query->get();

        $filename = 'reports_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($reports) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Report ID', 'Customer Name', 'Email', 'Type', 'Reason', 'Status', 'Created At']);

            foreach ($reports as $report) {
                fputcsv($file, [
                    $report->id,
                    $report->user->name ?? 'N/A',
                    $report->user->email ?? 'N/A',
                    $report->reportable_type,
                    $report->reason,
                    $report->status,
                    $report->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Unpublish a video associated with a report and notify the seller.
     */
    public function unpublishVideo(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        
        if (class_basename($report->reportable_type) !== 'Video') {
            return response()->json(['success' => false, 'message' => 'Report is not for a video.']);
        }

        $video = $report->reportable;
        if (!$video) {
            return response()->json(['success' => false, 'message' => 'Video not found.']);
        }

        // Unpublish video (set status to rejected)
        $video->update(['status' => 'rejected']);

        // Update report status to approved (meaning action was taken)
        $report->update(['status' => 'approved']);

        // Notify Seller
        $seller = $video->seller;
        if ($seller) {
            \App\Models\Notification::create([
                'user_id' => $seller->id,
                'type' => 'warning',
                'title' => 'Video Unpublished',
                'message' => "Your video (#{$video->id}) has been unpublished by an administrator due to a content report. Reason: {$report->reason}",
                'icon' => 'fa-solid fa-triangle-exclamation',
                'action_url' => "/videos/{$video->id}",
                'action_label' => 'View Video',
                'is_read' => false,
            ]);

            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "Hello {$seller->name},\n\nYour video (#{$video->id}) has been unpublished by an administrator due to a content report.\n\nReason: {$report->reason}\n\nPlease review our content guidelines.",
                    function ($message) use ($seller) {
                        $message->to($seller->email)
                                ->subject('Important: Your video has been unpublished');
                    }
                );
            } catch (\Exception $e) {
                // Ignore email failure
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Video unpublished and seller notified.',
        ]);
    }

    /**
     * Delete a video associated with a report and notify the seller.
     */
    public function deleteVideo(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        
        if (class_basename($report->reportable_type) !== 'Video') {
            return response()->json(['success' => false, 'message' => 'Report is not for a video.']);
        }

        $video = $report->reportable;
        if (!$video) {
            return response()->json(['success' => false, 'message' => 'Video not found.']);
        }

        $videoId = $video->id;

        // Delete video
        $video->delete();

        // Update report status to approved
        $report->update(['status' => 'approved']);

        // Notify Seller
        $seller = \App\Models\User::find($video->seller_id);
        if ($seller) {
            \App\Models\Notification::create([
                'user_id' => $seller->id,
                'type' => 'error',
                'title' => 'Video Deleted',
                'message' => "Your video (#{$videoId}) has been deleted by an administrator due to a severe content violation. Reason: {$report->reason}",
                'icon' => 'fa-solid fa-trash',
                'action_url' => "#",
                'action_label' => '',
                'is_read' => false,
            ]);

            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "Hello {$seller->name},\n\nYour video (#{$videoId}) has been deleted by an administrator due to a severe content violation.\n\nReason: {$report->reason}\n\nFurther violations may lead to account suspension.",
                    function ($message) use ($seller) {
                        $message->to($seller->email)
                                ->subject('Important: Your video has been deleted');
                    }
                );
            } catch (\Exception $e) {
                // Ignore email failure
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Video deleted and seller notified.',
        ]);
    }

    /**
     * Issue an official warning to the seller from a report.
     */
    public function issueWarning(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        $request->validate(['message' => 'required|string|max:1000']);

        $seller = $this->getReportSeller($report);
        if (!$seller) {
            return response()->json(['success' => false, 'message' => 'Seller not found for this report.']);
        }

        $warningMessage = $request->input('message');

        $seller->increment('warnings_count');
        $report->update(['status' => 'approved']);

        try {
            \App\Services\NotificationService::send($seller->id, 'Official Warning Issued', "Official Warning: {$warningMessage}");
        } catch (\Exception $e) {}

        try {
            \Illuminate\Support\Facades\Mail::to($seller->email)->send(new \App\Mail\SellerWarningMail($seller, $warningMessage));
        } catch (\Exception $e) {}

        return response()->json(['success' => true, 'message' => 'Official warning issued to seller.']);
    }

    /**
     * Reduce seller's Account Health score from a report.
     */
    public function reduceHealth(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        $request->validate([
            'points' => 'required|integer|min:1|max:100',
            'reason' => 'required|string|max:1000'
        ]);

        $seller = $this->getReportSeller($report);
        if (!$seller) {
            return response()->json(['success' => false, 'message' => 'Seller not found for this report.']);
        }

        $points = (int)$request->input('points');
        $reason = $request->input('reason');

        $currentScore = is_null($seller->health_score) ? 100 : (int)$seller->health_score;
        $newScore = max(0, $currentScore - $points);

        $seller->update(['health_score' => $newScore]);
        $report->update(['status' => 'approved']);

        try {
            \App\Services\NotificationService::send(
                $seller->id,
                'Account Health Deduction',
                "Your Account Health score has been reduced by {$points} points (Current Score: {$newScore}%). Reason: {$reason}"
            );
        } catch (\Exception $e) {}

        return response()->json(['success' => true, 'message' => "Account health reduced by {$points} points."]);
    }

    /**
     * Suspend seller account from a report.
     */
    public function suspendSellerFromReport(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        $request->validate(['reason' => 'required|string|max:1000']);

        $seller = $this->getReportSeller($report);
        if (!$seller) {
            return response()->json(['success' => false, 'message' => 'Seller not found for this report.']);
        }

        $reason = $request->input('reason');

        $seller->update([
            'seller_status' => 'suspended',
            'pw_user_status' => 'suspended',
            'suspension_reason' => $reason
        ]);
        $report->update(['status' => 'approved']);

        try {
            \App\Services\NotificationService::send($seller->id, 'Account Suspended', "Your account has been suspended. Reason: {$reason}");
            \Illuminate\Support\Facades\Mail::to($seller->email)->send(new \App\Mail\SellerSuspendedMail($seller, $reason));
        } catch (\Exception $e) {}

        return response()->json(['success' => true, 'message' => 'Seller account suspended.']);
    }

    /**
     * Ban seller account permanently from a report.
     */
    public function banSellerFromReport(Request $request, $id)
    {
        $report = ContentReport::findOrFail($id);
        $request->validate(['reason' => 'required|string|max:1000']);

        $seller = $this->getReportSeller($report);
        if (!$seller) {
            return response()->json(['success' => false, 'message' => 'Seller not found for this report.']);
        }

        $reason = $request->input('reason');

        $seller->update([
            'seller_status' => 'banned',
            'pw_user_status' => 'banned',
            'ban_reason' => $reason
        ]);
        $report->update(['status' => 'approved']);

        // Unpublish seller's videos
        Video::where('seller_id', $seller->id)->update(['status' => 'rejected']);

        try {
            \App\Services\NotificationService::send($seller->id, 'Account Terminated', "Your account has been permanently banned. Reason: {$reason}");
            \Illuminate\Support\Facades\Mail::to($seller->email)->send(new \App\Mail\SellerBannedMail($seller, $reason));
        } catch (\Exception $e) {}

        return response()->json(['success' => true, 'message' => 'Seller account permanently banned.']);
    }

    private function getReportSeller(ContentReport $report)
    {
        if ($report->reportable_type === Video::class || class_basename($report->reportable_type) === 'Video') {
            $video = $report->reportable;
            return $video ? \App\Models\User::find($video->seller_id) : null;
        } elseif ($report->reportable_type === \App\Models\User::class || class_basename($report->reportable_type) === 'User') {
            return $report->reportable;
        }
        return null;
    }
}
