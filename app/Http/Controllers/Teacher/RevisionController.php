<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReviewComment;
use Illuminate\Support\Facades\Auth;

class RevisionController extends Controller
{
    public function index()
    {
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
            'revisions'
        ));
    }
}
