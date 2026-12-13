<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SystemSetting;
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

        $settings = SystemSetting::whereNull('school_id')
            ->pluck('setting_value', 'setting_key');

        $maxSize = (int) ($settings['max_attachment_size'] ?? 10);

        $allowedTypes = $settings['allowed_attachment_types'] ?? 'jpg,jpeg,png,pdf,docx';

        return view('student.reports.attachments', compact(
            'report',
            'attachments',
            'maxSize',
            'allowedTypes'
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

        $settings = SystemSetting::whereNull('school_id')
            ->pluck('setting_value', 'setting_key');

        $maxSize = (int) ($settings['max_attachment_size'] ?? 10);

        $allowedTypes = $settings['allowed_attachment_types'] ?? 'jpg,jpeg,png,pdf,docx';

        $allowedTypes = array_filter(array_map('trim', explode(',', $allowedTypes)));

        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:' . implode(',', $allowedTypes),
                'max:' . ($maxSize * 1024),
            ],
            'description' => 'nullable|string|max:255',
            'report_section_id' => 'nullable|integer',
        ], [
            'file.required' => 'Silakan pilih file yang ingin diunggah.',
            'file.file' => 'File yang diunggah tidak valid.',
            'file.mimes' => 'Format file tidak diizinkan.',
            'file.max' => 'Ukuran file tidak boleh lebih dari ' . $maxSize . ' MB.',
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
