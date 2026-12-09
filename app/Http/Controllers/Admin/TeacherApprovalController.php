<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TeacherApprovalController extends Controller
{
    public function index()
    {
        $teachers = DB::table('users')
            ->leftJoin('teacher_profiles', 'users.id', '=', 'teacher_profiles.user_id')
            ->leftJoin('schools', 'teacher_profiles.school_id', '=', 'schools.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.created_at',
                'teacher_profiles.nip',
                'teacher_profiles.full_name',
                'teacher_profiles.phone',
                'teacher_profiles.position',
                'teacher_profiles.department',
                'schools.school_name'
            )
            ->where('users.role', 'teacher')
            ->where('users.is_active', false)
            ->orderBy('users.created_at', 'desc')
            ->paginate(10);

        return view('admin.teachers.pending', compact('teachers'));
    }

    public function activate($id)
    {
        $teacher = DB::table('users')
            ->where('id', $id)
            ->where('role', 'teacher')
            ->where('is_active', false)
            ->first();

        if (!$teacher) {
            return redirect()->route('admin.teachers.pending')
                ->with('error', 'Akun guru tidak ditemukan atau sudah aktif.');
        }

        DB::table('users')
            ->where('id', $id)
            ->where('role', 'teacher')
            ->update([
                'is_active' => true,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.teachers.pending')
            ->with('success', 'Akun guru berhasil diaktifkan.');
    }
}
