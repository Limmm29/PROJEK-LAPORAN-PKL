<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    private function activeSchool()
    {
        return School::where('is_active', true)->firstOrFail();
    }

    public function index(Request $request)
    {
        $school = $this->activeSchool();

        $departments = Department::where('school_id', $school->id)
            ->withCount(['studentProfiles', 'teacherProfiles'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('department_name', 'like', "%{$search}%")
                      ->orWhere('department_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('department_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $school = $this->activeSchool();

        $validated = $request->validate([
            'department_name' => ['required', 'string', 'max:100'],
            'department_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('departments', 'department_code')
                    ->where('school_id', $school->id),
            ],
        ]);

        $validated['school_id'] = $school->id;

        Department::create($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $school = $this->activeSchool();

        $department = Department::where('school_id', $school->id)
            ->findOrFail($id);

        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $school = $this->activeSchool();

        $department = Department::where('school_id', $school->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'department_name' => ['required', 'string', 'max:100'],
            'department_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('departments', 'department_code')
                    ->where('school_id', $school->id)
                    ->ignore($department->id),
            ],
        ]);

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $school = $this->activeSchool();

        $department = Department::where('school_id', $school->id)
            ->findOrFail($id);

        if (
            $department->studentProfiles()->exists() ||
            $department->teacherProfiles()->exists()
        ) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Jurusan tidak dapat dihapus karena masih digunakan oleh siswa atau guru.');
        }

        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}
