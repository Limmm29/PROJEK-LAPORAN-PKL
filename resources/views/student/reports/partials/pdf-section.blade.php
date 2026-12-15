
@php
    $content = $section->content ?? '';

    $hasHeading = preg_match(
        '/<(h1|h2|h3|h4|h5)\b/i',
        $content
    );

    $isChapter = in_array($section->section_code, [
        'BAB_I',
        'BAB_II',
        'BAB_III',
    ]);
@endphp

@if(!$hasHeading && $section->section_code !== 'COVER')
    <h2 class="section-title">
        {{ mb_strtoupper($section->section_title, 'UTF-8') }}
    </h2>
@endif

@if($content)
    <div class="chapter-content">
        {!! $content !!}
    </div>
@endif

@foreach($section->children->sortBy('sequence_number') as $child)
    <div class="pdf-subsection">
        @include('student.reports.partials.pdf-section', [
            'section' => $child
        ])
    </div>
@endforeach
