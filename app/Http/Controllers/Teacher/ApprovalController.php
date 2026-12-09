<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReportReview;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        
        $approvals = ReportReview::with([
            'submission.report',
            'submission.submitter',
        ])
            ->where('reviewed_by', $teacher->id)
            ->where('review_status', 'approved')
            ->latest('reviewed_at')
            ->paginate(10);

        return view('teacher.approvals.index', compact(
            'teacher',
            'approvals'
        ));
    }
}