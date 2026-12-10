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
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalReports = Report::count();

        $pendingTeachers = User::where('role', 'teacher')
            ->where('is_active', false)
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
