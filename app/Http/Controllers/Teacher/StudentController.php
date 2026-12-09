<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\TeacherAssignment;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        
        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        
        $students = TeacherAssignment::with([
            'student.user',
            'student.school',
        ])
            ->where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now()->toDateString());
            })
            ->get()
            ->pluck('student')
            ->filter()
            ->unique('id')
            ->values();

        return view('teacher.students.index', compact(
            'teacher',
            'students'
        ));
    }
}