<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = TeacherProfile::with(['user', 'school'])
            ->whereHas('user', function ($query) {
                $query->where('is_active', true)
                      ->where('role', 'teacher');
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")
                      ->orWhere('nip', 'like', "%$search%");
                });
            })
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $school = \App\Models\School::where('is_active', true)->first();

        return view('admin.teachers.create', compact('school'));
    }
}
