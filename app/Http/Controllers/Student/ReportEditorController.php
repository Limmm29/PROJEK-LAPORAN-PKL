<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DOMDocument;
use DOMXPath;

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
            ->with(['children' => function ($query) {
                $query->orderBy('sequence_number');
            }])
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.editor', compact(
            'report',
            'sections'
        ));
    }

    /**
     * Mengambil isi HTML di dalam sebuah elemen.
     */
    private function getInnerHtml($element, $sectionTitle)
    {
        $html = '';
        $headingRemoved = false;

        foreach ($element->childNodes as $child) {
            if (
                !$headingRemoved &&
                $child instanceof \DOMElement &&
                in_array(strtolower($child->tagName), ['h1', 'h2', 'h3', 'h4'])
            ) {
                if (trim($child->textContent) === trim($sectionTitle)) {
                    $headingRemoved = true;
                    continue;
                }
            }

            $html .= $element->ownerDocument->saveHTML($child);
        }

        return $html;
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
            'chapters' => ['sometimes', 'array'],
            'chapters.*' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($report, $validated) {

            $report->report_title = $validated['report_title'];

            // Simpan bagian yang memiliki editor sendiri.
            foreach ($validated['sections'] ?? [] as $sectionId => $content) {

                $section = $report->sections()
                    ->whereKey($sectionId)
                    ->where('is_editable', true)
                    ->first();

                if (!$section) {
                    continue;
                }

                $section->content = $content;
                $section->is_completed =
                    trim(strip_tags($content ?? '')) !== '';
                $section->last_saved_at = now();
                $section->save();
            }

            // Pisahkan isi editor BAB kembali ke setiap subbab.
            foreach ($validated['chapters'] ?? [] as $chapterId => $html) {

                $chapter = $report->sections()
                    ->whereKey($chapterId)
                    ->whereNull('parent_id')
                    ->whereIn('section_code', ['BAB_I', 'BAB_II', 'BAB_III'])
                    ->where('is_editable', true)
                    ->first();

                if (!$chapter || !filled($html)) {
                    continue;
                }

                $dom = new DOMDocument('1.0', 'UTF-8');

                $previousSetting = libxml_use_internal_errors(true);

                $dom->loadHTML(
                    '<?xml encoding="UTF-8"><div id="editor-root">' . $html . '</div>',
                    LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
                );

                libxml_clear_errors();
                libxml_use_internal_errors($previousSetting);

                $xpath = new DOMXPath($dom);

                $children = $chapter->children()
                    ->where('is_editable', true)
                    ->orderBy('sequence_number')
                    ->get();

                foreach ($children as $child) {

                    $element = $xpath->query(
                        '//*[@data-report-section-id="' . (int) $child->id . '"]'
                    )->item(0);

                    // Jika penanda subbab tidak ditemukan, jangan kosongkan datanya.
                    if (!$element) {
                        continue;
                    }

                    $content = $this->getInnerHtml(
                        $element,
                        $child->section_title
                    );

                    $child->content = $content;
                    $child->is_completed =
                        trim(strip_tags($content)) !== '';
                    $child->last_saved_at = now();
                    $child->save();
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
            ->with('children')
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.preview', compact(
            'report',
            'sections'
        ));
    }
}
