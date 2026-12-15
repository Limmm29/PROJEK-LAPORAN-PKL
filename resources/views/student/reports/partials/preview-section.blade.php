
@php
    $content = $section->content ?? '';

    $isCover = $section->section_code === 'COVER';

    $sectionTitle = mb_strtoupper(
        trim($section->section_title),
        'UTF-8'
    );

    $plainContent = html_entity_decode(
        strip_tags($content),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $plainContent = preg_replace(
        '/\s+/u',
        ' ',
        trim($plainContent)
    );

    $hasTitle = mb_stripos(
        $plainContent,
        $sectionTitle,
        0,
        'UTF-8'
    ) !== false;
@endphp

<section class="report-section">

    @if(!$isCover && !$hasTitle)
        <h2 class="section-title">
            {{ $sectionTitle }}
        </h2>
    @endif

    @if($content)
        <div class="chapter-content">
            {!! $content !!}
        </div>
    @endif

    @foreach($section->children->sortBy('sequence_number') as $child)
        <div class="subsection">
            @include('student.reports.partials.preview-section', [
                'section' => $child
            ])
        </div>
    @endforeach

</section>
