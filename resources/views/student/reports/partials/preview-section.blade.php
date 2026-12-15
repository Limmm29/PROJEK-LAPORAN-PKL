
@php
    $content = $section->content ?? '';

    $isCover = $section->section_code === 'COVER';

    $hasHeading = preg_match(
        '/<(h1|h2|h3|h4|h5)\b/i',
        $content
    );
@endphp

<section class="report-section">

    @if(!$isCover && !$hasHeading)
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
        <div class="subsection">
            @include('student.reports.partials.preview-section', [
                'section' => $child
            ])
        </div>
    @endforeach

</section>
