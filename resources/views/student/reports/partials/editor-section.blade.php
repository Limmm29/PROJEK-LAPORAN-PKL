
<div class="mb-4 editor-section">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            {{ $section->section_title }}
        </h5>

        @if(!$section->is_editable)
            <span class="badge bg-secondary">Terkunci</span>
        @endif
    </div>

    @if(in_array($section->section_code, ['BAB_I', 'BAB_II', 'BAB_III']))

        @php
            $combinedContent = '';

            foreach ($section->children->sortBy('sequence_number') as $child) {

                $content = $child->content ?? '';

                // Hilangkan judul tebal pertama yang sama dengan judul subbab.
                $title = preg_quote(trim($child->section_title), '/');

                $content = preg_replace(
                    '/<p[^>]*>\s*<strong[^>]*>\s*' . $title . '\s*<\/strong>\s*<\/p>/iu',
                    '',
                    $content,
                    1
                );

                $combinedContent .=
                    '<div data-report-section-id="' . $child->id . '">' .
                    '<h3>' . e($child->section_title) . '</h3>' .
                    $content .
                    '</div>';
            }
        @endphp


           

        @if($section->is_editable)
            <textarea
                id="editor_chapter_{{ $section->id }}"
                name="chapters[{{ $section->id }}]"
                class="form-control wysiwyg"
            >{{ $combinedContent }}</textarea>
        @else
            <div class="locked-content">
                {!! $combinedContent !!}
            </div>
        @endif

    @elseif($section->is_editable)

        <textarea
            id="editor_section_{{ $section->id }}"
            name="sections[{{ $section->id }}]"
            class="form-control wysiwyg"
        >{{ $section->content }}</textarea>

    @else

        <div class="locked-content">
            {!! $section->content !!}
        </div>

    @endif

</div>
