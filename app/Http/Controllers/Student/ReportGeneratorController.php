<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function createManual(Request $request, $versionId)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $school = $student->school;

        abort_unless($school, 422, 'Data sekolah siswa belum tersedia.');

        $validated = $request->validate([
            'report_title' => ['required', 'string', 'max:200'],
            'company_name' => ['required', 'string', 'max:200'],
            'company_address' => ['nullable', 'string'],
            'school_year' => ['nullable', 'string', 'max:20'],
        ]);

        $version = TemplateVersion::with([
            'sections.children.children',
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

        $report = DB::transaction(function () use (
            $student,
            $school,
            $version,
            $validated
        ) {
            $report = Report::create([
                'student_id' => $student->id,
                'school_id' => $student->school_id,
                'template_version_id' => $version->id,
                'report_code' => 'PKL-' . strtoupper(Str::random(12)),
                'report_title' => $validated['report_title'],
                'company_name' => $validated['company_name'],
                'company_address' => $validated['company_address'] ?? null,
                'school_year' => $validated['school_year'] ?? '2027',
                'school_snapshot' => [
                    'school_name' => $school->school_name,
                    'school_code' => $school->school_code,
                    'npsn' => $school->npsn,
                    'address' => $school->address,
                    'phone' => $school->phone,
                    'email' => $school->email,
                    'logo' => $school->logo,
                    'principal_name' => $school->principal_name,
                ],
                'status' => 'draft',
            ]);

            $sections = $version->sections()
                ->with(['children.children'])
                ->whereNull('parent_id')
                ->orderBy('sequence_number')
                ->get();

            $this->copySections($report, $sections);

            return $report;
        });

        return redirect()
            ->route('student.reports.editor', $report->id)
            ->with('success', 'Draft laporan berhasil dibuat. Silakan mulai menyusun laporan.');
    }

    private function copySections($report, $sections, $parentId = null)
    {
        foreach ($sections as $section) {
            $content = in_array($section->section_code, [
                'IDENTITAS_SISWA',
                'BAB_I',
                'BAB_II',
                'BAB_III',
            ]) ? null : $section->content;

            $reportSection = $report->sections()->create([
                'template_section_id' => $section->id,
                'parent_id' => $parentId,
                'section_code' => $section->section_code,
                'section_title' => $section->section_title,
                'section_type' => $section->section_type,
                'content' => $content,
                'sequence_number' => $section->sequence_number,
                'is_required' => $section->is_required,
                'is_editable' => $section->is_editable,
                'is_custom' => false,
                'is_completed' => false,
            ]);

            if ($section->children->isNotEmpty()) {
                $this->copySections(
                    $report,
                    $section->children,
                    $reportSection->id
                );
            }
        }
    }
}
