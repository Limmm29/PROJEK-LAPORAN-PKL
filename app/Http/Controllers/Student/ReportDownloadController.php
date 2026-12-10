<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportVersion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReportDownloadController extends Controller
{
    private function getStudentReport($id)
    {
        $student = auth()->user()?->studentProfile;

        abort_unless($student, 403, 'Akun siswa tidak ditemukan.');

        return Report::with([
            'student.user',
            'school',
            'templateVersion.template',
            'sections.children.children',
            'attachments',
        ])
        ->where('student_id', $student->id)
        ->findOrFail($id);
    }

    
    public function download($id)
    {
        $report = $this->getStudentReport($id);

        // Tentukan nomor versi berikutnya.
        $latestVersion = $report->versions()
            ->max('version_number') ?? 0;

        $versionNumber = $latestVersion + 1;

        // Buat snapshot terbaru setiap kali ekspor.
        $reportVersion = ReportVersion::create([
            'report_id' => $report->id,
            'version_number' => $versionNumber,
            'version_name' => 'Ekspor ke-' . $versionNumber,
            'version_type' => 'export',
            'snapshot_data' => [
                'report_title' => $report->report_title,
                'report_code' => $report->report_code,
                'status' => $report->status,
                'school_snapshot' => $report->school_snapshot,
                'sections' => $report->sections->toArray(),
            ],
            'change_notes' => 'Snapshot otomatis saat ekspor PDF.',
            'created_by' => auth()->id(),
        ]);

        $fileName = 'Laporan-PKL-' . $report->report_code . '.pdf';

        $pdf = Pdf::loadView(
            'student.reports.pdf',
            compact('report')
        )->setPaper('a4', 'portrait');

        $pdfContent = $pdf->output();

        // Simpan PDF dengan nama internal unik.
        $filePath = 'report-exports/' . $report->id . '/'
            . Str::uuid() . '.pdf';

        Storage::disk('local')->put($filePath, $pdfContent);

        // Simpan riwayat ekspor.
        $report->exports()->create([
            'report_version_id' => $reportVersion->id,
            'exported_by' => auth()->id(),
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => strlen($pdfContent),
            'paper_size' => 'A4',
            'export_status' => 'completed',
        ]);

        return Storage::disk('local')->download(
            $filePath,
            $fileName
        );
    }


    public function history($id)
    {
        $report = $this->getStudentReport($id);

        $exports = $report->exports()
            ->with('exporter')
            ->latest()
            ->get();

        return view('student.reports.exports', compact(
            'report',
            'exports'
        ));
    }

    public function downloadExport($id, $exportId)
    {
        $report = $this->getStudentReport($id);

        $export = $report->exports()
            ->whereKey($exportId)
            ->where('export_status', 'completed')
            ->firstOrFail();

        if (Storage::disk('local')->exists($export->file_path)) {
            return Storage::disk('local')->download(
                $export->file_path,
                $export->file_name
            );
        }

        // Mendukung file ekspor lama yang tersimpan di public.
        abort_unless(
            Storage::disk('public')->exists($export->file_path),
            404,
            'File PDF tidak ditemukan.'
        );

        return Storage::disk('public')->download(
            $export->file_path,
            $export->file_name
        );
    }
}
