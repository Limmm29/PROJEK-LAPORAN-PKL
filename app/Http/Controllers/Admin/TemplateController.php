<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Models\TemplateVersion;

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

        Template::create([
            'template_code' => $validated['template_code'],
            'template_name' => $validated['template_name'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'school_id' => $school->id,
            'is_public' => false,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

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

        TemplateVersion::create([
            'template_id' => $template->id,
            'version_number' => $validated['version_number'],
            'version_name' => $validated['version_name'] ?? null,
            'change_notes' => $validated['change_notes'] ?? null,
            'settings' => [],
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.templates.show', $template->id)
            ->with('success', 'Versi template berhasil ditambahkan.');
    }

    public function sections($id, $versionId)
    {
        $template = Template::findOrFail($id);

        $version = TemplateVersion::where('template_id', $template->id)
            ->with('sections')
            ->findOrFail($versionId);

        $sections = $version->sections;

        return view(
            'admin.templates.versions.sections.index',
            compact('template', 'version', 'sections')
        );
    }
}

