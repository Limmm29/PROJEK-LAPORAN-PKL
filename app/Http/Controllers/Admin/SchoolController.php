<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    private function school()
    {
        return School::where('is_active', true)->firstOrFail();
    }

    public function index()
    {
        $school = $this->school();

        return view('admin.schools.index', compact('school'));
    }

    public function edit()
    {
        $school = $this->school();

        return view('admin.schools.edit', compact('school'));
    }

    public function update(Request $request)
    {
        $school = $this->school();

        $validated = $request->validate([
            'school_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('schools', 'school_code')->ignore($school->id),
            ],
            'school_name' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'string', 'max:20'],
            'school_level' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }

            $validated['logo'] = $request->file('logo')->store('school-logos', 'public');
        }

        $school->update($validated);

        return redirect()
            ->route('admin.schools.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }
}
