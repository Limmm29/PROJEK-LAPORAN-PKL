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
            ->where('recipient_teacher_id', $teacher->id)
            ->latest('submitted_at')
            ->paginate(10);

        return view('teacher.reports.index', compact(
            'teacher',
            'submissions'
        ));
    }

    public function show($id)
    {
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $submission = ReportSubmission::with([
            'report.student.user',
            'report.sections.children',
            'report.versions',
            'submitter',
            'reviews.reviewer',
            'reviews.comments.commenter',
        ])
            ->where('recipient_teacher_id', $teacher->id)
            ->findOrFail($id);

        return view('teacher.reports.show', compact(
            'teacher',
            'submission'
        ));
    }
}
