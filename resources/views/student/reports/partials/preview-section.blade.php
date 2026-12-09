
<section class="chapter">

    <h4 class="fw-bold mb-3">
        {{ $section->section_code }}
        {{ $section->section_title }}
    </h4>

    @if($section->content)
        <div class="chapter-content">
            {!! $section->content !!}
        </div>
    @endif

    @foreach($section->children as $child)
        <div class="ms-3 mt-4">
            @include('student.reports.partials.preview-section', [
                'section' => $child
            ])
        </div>
    @endforeach

</section>
