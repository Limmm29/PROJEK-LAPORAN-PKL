<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReviewComment;
use App\Models\TeacherProfile;
use Illuminate\Support\Facades\Auth;

class RevisionController extends Controller
{
    public function index()
    {
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $revisions = ReviewComment::with([
            'review.submission.report',
            'reportSection',
            'commenter',
            'replies',
        ])
            ->whereHas('review', function ($query) use ($teacher) {
                $query->where('reviewer_id', Auth::id())
                    ->where('decision', 'revision_requested')
                    ->whereHas('submission', function ($submissionQuery) use ($teacher) {
                        $submissionQuery->where('teacher_id', $teacher->id);
                    });
            })
            ->whereIn('comment_type', ['general', 'correction', 'suggestion'])
            ->latest()
            ->paginate(10);

        return view('teacher.revisions.index', compact(
            'revisions',
            'teacher'
        ));
    }
}
