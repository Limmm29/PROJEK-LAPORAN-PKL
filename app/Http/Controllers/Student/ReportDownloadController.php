<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportVersion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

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

        // Ambil versi laporan terbaru.
        $reportVersion = $report->versions()
            ->latest('version_number')
            ->first();

        // Buat snapshot jika laporan belum memiliki versi.
        if (!$reportVersion) {
            $reportVersion = ReportVersion::create([
                'report_id' => $report->id,
                'version_number' => 1,
                'version_name' => 'Versi pertama',
                'version_type' => 'export',
                'snapshot_data' => [
                    'report_title' => $report->report_title,
                    'report_code' => $report->report_code,
                    'status' => $report->status,
                    'sections' => $report->sections->toArray(),
                ],
                'change_notes' => 'Snapshot otomatis saat ekspor PDF.',
                'created_by' => auth()->id(),
            ]);
        }

        $fileName = 'Laporan-PKL-' . $report->report_code . '.pdf';

        $pdf = Pdf::loadView(
            'student.reports.pdf',
            compact('report')
        )->setPaper('a4', 'portrait');

        $pdfContent = $pdf->output();

        // Simpan PDF ke storage.
        $filePath = 'report-exports/' . $fileName;

        Storage::disk('public')->put($filePath, $pdfContent);

        // Catat riwayat ekspor.
        $report->exports()->create([
            'report_version_id' => $reportVersion->id,
            'exported_by' => auth()->id(),
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => strlen($pdfContent),
            'paper_size' => 'A4',
            'export_status' => 'completed',
        ]);

        return response()->download(
            Storage::disk('public')->path($filePath),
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
}
