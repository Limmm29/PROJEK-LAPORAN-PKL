<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReportReview;
use App\Models\ReviewComment;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index()
    {
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $comments = ReviewComment::with([
            'review.submission.report.student',
            'reportSection',
            'commenter',
            'replies.commenter',
        ])
            ->whereHas('review', function ($query) use ($teacher) {
                $query->where('reviewer_id', Auth::id())
                    ->whereHas('submission', function ($submissionQuery) use ($teacher) {
                        $submissionQuery->where('teacher_id', $teacher->id);
                    });
            })
            ->latest()
            ->paginate(10);

        return view('teacher.comments.index', compact(
            'comments',
            'teacher'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_id' => [
                'required',
                'exists:report_reviews,id',
            ],
            'report_section_id' => [
                'nullable',
                'exists:report_sections,id',
            ],
            'parent_comment_id' => [
                'nullable',
                'exists:review_comments,id',
            ],
            'comment_content' => [
                'required',
                'string',
            ],
            'comment_type' => [
                'required',
                'in:general,correction,suggestion',
            ],
        ]);

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $review = ReportReview::where('id', $validated['review_id'])
            ->where('reviewer_id', Auth::id())
            ->whereHas('submission', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->firstOrFail();

        if (!empty($validated['parent_comment_id'])) {
            $parentComment = ReviewComment::where(
                'id',
                $validated['parent_comment_id']
            )
                ->where('review_id', $review->id)
                ->firstOrFail();

            if ($parentComment->parent_comment_id !== null) {
                return back()->withErrors([
                    'parent_comment_id' => 'Balasan hanya dapat diberikan pada komentar utama.',
                ])->withInput();
            }
        }

        ReviewComment::create([
            'review_id' => $review->id,
            'report_section_id' => $validated['report_section_id'] ?? null,
            'parent_comment_id' => $validated['parent_comment_id'] ?? null,
            'commented_by' => Auth::id(),
            'comment_type' => $validated['comment_type'],
            'comment_content' => $validated['comment_content'],
            'resolution_status' => 'open',
        ]);

        return back()->with(
            'success',
            'Komentar berhasil dikirim.'
        );
    }

    public function resolve($id)
    {
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $comment = ReviewComment::where('id', $id)
            ->where('resolution_status', 'student_fixed')
            ->whereHas('review', function ($query) use ($teacher) {
                $query->where('reviewer_id', Auth::id())
                    ->whereHas('submission', function ($submissionQuery) use ($teacher) {
                        $submissionQuery->where('teacher_id', $teacher->id);
                    });
            })
            ->firstOrFail();

        $comment->update([
            'resolution_status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with(
            'success',
            'Perbaikan komentar berhasil dikonfirmasi.'
        );
    }
}
