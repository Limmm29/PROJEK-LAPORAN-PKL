<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\ActivityLogger;
use Carbon\Carbon;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $students = StudentProfile::with([
            'user',
            'teacherAssignments' => function ($query) {
                $query->where('is_active', true)
                    ->with('teacher');
            }
        ])
            ->whereHas('user', function ($query) {
                $query->where('is_active', true)
                    ->where('role', 'student');
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")
                        ->orWhere('nisn', 'like', "%$search%");
                });
            })
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.assignments.index', compact('students'));
    }

    public function create()
    {
        $students = StudentProfile::whereHas('user', function ($query) {
            $query->where('is_active', true)
                ->where('role', 'student');
        })->orderBy('full_name')->get();

        $teachers = TeacherProfile::whereHas('user', function ($query) {
            $query->where('is_active', true)
                ->where('role', 'teacher');
        })->orderBy('full_name')->get();

        return view('admin.assignments.create', compact('students', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:student_profiles,id',
            'teacher_id' => 'required|exists:teacher_profiles,id',
            'start_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $student = StudentProfile::whereHas('user', function ($query) {
            $query->where('is_active', true)
                ->where('role', 'student');
        })->findOrFail($validated['student_id']);

        $teacher = TeacherProfile::whereHas('user', function ($query) {
            $query->where('is_active', true)
                ->where('role', 'teacher');
        })->findOrFail($validated['teacher_id']);

        $previousAssignment = TeacherAssignment::where('student_id', $student->id)
            ->where('is_active', true)
            ->with('teacher')
            ->first();

        DB::transaction(function () use ($validated, $student, $teacher) {
            $previousAssignment = TeacherAssignment::where('student_id', $student->id)
                ->where('is_active', true)
                ->first();

            if ($previousAssignment) {
                $previousAssignment->update([
                    'is_active' => false,
                    'end_date' => Carbon::parse($validated['start_date'])
                        ->subDay()
                        ->toDateString(),
                ]);
            }

            TeacherAssignment::create([
                'student_id' => $student->id,
                'teacher_id' => $teacher->id,
                'assigned_by' => auth()->id(),
                'assigned_at' => now(),
                'start_date' => $validated['start_date'],
                'is_active' => true,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($previousAssignment) {
            ActivityLogger::log(
                'teacher_assignment_changed',
                'Mengganti guru pembimbing ' . $student->full_name .
                ' dari ' . ($previousAssignment->teacher->full_name ?? 'guru sebelumnya') .
                ' menjadi ' . $teacher->full_name,
                'StudentProfile',
                $student->id
            );
        } else {
            ActivityLogger::log(
                'teacher_assigned',
                'Menugaskan ' . $teacher->full_name .
                ' sebagai guru pembimbing ' . $student->full_name,
                'StudentProfile',
                $student->id
            );
        }

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Guru pembimbing berhasil ditugaskan.');
    }

    public function history($studentId)
    {
        $student = StudentProfile::with('user')
            ->findOrFail($studentId);

        $assignments = TeacherAssignment::with(['teacher', 'assignedBy'])
            ->where('student_id', $studentId)
            ->orderByDesc('start_date')
            ->get();

        return view('admin.assignments.history', compact(
            'student',
            'assignments'
        ));
    }
}
