
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">

        <h5 class="fw-bold">
            {{ $section->section_code }}
            {{ $section->section_title }}
        </h5>

        @if($section->description)
            <p class="text-muted">{{ $section->description }}</p>
        @endif

        @foreach($section->fields->where('is_active', true) as $field)
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    {{ $field->field_label }}

                    @if($field->is_required)
                        <span class="text-danger">*</span>
                    @endif
                </label>

                @if($field->field_type === 'textarea')
                    <textarea
                        name="field_values[{{ $field->id }}]"
                        class="form-control"
                        rows="4"
                        placeholder="{{ $field->placeholder }}"
                        @if($field->is_required) required @endif>{{ old('field_values.'.$field->id, $field->default_value) }}</textarea>

                @elseif($field->field_type === 'select')
                    <select
                        name="field_values[{{ $field->id }}]"
                        class="form-select"
                        @if($field->is_required) required @endif>

                        <option value="">Pilih {{ $field->field_label }}</option>

                        @foreach(($field->options ?? []) as $key => $option)
                            @php
                                $optionValue = is_array($option)
                                    ? ($option['value'] ?? '')
                                    : (is_string($key) ? $key : $option);

                                $optionLabel = is_array($option)
                                    ? ($option['label'] ?? $optionValue)
                                    : $option;
                            @endphp

                            <option value="{{ $optionValue }}"
                                @selected(old('field_values.'.$field->id, $field->default_value) == $optionValue)>
                                {{ $optionLabel }}
                            </option>
                        @endforeach
                    </select>

                @else
                    <input
                        type="{{ in_array($field->field_type, ['text', 'number', 'date', 'email']) ? $field->field_type : 'text' }}"
                        name="field_values[{{ $field->id }}]"
                        class="form-control"
                        value="{{ old('field_values.'.$field->id, $field->default_value) }}"
                        placeholder="{{ $field->placeholder }}"
                        @if($field->is_required) required @endif>
                @endif

                @if($field->help_text)
                    <div class="form-text">{{ $field->help_text }}</div>
                @endif

                @error('field_values.'.$field->id)
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>
        @endforeach

        @foreach($section->children as $child)
            @include('student.reports.partials.section-fields', [
                'section' => $child,
                'depth' => $depth + 1
            ])
        @endforeach

    </div>
</div>
