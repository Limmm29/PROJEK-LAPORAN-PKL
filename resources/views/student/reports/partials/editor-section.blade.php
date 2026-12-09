
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold mb-0">
            {{ $section->section_code }}
            {{ $section->section_title }}
        </h5>

        @if(!$section->is_editable)
            <span class="badge bg-secondary">Terkunci</span>
        @endif
    </div>

    @if($section->is_editable)
        <textarea
            id="editor_section_{{ $section->id }}"
            name="sections[{{ $section->id }}]"
            class="form-control wysiwyg"
        >{{ $section->content }}</textarea>
    @else
        <div class="border rounded p-3 bg-light">
            {!! $section->content !!}
        </div>
    @endif

    @foreach($section->children as $child)
        <div class="ms-3 mt-4">
            @include('student.reports.partials.editor-section', [
                'section' => $child
            ])
        </div>
    @endforeach
</div>
