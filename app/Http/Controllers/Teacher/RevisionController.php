<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReviewComment;
use Illuminate\Support\Facades\Auth;

class RevisionController extends Controller
{
    public function index()
    {
        
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        // Mengambil komentar revisi dari pemeriksaan guru
        $revisions = ReviewComment::with([
            'review.submission.report',
            'reportSection',
            'commenter',
            'replies',
        ])
            ->whereHas('review', function ($query) use ($teacher) {
                $query->where('reviewed_by', $teacher->id);
            })
            ->where('comment_type', 'revision')
            ->latest()
            ->paginate(10);

        return view('teacher.revisions.index', compact(
            'teacher',
            'revisions'
        ));
    }
}