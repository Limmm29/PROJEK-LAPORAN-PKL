<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Support\ActivityLogger;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = DB::table('student_profiles')
            ->leftJoin('schools', 'student_profiles.school_id', '=', 'schools.id')
            ->join('users', 'student_profiles.user_id', '=', 'users.id')
            ->where('users.is_active', true)
            ->where('users.role', 'student')
            ->select(
                'student_profiles.*',
                'schools.school_name as school_name'
            )
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_profiles.full_name', 'like', "%$search%")
                        ->orWhere('student_profiles.nisn', 'like', "%$search%");
                });
            })
            ->orderBy('student_profiles.full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function archive()
    {
        $students = DB::table('student_profiles')
            ->join('users', 'student_profiles.user_id', '=', 'users.id')
            ->leftJoin('schools', 'student_profiles.school_id', '=', 'schools.id')
            ->where('users.is_active', false)
            ->where('users.role', 'student')
            ->select(
                'student_profiles.*',
                'users.email',
                'schools.school_name as school_name'
            )
            ->orderBy('student_profiles.full_name')
            ->paginate(10);

        return view('admin.students.archive', compact('students'));
    }

    public function show($id)
    {
        $student = DB::table('student_profiles')
            ->leftJoin('schools', 'student_profiles.school_id', '=', 'schools.id')
            ->leftJoin('users', 'student_profiles.user_id', '=', 'users.id')
            ->select(
                'student_profiles.*',
                'schools.school_name',
                'users.email'
            )
            ->where('student_profiles.id', $id)
            ->first();

        if (!$student) {
            abort(404);
        }

        return view('admin.students.show', compact('student'));
    }

    public function create()
    {
        $schools = DB::table('schools')
            ->where('is_active', true)
            ->orderBy('school_name')
            ->get();

        return view('admin.students.create', compact('schools'));
    }

    public function edit($id)
    {
        $student = DB::table('student_profiles')
            ->leftJoin('users', 'student_profiles.user_id', '=', 'users.id')
            ->select(
                'student_profiles.*',
                'users.email'
            )
            ->where('student_profiles.id', $id)
            ->first();

        if (!$student) {
            abort(404);
        }

        $schools = DB::table('schools')
            ->where('is_active', true)
            ->orderBy('school_name')
            ->get();

        return view('admin.students.edit', compact('student', 'schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:student_profiles,nisn',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'gender' => 'required|in:male,female',
            'class_name' => 'required',
            'major' => 'required',
            'school_id' => 'required|exists:schools,id',
            'school_year' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->full_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('student_profiles')->insert([
                'user_id' => $userId,
                'full_name' => $request->full_name,
                'nisn' => $request->nisn,
                'gender' => $request->gender,
                'class_name' => $request->class_name,
                'major' => $request->major,
                'school_id' => $request->school_id,
                'school_year' => $request->school_year,
                'birth_place' => $request->birth_place,
                'birth_date' => $request->birth_date,
                'phone' => $request->phone,
                'address' => $request->address,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ActivityLogger::log(
                'student_created',
                'Menambahkan data siswa: ' . $request->full_name,
                'StudentProfile',
                DB::table('student_profiles')
                    ->where('nisn', $request->nisn)
                    ->value('id')
            );
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $student = DB::table('student_profiles')
            ->where('id', $id)
            ->first();

        if (!$student) {
            abort(404);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:student_profiles,nisn,' . $id,
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'gender' => 'required|in:male,female',
            'class_name' => 'required',
            'major' => 'required',
            'school_id' => 'required|exists:schools,id',
            'school_year' => 'required',
        ]);

        DB::transaction(function () use ($request, $student) {
            DB::table('users')
                ->where('id', $student->user_id)
                ->update([
                    'name' => $request->full_name,
                    'email' => $request->email,
                    'updated_at' => now(),
                ]);

            DB::table('student_profiles')
                ->where('id', $student->id)
                ->update([
                    'full_name' => $request->full_name,
                    'nisn' => $request->nisn,
                    'gender' => $request->gender,
                    'class_name' => $request->class_name,
                    'major' => $request->major,
                    'school_id' => $request->school_id,
                    'school_year' => $request->school_year,
                    'birth_place' => $request->birth_place,
                    'birth_date' => $request->birth_date,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'updated_at' => now(),
                ]);


                ActivityLogger::log(
                    'student_updated',
                    'Memperbarui data siswa: ' . $request->full_name,
                    'StudentProfile',
                    $student->id
                );
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = DB::table('student_profiles')
            ->where('id', $id)
            ->first();

        if (!$student) {
            abort(404);
        }

        DB::table('users')
            ->where('id', $student->user_id)
            ->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);

        ActivityLogger::log(
            'student_deactivated',
            'Menonaktifkan akun siswa: ' . $student->full_name,
            'StudentProfile',
            $student->id
        );

        return redirect()->route('admin.students.index')
            ->with('success', 'Akun siswa berhasil dinonaktifkan.');
    }

    public function restore($id)
    {
        $student = DB::table('student_profiles')
            ->where('id', $id)
            ->first();

        if (!$student) {
            abort(404);
        }

        DB::table('users')
            ->where('id', $student->user_id)
            ->where('role', 'student')
            ->update([
                'is_active' => true,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.students.archive')
            ->with('success', 'Akun siswa berhasil diaktifkan kembali.');
    }
}
