<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportEditorController extends Controller
{
    /**
     * Memeriksa kepemilikan laporan siswa.
     */
    private function getStudentReport($id)
    {
        $student = auth()->user()?->studentProfile;

        abort_unless($student, 403, 'Akun siswa tidak ditemukan.');

        return Report::where('student_id', $student->id)
            ->findOrFail($id);
    }

    /**
     * Menampilkan editor laporan.
     */
    public function edit($id)
    {
        $report = $this->getStudentReport($id);

        abort_unless(
            in_array($report->status, ['draft', 'revision']),
            403,
            'Laporan ini tidak dapat diedit.'
        );

        $report->load('templateVersion.template');

        $sections = $report->sections()
            ->whereNull('parent_id')
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.editor', compact(
            'report',
            'sections'
        ));
    }

    /**
     * Menyimpan perubahan laporan.
     */
    public function update(Request $request, $id)
    {
        $report = $this->getStudentReport($id);

        abort_unless(
            in_array($report->status, ['draft', 'revision']),
            403,
            'Laporan ini tidak dapat diedit.'
        );

        $validated = $request->validate([
            'report_title' => ['required', 'string', 'max:200'],
            'sections' => ['sometimes', 'array'],
            'sections.*' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($report, $validated) {

            $report->report_title = $validated['report_title'];

            if (isset($validated['sections'])) {
                foreach ($validated['sections'] as $sectionId => $content) {

                    $section = $report->sections()
                        ->whereKey($sectionId)
                        ->where('is_editable', true)
                        ->first();

                    // Abaikan bagian yang bukan milik laporan
                    // atau tidak boleh diedit.
                    if (!$section) {
                        continue;
                    }

                    $section->content = $content;
                    $section->is_completed =
                        trim(strip_tags($content ?? '')) !== '';

                    $section->last_saved_at = now();
                    $section->save();
                }
            }

            $report->last_saved_at = now();
            $report->save();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil disimpan.',
                'saved_at' => now()->toDateTimeString(),
            ]);
        }

        return back()->with(
            'success',
            'Laporan berhasil disimpan.'
        );
    }

    /**
     * Menampilkan preview laporan.
     */
    public function preview($id)
    {
        $report = $this->getStudentReport($id);

        $report->load('templateVersion.template');

        $sections = $report->sections()
            ->whereNull('parent_id')
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.preview', compact(
            'report',
            'sections'
        ));
    }
}

