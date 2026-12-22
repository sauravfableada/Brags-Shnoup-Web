<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommentReport;
use App\Models\VideoComment;

class AdminCommentReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = trim($request->input('search', ''));

        $query = CommentReport::with(['comment.user', 'comment.video', 'user'])
            ->orderBy('created_at', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%")
                  ->orWhereHas('comment', function ($cq) use ($search) {
                      $cq->where('comment', 'like', "%{$search}%");
                  });
            });
        }

        $reports = $query->paginate(20);

        return view('admin.comment_reports.index', compact('reports', 'status', 'search'));
    }

    public function destroyComment($id)
    {
        $report = CommentReport::findOrFail($id);
        
        if ($report->comment) {
            $video = $report->comment->video;
            $report->comment->delete();
            
            if ($video && $video->comments_count > 0) {
                $video->decrement('comments_count');
            }
        }

        $report->status = 'actioned';
        $report->save();

        return redirect()->back()->with('success', 'Inappropriate comment deleted and report marked as actioned.');
    }

    public function dismissReport($id)
    {
        $report = CommentReport::findOrFail($id);
        $report->status = 'dismissed';
        $report->save();

        return redirect()->back()->with('success', 'Comment report dismissed.');
    }
}
