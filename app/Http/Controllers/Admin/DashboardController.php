<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = DB::table('student_profiles')
            ->join('users', 'student_profiles.user_id', '=', 'users.id')
            ->where('users.role', 'student')
            ->where('users.is_active', true)
            ->count();

        $totalTeachers = DB::table('teacher_profiles')
            ->join('users', 'teacher_profiles.user_id', '=', 'users.id')
            ->where('users.role', 'teacher')
            ->where('users.is_active', true)
            ->count();

        $totalReports = Report::count();

        $pendingTeachers = DB::table('teacher_profiles')
            ->join('users', 'teacher_profiles.user_id', '=', 'users.id')
            ->where('users.role', 'teacher')
            ->where('users.is_active', false)
            ->count();

        $recentActivities = DB::table('user_activities')
            ->leftJoin('users', 'user_activities.user_id', '=', 'users.id')
            ->select(
                'user_activities.description',
                'user_activities.activity_type',
                'user_activities.created_at',
                'users.name as user_name'
            )
            ->orderByDesc('user_activities.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalReports',
            'pendingTeachers',
            'recentActivities'
        ));
    }
}
