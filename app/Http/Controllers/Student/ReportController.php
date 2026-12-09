<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Template;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    /**
     * Menampilkan seluruh laporan milik siswa yang login.
     */
    public function index()
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $reports = Report::where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.reports.index', compact('reports'));
    }

    /**
     * Menampilkan template yang tersedia untuk siswa.
     */
    public function create()
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $templates = Template::where('status', 'published')
            ->whereHas('versions', function ($query) {
                $query->where('status', 'published');
            })
            ->where(function ($query) use ($student) {
                $query->where('is_public', true)
                    ->orWhere('school_id', $student->school_id);
            })
            ->with(['versions' => function ($query) {
                $query->where('status', 'published')
                    ->latest()
                    ->limit(1);
            }])
            ->get();

        return view('student.reports.create', compact('templates'));
    }

    /**
     * Menyimpan laporan baru berdasarkan template.
     */
    public function store(Request $request)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $validated = $request->validate([
            'template_version_id' => ['required', 'exists:template_versions,id'],
            'report_title' => ['required', 'string', 'max:200'],
        ]);

        $version = TemplateVersion::with('template')
            ->where('id', $validated['template_version_id'])
            ->where('status', 'published')
            ->whereHas('template', function ($query) use ($student) {
                $query->where('status', 'published')
                    ->where(function ($q) use ($student) {
                        $q->where('is_public', true)
                            ->orWhere('school_id', $student->school_id);
                    });
            })
            ->firstOrFail();

        $school = $student->school;

        abort_unless($school, 422, 'Data sekolah siswa belum tersedia.');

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
                ->orderBy('sequence_number')
                ->get();

            foreach ($sections as $section) {
                $report->sections()->create([
                    'template_section_id' => $section->id,
                    'parent_id' => null,
                    'section_code' => $section->section_code,
                    'section_title' => $section->section_title,
                    'section_type' => $section->section_type,
                    'content' => $section->default_content,
                    'sequence_number' => $section->sequence_number,
                    'is_required' => $section->is_required,
                    'is_editable' => $section->is_editable,
                    'is_custom' => false,
                    'is_completed' => false,
                ]);
            }

            return $report;
        });

        return redirect()
            ->route('student.reports.index')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Menampilkan detail laporan milik siswa.
     */
    public function show($id)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->with(['sections', 'templateVersion.template'])
            ->findOrFail($id);

        return view('student.reports.show', compact('report'));
    }

    /**
     * Menghapus laporan yang masih berstatus draft.
     */
    public function destroy($id)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->where('status', 'draft')
            ->findOrFail($id);

        $report->delete();

        return redirect()
            ->route('student.reports.index')
            ->with('success', 'Laporan draft berhasil dihapus.');
    }
}

