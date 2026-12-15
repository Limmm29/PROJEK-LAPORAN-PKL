<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\TeacherAssignment;
use App\Models\ReportSubmission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = TeacherProfile::where(
            'user_id',
            Auth::id()
        )->firstOrFail();

        $studentIds = TeacherAssignment::where(
            'teacher_id',
            $teacher->id
        )
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now()->toDateString());
            })
            ->pluck('student_id')
            ->unique();

        $submissions = ReportSubmission::with([
            'report',
            'submitter',
        ])
            ->where('teacher_id', $teacher->id)
            ->latest('submitted_at');

        $totalStudents = $studentIds->count();

        $totalSubmissions = (clone $submissions)->count();

        $pendingReports = (clone $submissions)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();

        $revisionReports = (clone $submissions)
            ->where('status', 'revision_requested')
            ->count();

        $approvedReports = (clone $submissions)
            ->where('status', 'approved')
            ->count();

        // Menampilkan seluruh pengajuan laporan
        $recentSubmissions = (clone $submissions)->get();

        return view('teacher.dashboard', compact(
            'teacher',
            'totalStudents',
            'totalSubmissions',
            'pendingReports',
            'revisionReports',
            'approvedReports',
            'recentSubmissions'
        ));
    }
}
