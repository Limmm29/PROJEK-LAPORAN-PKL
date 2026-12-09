<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReportSubmission;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        
        $submissions = ReportSubmission::with([
            'report',
            'submitter',
        ])
            ->where('teacher_id', $teacher->id)
            ->latest('submitted_at')
            ->paginate(10);

        return view('teacher.reports.index', compact(
            'teacher',
            'submissions'
        ));
    }
}