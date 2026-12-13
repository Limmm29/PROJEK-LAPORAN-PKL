<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;

class ReportGeneratorController extends Controller
{
    public function show(Request $request, $versionId)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $school = $student->school;

        abort_unless($school, 422, 'Data sekolah siswa belum tersedia.');

        // Ambil metode penyusunan laporan
        $method = $request->query('method', 'manual');

        abort_unless(
            in_array($method, ['ai', 'manual'], true),
            404
        );

        $templateVersion = TemplateVersion::with([
            'template.school',
            'sections.fields',
            'sections.children.fields',
            'sections.children.children.fields',
        ])
        ->where('id', $versionId)
        ->where('status', 'published')
        ->whereHas('template', function ($query) use ($student) {
            $query->where('status', 'published')
                ->where(function ($q) use ($student) {
                    $q->where('is_public', true)
                        ->orWhere('school_id', $student->school_id);
                });
        })
        ->firstOrFail();

        $sections = $templateVersion->sections()
            ->whereNull('parent_id')
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.generator', compact(
            'templateVersion',
            'sections',
            'student',
            'school',
            'method'
        ));
    }
}
