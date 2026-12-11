<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = StudentProfile::with('user', 'school')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reports = $student->reports();

        $totalReports = (clone $reports)->count();

        $draftReports = (clone $reports)
            ->where('status', 'draft')
            ->count();

        $submittedReports = (clone $reports)
            ->where('status', 'submitted')
            ->count();

        $revisionReports = (clone $reports)
            ->where('status', 'revision')
            ->count();

        $approvedReports = (clone $reports)
            ->where('status', 'approved')
            ->count();

        $recentReports = (clone $reports)
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'totalReports',
            'draftReports',
            'submittedReports',
            'revisionReports',
            'approvedReports',
            'recentReports'
        ));
    }
}
