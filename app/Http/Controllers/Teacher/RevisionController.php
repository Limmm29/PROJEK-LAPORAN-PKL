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
        $teacher = TeacherProfile::where('user_id', Auth::id())->firstOrFail();

        $revisions = ReviewComment::with([
            'review.submission.report',
            'reportSection',
            'commenter',
            'replies',
        ])
            ->whereHas('review', function ($query) {
                $query->where('reviewer_id', Auth::id());
            })
            ->where('comment_type', 'revision')
            ->latest()
            ->paginate(10);

        return view('teacher.revisions.index', compact(
            'revisions',
            'teacher'
        ));
    }
}
