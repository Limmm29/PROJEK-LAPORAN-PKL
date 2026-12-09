<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReportReview;
use App\Models\ReviewComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index()
    {
        $comments = ReviewComment::with([
            'review.submission.report',
            'reportSection',
            'commenter',
        ])
            ->whereHas('review', function ($query) {
                $query->where('reviewer_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('teacher.comments.index', compact(
            'comments'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'review_id' => 'required|exists:report_reviews,id',
            'report_section_id' => 'nullable|exists:report_sections,id',
            'comment_content' => 'required|string',
            'comment_type' => 'required|in:general,revision',
        ]);

        $review = ReportReview::where('id', $request->review_id)
            ->where('reviewer_id', Auth::id())
            ->firstOrFail();

        ReviewComment::create([
            'review_id' => $review->id,
            'report_section_id' => $request->report_section_id,
            'commented_by' => Auth::id(),
            'comment_type' => $request->comment_type,
            'comment_content' => $request->comment_content,
            'resolution_status' => 'open',
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }
}
