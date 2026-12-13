<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use App\Support\ActivityLogger;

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
        $school = School::where('is_active', true)->first();

        return view('admin.teachers.create', compact('school'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'full_name' => 'required|string|max:150',
            'nip' => 'nullable|string|max:30',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
        ]);

        $school = School::where('is_active', true)->first();

        if (!$school) {
            return back()->withInput()
                ->withErrors(['school' => 'Data sekolah aktif belum tersedia.']);
        }

        $teacher = DB::transaction(function () use ($validated, $school) {

            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'teacher',
                'is_active' => true,
            ]);

            return TeacherProfile::create([
                'user_id' => $user->id,
                'school_id' => $school->id,
                'nip' => $validated['nip'] ?? null,
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'position' => $validated['position'] ?? null,
                'department' => $validated['department'] ?? null,
            ]);
        });

        ActivityLogger::log(
            'teacher_created',
            'Menambahkan data guru: ' . $teacher->full_name,
            'TeacherProfile',
            $teacher->id
        );

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $teacher = TeacherProfile::with('user')->findOrFail($id);

        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = TeacherProfile::with('user')->findOrFail($id);

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'full_name' => 'required|string|max:150',
            'nip' => 'nullable|string|max:30',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
        ]);

        $teacher->user->update([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
        ]);

        $teacher->update([
            'full_name' => $validated['full_name'],
            'nip' => $validated['nip'] ?? null,
            'gender' => $validated['gender'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'position' => $validated['position'] ?? null,
            'department' => $validated['department'] ?? null,
        ]);

        ActivityLogger::log(
            'teacher_updated',
            'Memperbarui data guru: ' . $teacher->full_name,
            'TeacherProfile',
            $teacher->id
        );

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function show($id)
    {
        $teacher = TeacherProfile::with(['user', 'school'])
            ->findOrFail($id);

        return view('admin.teachers.show', compact('teacher'));
    }

    public function destroy($id)
    {
        $teacher = TeacherProfile::with('user')->findOrFail($id);

        $teacher->user->update([
            'is_active' => false,
        ]);

        ActivityLogger::log(
            'teacher_deactivated',
            'Menonaktifkan akun guru: ' . $teacher->full_name,
            'TeacherProfile',
            $teacher->id
        );

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Akun guru berhasil dinonaktifkan.');
    }

    public function archive(Request $request)
    {
        $teachers = TeacherProfile::with(['user', 'school'])
            ->whereHas('user', function ($query) {
                $query->where('is_active', false)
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

        return view('admin.teachers.archive', compact('teachers'));
    }

    public function restore($id)
    {
        $teacher = TeacherProfile::with('user')->findOrFail($id);

        $teacher->user->update([
            'is_active' => true,
        ]);

        ActivityLogger::log(
            'teacher_restored',
            'Mengaktifkan kembali akun guru: ' . $teacher->full_name,
            'TeacherProfile',
            $teacher->id
        );

        return redirect()->route('admin.teachers.archive')
            ->with('success', 'Akun guru berhasil diaktifkan kembali.');
    }
}
