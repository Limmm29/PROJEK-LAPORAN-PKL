<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Template;
use App\Models\TemplateVersion;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\ReportAiService;
use App\Models\ReportVersion;
use App\Models\ReportSubmission;
use App\Models\ReportStatusHistory;
use App\Models\TeacherAssignment;
use App\Models\ReviewComment;

class ReportController extends Controller
{
    public function index()
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $reports = Report::where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.reports.index', compact('reports'));
    }

    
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
                    ->latest();
            }])
            ->get();

        return view('student.reports.create', compact('templates'));
    }


    public function store(Request $request)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $validated = $request->validate([
            'template_version_id' => ['required', 'exists:template_versions,id'],
            'report_title' => ['required', 'string', 'max:200'],
            'method' => ['required', 'in:ai,manual'],
            'company_name' => ['required', 'string', 'max:200'],
            'company_address' => ['nullable', 'string'],
            'school_year' => ['nullable', 'string', 'max:20'],
            'ai_job_field' => ['nullable', 'string', 'max:1000'],
            'ai_activities' => ['nullable', 'string', 'max:10000'],
            'ai_tools' => ['nullable', 'string', 'max:5000'],
            'ai_results' => ['nullable', 'string', 'max:10000'],
            'ai_additional_info' => ['nullable', 'string', 'max:5000'],
            'field_values' => ['nullable', 'array'],
            'field_values.*' => ['nullable', 'string', 'max:10000'],
            'section_contents' => ['nullable', 'array'],
            'section_contents.*' => ['nullable', 'string', 'max:50000'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:10240'
            ],
            'attachment_descriptions' => ['nullable', 'array'],
            'attachment_descriptions.*' => ['nullable', 'string', 'max:255'],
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

        $allowedFieldIds = $version->sections()
            ->where('is_editable', true)
            ->with('fields')
            ->get()
            ->flatMap(fn ($section) => $section->fields
                ->where('is_active', true)
                ->pluck('id'))
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values()
            ->all();

        $fieldValues = collect($validated['field_values'] ?? [])
            ->filter(fn ($value, $id) => in_array(
                (string) $id,
                $allowedFieldIds,
                true
            ));

        $allowedSectionIds = $version->sections()
            ->where('is_editable', true)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $sectionContents = collect($validated['section_contents'] ?? [])
            ->filter(fn ($value, $id) => in_array(
                (string) $id,
                $allowedSectionIds,
                true
            ));

        $aiInformation = null;

        if ($validated['method'] === 'ai') {
            $aiInformation = [
                'job_field' => $validated['ai_job_field'] ?? null,
                'activities' => $validated['ai_activities'] ?? null,
                'tools' => $validated['ai_tools'] ?? null,
                'results' => $validated['ai_results'] ?? null,
                'additional_info' => $validated['ai_additional_info'] ?? null,
                'company_name' => $validated['company_name'],
                'company_address' => $validated['company_address'] ?? null,
                'school_year' => $validated['school_year'] ?? null,
            ];
        }

        $aiGeneratedContent = null;

        if ($validated['method'] === 'ai') {
            if (
                !filled($aiInformation['job_field']) ||
                !filled($aiInformation['activities']) ||
                !filled($aiInformation['results'])
            ) {
                return back()
                    ->withErrors([
                        'ai_generation' => 'Bidang pekerjaan, kegiatan, dan hasil pekerjaan wajib diisi untuk membuat laporan AI.'
                    ])
                    ->withInput();
            }

            try {
                $aiTemplateSections = $version->sections()
                    ->whereNull('parent_id')
                    ->with('fields')
                    ->orderBy('sequence_number')
                    ->get();

                $aiTemplateStructure = $this->buildAiTemplateStructure(
                    $aiTemplateSections
                );

                $aiGeneratedContent = app(ReportAiService::class)
                    ->generateReport(
                        $aiInformation,
                        $aiTemplateStructure
                    );
            } catch (\Throwable $e) {
                return back()
                    ->withErrors([
                        'ai_generation' => 'Gagal membuat laporan AI: ' . $e->getMessage()
                    ])
                    ->withInput();
            }
        }

        if ($aiGeneratedContent) {
            foreach ($aiGeneratedContent['fields'] ?? [] as $item) {
                $fieldId = (string) $item['id'];

                if (!in_array($fieldId, $allowedFieldIds, true)) {
                    continue;
                }

                if (!filled($fieldValues->get($fieldId))) {
                    $fieldValues->put($fieldId, $item['value'] ?? '');
                }
            }
        }

        $report = DB::transaction(function () use (
            $student,
            $school,
            $version,
            $validated,
            $fieldValues,
            $sectionContents,
            $aiInformation,
            $aiGeneratedContent,
            $request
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
                'ai_information' => $aiInformation,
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
                ->with(['children.children', 'fields'])
                ->whereNull('parent_id')
                ->orderBy('sequence_number')
                ->get();

            $this->copySections($report, $sections);

            foreach ($fieldValues as $fieldId => $value) {
                $report->fieldValues()->create([
                    'template_field_id' => $fieldId,
                    'field_value' => $value,
                ]);
            }

            foreach ($sections as $section) {
                $this->syncChapterFieldContents(
                    $report,
                    $section,
                    $fieldValues
                );
            }

            foreach ($sectionContents as $sectionId => $content) {
                $reportSection = $report->sections()
                    ->where('template_section_id', $sectionId)
                    ->first();

                if ($reportSection) {
                    $reportSection->update([
                        'content' => $content,
                        'is_completed' => filled($content),
                        'last_saved_at' => now(),
                    ]);
                }
            }

            if ($aiGeneratedContent) {
                foreach ($aiGeneratedContent['sections'] as $item) {
                    $reportSection = $report->sections()
                        ->where('template_section_id', $item['id'])
                        ->where('is_editable', true)
                        ->first();

                    if (!$reportSection || !filled($item['content'])) {
                        continue;
                    }

                    $reportSection->loadMissing('templateSection.fields');

                    if ($reportSection->templateSection?->fields
                        ->where('is_active', true)
                        ->isNotEmpty()) {
                        continue;
                    }

                    $reportSection->update([
                        'content' => nl2br(e($item['content'])),
                        'is_completed' => true,
                        'last_saved_at' => now(),
                    ]);
                }
            }

            $this->saveAttachments($request, $report);

            return $report;
        });

        return redirect()
            ->route('student.reports.editor', $report->id)
            ->with('success', 'Laporan berhasil dibuat. Silakan mulai menyusun laporan.');
    }

    private function buildAiTemplateStructure($sections): array
    {
        $result = [];

        foreach ($sections as $section) {
            $fields = $section->fields
                ->where('is_active', true)
                ->map(function ($field) {
                    return [
                        'id' => (string) $field->id,
                        'field_key' => $field->field_key,
                        'label' => $field->field_label,
                        'type' => $field->field_type,
                        'description' => $field->help_text,
                        'placeholder' => $field->placeholder,
                        'options' => $field->options ?? [],
                        'is_required' => $field->is_required,
                        'is_active' => $field->is_active,
                    ];
                })
                ->values()
                ->all();

            $children = $section->children()
                ->with('fields')
                ->orderBy('sequence_number')
                ->get();

            $result[] = [
                'id' => (string) $section->id,
                'code' => $section->section_code,
                'title' => $section->section_title,
                'type' => $section->section_type,
                'description' => $section->description,
                'is_required' => $section->is_required,
                'is_editable' => $section->is_editable,
                'fields' => $fields,
                'children' => $this->buildAiTemplateStructure($children),
            ];
        }

        return $result;
    }

    private function syncChapterFieldContents($report, $templateSection, $fieldValues)
    {
        $contentParts = [];

        foreach ($templateSection->fields as $field) {
            $value = $fieldValues->get($field->id);

            if (!filled($value)) {
                continue;
            }

            $contentParts[] = '<p><strong>'
                . e($field->field_label)
                . '</strong></p><p>'
                . nl2br(e($value))
                . '</p>';
        }

        $reportSection = $report->sections()
            ->where('template_section_id', $templateSection->id)
            ->first();

        if ($reportSection && !empty($contentParts)) {
            $reportSection->update([
                'content' => implode("\n", $contentParts),
                'is_completed' => true,
                'last_saved_at' => now(),
            ]);
        }

        foreach ($templateSection->children as $child) {
            $this->syncChapterFieldContents(
                $report,
                $child,
                $fieldValues
            );
        }
    }

    
    private function copySections($report, $sections, $parentId = null)
    {
        foreach ($sections as $section) {
            $reportSection = $report->sections()->create([
                'template_section_id' => $section->id,
                'parent_id' => $parentId,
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

            $this->copySections(
                $report,
                $section->children,
                $reportSection->id
            );
        }
    }


    public function editor($id)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->with(['sections.children.children'])
            ->findOrFail($id);

        $sections = $report->sections()
            ->whereNull('parent_id')
            ->orderBy('sequence_number')
            ->get();

        return view('student.reports.editor', compact(
            'report',
            'sections'
        ));
    }

    public function show($id)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->with([
                'sections.templateSection.fields',
                'sections.children',
                'fieldValues',
                'attachments',
                'templateVersion',
            ])
            ->findOrFail($id);

        $latestSubmission = $report->submissions()
            ->with([
                'reportVersion',
                'reviews.reviewer',
                'reviews.comments.commenter',
                'reviews.comments.reportSection',
                'reviews.comments.replies.commenter',
            ])
            ->latest('submission_number')
            ->first();

        return view('student.reports.show', compact(
            'report',
            'latestSubmission'
        ));
    }

    public function replyComment(Request $request, $id, $commentId)
    {
        $validated = $request->validate([
            'comment_content' => ['required', 'string', 'max:10000'],
        ]);

        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->findOrFail($id);

        $latestSubmission = $report->submissions()
            ->latest('submission_number')
            ->firstOrFail();

        $comment = ReviewComment::whereNull('parent_comment_id')
            ->whereHas('review', function ($query) use ($latestSubmission) {
                $query->where('submission_id', $latestSubmission->id);
            })
            ->whereHas('commenter', function ($query) {
                $query->where('role', 'teacher');
            })
            ->findOrFail($commentId);

        abort_unless(
            in_array($comment->resolution_status, ['open', 'reopened']),
            422,
            'Komentar ini tidak dapat dibalas lagi.'
        );

        $reply = ReviewComment::create([
            'review_id' => $comment->review_id,
            'report_section_id' => $comment->report_section_id,
            'parent_comment_id' => $comment->id,
            'commented_by' => auth()->id(),
            'comment_type' => 'reply',
            'comment_content' => $validated['comment_content'],
            'resolution_status' => 'open',
        ]);

        $assignment = TeacherAssignment::with('teacher')
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        $teacherUserId = $assignment?->teacher?->user_id;

        if ($teacherUserId) {
            Notification::create([
                'user_id' => $teacherUserId,
                'sender_id' => auth()->id(),
                'notification_type' => 'student_comment_reply',
                'title' => 'Balasan Komentar Baru',
                'message' => $student->full_name .
                    ' membalas komentar pada laporan "' .
                    $report->report_title . '".',
                'related_type' => 'review_comment',
                'related_id' => $reply->id,
                'data' => [
                    'report_id' => $report->id,
                    'comment_id' => $comment->id,
                    'reply_id' => $reply->id,
                ],
            ]);
        }

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function markCommentFixed($id, $commentId)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->findOrFail($id);

        $latestSubmission = $report->submissions()
            ->latest('submission_number')
            ->firstOrFail();

        $comment = ReviewComment::whereNull('parent_comment_id')
            ->whereHas('review', function ($query) use ($latestSubmission) {
                $query->where('submission_id', $latestSubmission->id);
            })
            ->whereHas('commenter', function ($query) {
                $query->where('role', 'teacher');
            })
            ->findOrFail($commentId);

        abort_unless(
            in_array($comment->resolution_status, ['open', 'reopened']),
            422,
            'Status komentar tidak dapat diubah.'
        );

        $comment->update([
            'resolution_status' => 'student_fixed',
        ]);

        return back()->with(
            'success',
            'Komentar berhasil ditandai sudah diperbaiki.'
        );
    }

    public function submit($id)
    {
        $student = auth()->user()->studentProfile;

        abort_unless($student, 403, 'Profil siswa belum tersedia.');

        $report = Report::where('student_id', $student->id)
            ->whereIn('status', ['draft', 'revision'])
            ->findOrFail($id);

        $assignment = TeacherAssignment::where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        abort_unless(
            $assignment,
            422,
            'Kamu belum memiliki guru pembimbing aktif.'
        );

        DB::transaction(function () use ($report, $assignment, $student) {
            $report = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($report->status, ['draft', 'revision']),
                422,
                'Laporan ini tidak dapat diajukan.'
            );

            $oldStatus = $report->status;

            $latestVersion = ReportVersion::where('report_id', $report->id)
                ->lockForUpdate()
                ->max('version_number') ?? 0;

            $version = ReportVersion::create([
                'report_id' => $report->id,
                'version_number' => $latestVersion + 1,
                'version_name' => 'Pengajuan ke-' .
                    (ReportSubmission::where('report_id', $report->id)->count() + 1),
                'version_type' => 'submission',
                'snapshot_data' => [
                    'report_title' => $report->report_title,
                    'report_code' => $report->report_code,
                    'company_name' => $report->company_name,
                    'company_address' => $report->company_address,
                    'school_year' => $report->school_year,
                    'school_snapshot' => $report->school_snapshot,
                    'sections' => $report->sections()
                        ->orderBy('sequence_number')
                        ->get()
                        ->toArray(),
                    'field_values' => $report->fieldValues()->get()->toArray(),
                    'attachments' => $report->attachments()
                        ->where('is_active', true)
                        ->get()
                        ->toArray(),
                ],
                'change_notes' => 'Snapshot otomatis saat siswa mengajukan laporan.',
                'created_by' => auth()->id(),
            ]);

            $submissionNumber = (ReportSubmission::where('report_id', $report->id)
                ->max('submission_number') ?? 0) + 1;

            $submission = ReportSubmission::create([
                'report_id' => $report->id,
                'report_version_id' => $version->id,
                'submitted_by' => auth()->id(),
                'teacher_id' => $assignment->teacher_id,
                'submission_number' => $submissionNumber,
                'submission_note' => null,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            $report->update([
                'status' => 'submitted',
            ]);

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'submission_id' => $submission->id,
                'old_status' => $oldStatus,
                'new_status' => 'submitted',
                'changed_by' => auth()->id(),
                'change_reason' => 'Siswa mengajukan laporan untuk diperiksa guru pembimbing.',
                'changed_at' => now(),
            ]);
        });

        return redirect()
            ->route('student.reports.index')
            ->with('success', 'Laporan berhasil diajukan kepada guru pembimbing.');
    }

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

    private function saveAttachments(Request $request, Report $report): void
    {
        if (!$request->hasFile('attachments')) {
            return;
        }

        $appendixSection = $report->sections()
            ->where('section_code', 'APPENDIX')
            ->first();

        foreach ($request->file('attachments') as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $path = $file->store(
                'reports/' . $report->id . '/attachments',
                'public'
            );

            $report->attachments()->create([
                'report_section_id' => $appendixSection?->id,
                'uploaded_by' => auth()->id(),
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'description' => $request->input(
                    'attachment_descriptions.' . $index,
                    'Lampiran PKL'
                ),
                'is_included_in_pdf' => false,
                'is_active' => true,
            ]);
        }
    }
}
