<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = DB::table('student_profiles')
            ->leftJoin('schools', 'student_profiles.school_id', '=', 'schools.id')
            ->select(
                'student_profiles.*',
                'schools.name as school_name'
            )
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_profiles.full_name', 'like', "%$search%")
                        ->orWhere('student_profiles.nisn', 'like', "%$search%")
                        ->orWhere('student_profiles.nis', 'like', "%$search%");
                });
            })
            ->orderBy('student_profiles.full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }
}
