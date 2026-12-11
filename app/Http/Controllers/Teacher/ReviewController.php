<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\ReportSubmission;
use App\Models\ReportReview;
use App\Models\ReviewComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:revision_requested,approved,rejected'],
            'general_comment' => ['nullable', 'string'],
        ]);

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $submission = ReportSubmission::where(
            'recipient_teacher_id',
            $teacher->id
        )->findOrFail($submissionId);

        if (in_array($submission->status, ['approved', 'rejected'])) {
            return back()->with(
                'error',
                'Pengajuan ini sudah mendapatkan keputusan akhir.'
            );
        }

        DB::transaction(function () use (
            $validated,
            $submission,
            $teacher
        ) {
            $reviewNumber = (ReportReview::where(
                'submission_id',
                $submission->id
            )->max('review_number') ?? 0) + 1;

            ReportReview::create([
                'submission_id' => $submission->id,
                'reviewer_id' => Auth::id(),
                'review_number' => $reviewNumber,
                'decision' => $validated['decision'],
                'general_comment' => $validated['general_comment'] ?? null,
                'reviewed_at' => now(),
            ]);

            $submission->update([
                'status' => $validated['decision'],
            ]);

            $submission->report->update([
                'status' => match ($validated['decision']) {
                    'approved' => 'approved',
                    'revision_requested' => 'revision',
                    'rejected' => 'revision',
                },
            ]);
        });

        return redirect()
            ->route('teacher.reports.show', $submission->id)
            ->with('success', 'Hasil pemeriksaan laporan berhasil disimpan.');
    }

    public function comment(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'report_section_id' => ['nullable', 'exists:report_sections,id'],
            'comment_type' => ['required', 'string', 'max:50'],
            'comment_content' => ['required', 'string'],
        ]);

        $teacher = TeacherProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $submission = ReportSubmission::where(
            'recipient_teacher_id',
            $teacher->id
        )->findOrFail($submissionId);

        $review = ReportReview::where('submission_id', $submission->id)
            ->latest('review_number')
            ->first();

        if (!$review) {
            return back()->with(
                'error',
                'Simpan hasil pemeriksaan terlebih dahulu sebelum memberi komentar.'
            );
        }

        ReviewComment::create([
            'review_id' => $review->id,
            'report_section_id' => $validated['report_section_id'] ?? null,
            'parent_comment_id' => null,
            'commented_by' => Auth::id(),
            'comment_type' => $validated['comment_type'],
            'comment_content' => $validated['comment_content'],
            'resolution_status' => 'open',
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}
