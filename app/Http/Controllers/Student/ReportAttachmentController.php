<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportAttachmentController extends Controller
{
    private function getStudentReport($id)
    {
        $student = auth()->user()?->studentProfile;

        abort_unless($student, 403, 'Akun siswa tidak ditemukan.');

        return Report::where('student_id', $student->id)
            ->findOrFail($id);
    }

    public function index($reportId)
    {
        $report = $this->getStudentReport($reportId);

        $attachments = $report->attachments()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('student.reports.attachments', compact(
            'report',
            'attachments'
        ));
    }

    public function store(Request $request, $reportId)
    {
        $report = $this->getStudentReport($reportId);

        abort_unless(
            in_array($report->status, ['draft', 'revision']),
            403,
            'Laporan tidak dapat diubah.'
        );

        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'description' => 'nullable|string|max:255',
            'report_section_id' => 'nullable|integer',
        ]);

        if (!empty($validated['report_section_id'])) {
            $sectionExists = $report->sections()
                ->whereKey($validated['report_section_id'])
                ->exists();

            abort_unless($sectionExists, 422, 'Bagian laporan tidak valid.');
        }

        $file = $request->file('file');

        $path = $file->store('report-attachments', 'public');

        $report->attachments()->create([
            'report_section_id' => $validated['report_section_id'] ?? null,
            'uploaded_by' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => strtolower($file->getClientOriginalExtension()),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
            'is_included_in_pdf' => false,
            'is_active' => true,
        ]);

        return back()->with('success', 'Lampiran berhasil diunggah.');
    }

    public function destroy($reportId, $attachmentId)
    {
        $report = $this->getStudentReport($reportId);

        abort_unless(
            in_array($report->status, ['draft', 'revision']),
            403,
            'Laporan tidak dapat diubah.'
        );

        $attachment = $report->attachments()
            ->whereKey($attachmentId)
            ->firstOrFail();

        Storage::disk('public')->delete($attachment->file_path);

        $attachment->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }
}
