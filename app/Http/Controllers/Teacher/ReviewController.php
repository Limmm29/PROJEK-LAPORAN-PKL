<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReportSubmission;
use App\Models\ReportReview;
use App\Models\ReportStatusHistory;
use App\Models\ReviewComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'decision' => [
                'required',
                'in:revision_requested,approved,rejected',
            ],
            'general_comment' => [
                'nullable',
                'string',
            ],
        ]);

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use (
            $validated,
            $submissionId,
            $teacher
        ) {
            $submission = ReportSubmission::where(
                'teacher_id',
                $teacher->id
            )
                ->lockForUpdate()
                ->findOrFail($submissionId);

            if (in_array($submission->status, ['approved', 'rejected'])) {
                abort(422, 'Pengajuan ini sudah mendapatkan keputusan akhir.');
            }

            $report = $submission->report()
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $report->status;

            $reviewNumber = (ReportReview::where(
                'submission_id',
                $submission->id
            )->max('review_number') ?? 0) + 1;

            $review = ReportReview::create([
                'submission_id' => $submission->id,
                'reviewer_id' => Auth::id(),
                'review_number' => $reviewNumber,
                'decision' => $validated['decision'],
                'general_comment' => $validated['general_comment'] ?? null,
                'reviewed_at' => now(),
            ]);

            $newReportStatus = match ($validated['decision']) {
                'approved' => 'approved',
                'revision_requested', 'rejected' => 'revision',
            };

            $submission->update([
                'status' => $validated['decision'],
            ]);

            $report->update([
                'status' => $newReportStatus,
            ]);

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'submission_id' => $submission->id,
                'review_id' => $review->id,
                'old_status' => $oldStatus,
                'new_status' => $newReportStatus,
                'changed_by' => Auth::id(),
                'change_reason' => $validated['general_comment']
                    ?: 'Guru menyimpan hasil pemeriksaan laporan.',
                'changed_at' => now(),
            ]);
        });

        return redirect()
            ->route('teacher.reports.show', $submissionId)
            ->with('success', 'Hasil pemeriksaan laporan berhasil disimpan.');
    }

    public function comment(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'report_section_id' => [
                'nullable',
                'integer',
            ],
            'comment_type' => [
                'required',
                'in:general,correction,suggestion',
            ],
            'comment_content' => [
                'required',
                'string',
            ],
        ]);

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use (
            $validated,
            $submissionId,
            $teacher
        ) {
            $submission = ReportSubmission::where(
                'teacher_id',
                $teacher->id
            )
                ->lockForUpdate()
                ->findOrFail($submissionId);

            if (in_array($submission->status, ['approved', 'rejected'])) {
                abort(422, 'Pengajuan ini sudah mendapatkan keputusan akhir.');
            }

            $review = ReportReview::where(
                'submission_id',
                $submission->id
            )
                ->latest('review_number')
                ->first();

            if (!$review) {
                abort(
                    422,
                    'Simpan hasil pemeriksaan terlebih dahulu sebelum memberi komentar.'
                );
            }

            $sectionId = $validated['report_section_id'] ?? null;

            if ($sectionId !== null) {
                $snapshot = $submission->reportVersion?->snapshot_data ?? [];

                $sections = collect($snapshot['sections'] ?? []);

                $sectionExists = $sections->contains(
                    fn ($section) =>
                        (int) ($section['id'] ?? 0) === (int) $sectionId
                );

                if (!$sectionExists) {
                    abort(
                        422,
                        'Bagian laporan tidak valid atau tidak termasuk dalam versi pengajuan.'
                    );
                }
            }

            ReviewComment::create([
                'review_id' => $review->id,
                'report_section_id' => $sectionId,
                'parent_comment_id' => null,
                'commented_by' => Auth::id(),
                'comment_type' => $validated['comment_type'],
                'comment_content' => $validated['comment_content'],
                'resolution_status' => 'open',
            ]);
        });

        return redirect()
            ->route('teacher.reports.show', $submissionId)
            ->with('success', 'Komentar berhasil ditambahkan.');
    }
}
