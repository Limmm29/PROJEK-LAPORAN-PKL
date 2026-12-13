
@if($depth === 0)
    <div class="chapter-card mb-4">
        <div class="chapter-heading">
            <h4>{{ $section->section_title }}</h4>
        </div>

        <div class="chapter-content">
            @foreach($section->fields->where('is_active', true) as $field)
                @include('student.reports.partials.field-input', [
                    'field' => $field
                ])
            @endforeach

            @foreach($section->children as $child)
                @include('student.reports.partials.section-fields', [
                    'section' => $child,
                    'depth' => $depth + 1
                ])
            @endforeach
        </div>
    </div>
@else
    <div class="subchapter-block mb-4">
        <h5 class="subchapter-heading">
            {{ $section->section_title }}
        </h5>

        @if($section->description)
            <p class="text-muted small">
                {{ $section->description }}
            </p>
        @endif

        @foreach($section->fields->where('is_active', true) as $field)
            @include('student.reports.partials.field-input', [
                'field' => $field
            ])
        @endforeach

        @foreach($section->children as $child)
            @include('student.reports.partials.section-fields', [
                'section' => $child,
                'depth' => $depth + 1
            ])
        @endforeach
    </div>
@endif
