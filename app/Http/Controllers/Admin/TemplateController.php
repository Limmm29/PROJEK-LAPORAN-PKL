<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Models\TemplateVersion;
use App\Models\TemplateSection;
use App\Models\TemplateField;
use App\Support\ActivityLogger;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = Template::with('creator')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('template_name', 'like', "%$search%")
                        ->orWhere('template_code', 'like', "%$search%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_code' => 'required|string|max:50|unique:templates,template_code',
            'template_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
        ]);

        $school = \App\Models\School::firstOrFail();

        $template = Template::create([
            'template_code' => $validated['template_code'],
            'template_name' => $validated['template_name'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'school_id' => $school->id,
            'is_public' => false,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        ActivityLogger::log(
            'template_created',
            'Membuat template laporan: ' . $template->template_name,
            'Template',
            $template->id
        );

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil ditambahkan.');
    }

    public function show($id)
    {
        $template = Template::with([
            'creator',
            'updater',
            'versions.creator',
            'versions.publisher',
        ])->findOrFail($id);

        return view('admin.templates.show', compact('template'));
    }

    public function edit($id)
    {
        $template = Template::findOrFail($id);

        return view('admin.templates.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $validated = $request->validate([
            'template_code' => 'required|string|max:50|unique:templates,template_code,' . $id,
            'template_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
        ]);

        $template->update([
            ...$validated,
            'updated_by' => auth()->id(),
        ]);

        ActivityLogger::log(
            'template_updated',
            'Memperbarui template laporan: ' . $template->template_name,
            'Template',
            $template->id
        );

        return redirect()->route('admin.templates.show', $id)
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function createVersion($id)
    {
        $template = Template::findOrFail($id);

        return view('admin.templates.versions.create', compact('template'));
    }

    public function storeVersion(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $validated = $request->validate([
            'version_number' => [
                'required',
                'string',
                'max:20',
                \Illuminate\Validation\Rule::unique('template_versions')
                    ->where('template_id', $template->id),
            ],
            'version_name' => 'nullable|string|max:100',
            'change_notes' => 'nullable|string',
        ]);

        $version = TemplateVersion::create([
            'template_id' => $template->id,
            'version_number' => $validated['version_number'],
            'version_name' => $validated['version_name'] ?? null,
            'change_notes' => $validated['change_notes'] ?? null,
            'settings' => [],
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        ActivityLogger::log(
            'template_version_created',
            'Membuat versi ' . $version->version_number .
            ' untuk template: ' . $template->template_name,
            'Template',
            $template->id
        );

        return redirect()->route('admin.templates.show', $template->id)
            ->with('success', 'Versi template berhasil ditambahkan.');
    }

    public function publishVersion($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        if ($version->status === 'published') {
            return back()->with('error', 'Versi template sudah dipublikasikan.');
        }

        if (!$version->sections()->exists()) {
            return back()->with('error', 'Tambahkan bagian laporan sebelum publikasi.');
        }

        if (!$version->fields()->exists()) {
            return back()->with('error', 'Tambahkan field laporan sebelum publikasi.');
        }

        $version->update([
            'status' => 'published',
            'published_by' => auth()->id(),
            'published_at' => now(),
        ]);

        $template->update([
            'status' => 'published',
            'updated_by' => auth()->id(),
        ]);

        ActivityLogger::log(
            'template_published',
            'Mempublikasikan versi ' . $version->version_number .
            ' dari template: ' . $template->template_name,
            'Template',
            $template->id
        );

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Versi template berhasil dipublikasikan.');
    }

    public function sections($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->with('sections')
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $sections = $version->sections;

        return view(
            'admin.templates.versions.sections.index',
            compact('template', 'version', 'sections')
        );
    }

    public function createSection($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        return view(
            'admin.templates.versions.sections.create',
            compact('template', 'version')
        );
    }

    public function storeSection(Request $request, $id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $validated = $request->validate([
            'section_code' => 'required|string|max:50',
            'section_title' => 'required|string|max:255',
            'section_type' => 'required|in:cover,approval,preface,toc,chapter,subchapter,content,bibliography,appendix',
            'sequence_number' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'default_content' => 'nullable|string',
        ]);

        $section = $version->sections()->create([
            'section_code' => $validated['section_code'],
            'section_title' => $validated['section_title'],
            'section_type' => $validated['section_type'],
            'sequence_number' => $validated['sequence_number'],
            'description' => $validated['description'] ?? null,
            'default_content' => $validated['default_content'] ?? null,
            'is_required' => $request->boolean('is_required'),
            'is_editable' => $request->boolean('is_editable'),
            'page_break_before' => $request->boolean('page_break_before'),
            'settings' => [],
        ]);

        ActivityLogger::log(
            'template_section_created',
            'Menambahkan bagian laporan: ' . $section->section_title,
            'TemplateSection',
            $section->id
        );

        return redirect()->route(
            'admin.templates.versions.sections.index',
            [$template->id, $version->id]
        )->with('success', 'Bagian laporan berhasil ditambahkan.');
    }

    public function editSection($id, $versionId, $sectionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $section = TemplateSection::where('template_version_id', $version->id)
            ->findOrFail($sectionId);

        return view(
            'admin.templates.versions.sections.edit',
            compact('template', 'version', 'section')
        );
    }

    public function updateSection(Request $request, $id, $versionId, $sectionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $section = TemplateSection::where('template_version_id', $version->id)
            ->findOrFail($sectionId);

        $validated = $request->validate([
            'section_code' => 'required|string|max:50',
            'section_title' => 'required|string|max:255',
            'section_type' => 'required|in:cover,approval,preface,toc,chapter,subchapter,content,bibliography,appendix',
            'sequence_number' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'default_content' => 'nullable|string',
        ]);

        $section->update([
            'section_code' => $validated['section_code'],
            'section_title' => $validated['section_title'],
            'section_type' => $validated['section_type'],
            'sequence_number' => $validated['sequence_number'],
            'description' => $validated['description'] ?? null,
            'default_content' => $validated['default_content'] ?? null,
            'is_required' => $request->boolean('is_required'),
            'is_editable' => $request->boolean('is_editable'),
            'page_break_before' => $request->boolean('page_break_before'),
        ]);

        ActivityLogger::log(
            'template_section_updated',
            'Memperbarui bagian laporan: ' . $section->section_title,
            'TemplateSection',
            $section->id
        );

        return redirect()->route(
            'admin.templates.versions.sections.index',
            [$template->id, $version->id]
        )->with('success', 'Bagian laporan berhasil diperbarui.');
    }

    public function destroySection($id, $versionId, $sectionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $section = TemplateSection::where('template_version_id', $version->id)
            ->findOrFail($sectionId);

        ActivityLogger::log(
            'template_section_deleted',
            'Menghapus bagian laporan: ' . $section->section_title,
            'TemplateSection',
            $section->id
        );

        $section->delete();

        return redirect()
            ->route('admin.templates.versions.sections.index', [
                $template->id,
                $version->id
            ])
            ->with('success', 'Bagian laporan berhasil dihapus.');
    }

    public function fields($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $fields = $version->fields()
            ->orderBy('sequence_number')
            ->get();

        return view('admin.templates.versions.fields.index', compact(
            'template',
            'version',
            'fields'
        ));
    }

    public function createField($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $sections = $version->sections()
            ->orderBy('sequence_number')
            ->get();

        return view('admin.templates.versions.fields.create', compact(
            'template',
            'version',
            'sections'
        ));
    }

    public function storeField(Request $request, $id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $validated = $request->validate([
            'field_key' => 'required|string|max:100',
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|in:text,textarea,number,date,select,radio,checkbox,file,email',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'default_value' => 'nullable|string',
            'sequence_number' => 'required|integer|min:1',
            'options' => 'nullable|string',
            'sections' => 'nullable|array',
            'sections.*' => 'integer|exists:template_sections,id',
        ]);

        $options = in_array($validated['field_type'], ['select', 'radio', 'checkbox'])
            ? collect(preg_split('/\r\n|\r|\n/', $validated['options'] ?? ''))
                ->map(fn ($option) => trim($option))
                ->filter()
                ->values()
                ->all()
            : null;

        $field = $version->fields()->create([
            'field_key' => $validated['field_key'],
            'field_label' => $validated['field_label'],
            'field_type' => $validated['field_type'],
            'placeholder' => $validated['placeholder'] ?? null,
            'help_text' => $validated['help_text'] ?? null,
            'default_value' => $validated['default_value'] ?? null,
            'sequence_number' => $validated['sequence_number'],
            'options' => $options ?: null,
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
            'validation_rules' => null,
        ]);

        $field->sections()->sync(
            collect($validated['sections'] ?? [])
                ->values()
                ->mapWithKeys(fn ($sectionId, $index) => [
                    $sectionId => ['sequence_number' => $index + 1]
                ])
                ->all()
        );

        ActivityLogger::log(
            'template_field_created',
            'Menambahkan field template: ' . $field->field_label,
            'TemplateField',
            $field->id
        );

        return redirect()
            ->route('admin.templates.versions.fields.index', [
                $template->id,
                $version->id
            ])
            ->with('success', 'Field template berhasil ditambahkan.');
    }

    public function editField($id, $versionId, $fieldId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $field = TemplateField::where('template_version_id', $version->id)
            ->findOrFail($fieldId);

        $sections = $version->sections()
            ->orderBy('sequence_number')
            ->get();

        $selectedSections = $field->sections()
            ->pluck('template_sections.id')
            ->toArray();

        return view('admin.templates.versions.fields.edit', compact(
            'template',
            'version',
            'field',
            'sections',
            'selectedSections'
        ));
    }

    public function updateField(Request $request, $id, $versionId, $fieldId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $field = TemplateField::where('template_version_id', $version->id)
            ->findOrFail($fieldId);

        $validated = $request->validate([
            'field_key' => 'required|string|max:100',
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|in:text,textarea,number,date,select,radio,checkbox,file,email',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'default_value' => 'nullable|string',
            'sequence_number' => 'required|integer|min:1',
            'options' => 'nullable|string',
            'sections' => 'nullable|array',
            'sections.*' => 'integer|exists:template_sections,id',
        ]);

        $options = in_array($validated['field_type'], ['select', 'radio', 'checkbox'])
            ? collect(preg_split('/\r\n|\r|\n/', $validated['options'] ?? ''))
                ->map(fn ($option) => trim($option))
                ->filter()
                ->values()
                ->all()
            : null;

        $field->update([
            'field_key' => $validated['field_key'],
            'field_label' => $validated['field_label'],
            'field_type' => $validated['field_type'],
            'placeholder' => $validated['placeholder'] ?? null,
            'help_text' => $validated['help_text'] ?? null,
            'default_value' => $validated['default_value'] ?? null,
            'sequence_number' => $validated['sequence_number'],
            'options' => $options ?: null,
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $field->sections()->sync(
            collect($validated['sections'] ?? [])
                ->values()
                ->mapWithKeys(fn ($sectionId, $index) => [
                    $sectionId => ['sequence_number' => $index + 1]
                ])
                ->all()
        );


        ActivityLogger::log(
            'template_field_updated',
            'Memperbarui field template: ' . $field->field_label,
            'TemplateField',
            $field->id
        );

        return redirect()
            ->route('admin.templates.versions.fields.index', [
                $template->id,
                $version->id
            ])
            ->with('success', 'Field template berhasil diperbarui.');
    }

    public function destroyField($id, $versionId, $fieldId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->findOrFail($versionId);

        $this->ensureDraft($version);

        $field = TemplateField::where('template_version_id', $version->id)
            ->findOrFail($fieldId);

        ActivityLogger::log(
            'template_field_deleted',
            'Menghapus field template: ' . $field->field_label,
            'TemplateField',
            $field->id
        );

        $field->delete();

        return redirect()
            ->route('admin.templates.versions.fields.index', [
                $template->id,
                $version->id
            ])
            ->with('success', 'Field template berhasil dihapus.');
    }

    private function ensureDraft(TemplateVersion $version)
    {
        abort_unless(
            $version->status === 'draft',
            403,
            'Versi template yang sudah dipublikasikan tidak dapat diubah.'
        );
    }
}
