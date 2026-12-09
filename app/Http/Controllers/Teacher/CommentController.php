<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReportReview;
use App\Models\ReviewComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    
    public function index()
    {
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $comments = ReviewComment::with([
            'review.submission.report',
            'reportSection',
            'commenter',
        ])
            ->whereHas('review', function ($query) use ($teacher) {
                $query->where('reviewed_by', $teacher->id);
            })
            ->latest()
            ->paginate(10);

        return view('teacher.comments.index', compact(
            'teacher',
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

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $review = ReportReview::where('id', $request->review_id)
            ->where('reviewed_by', $teacher->id)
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