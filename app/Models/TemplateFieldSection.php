<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateFieldSection extends Pivot
{
    protected $table = 'template_field_sections';

    public $incrementing = true;

    protected $fillable = [
        'template_field_id',
        'template_section_id',
        'sequence_number',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(
            TemplateField::class,
            'template_field_id'
        );
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            TemplateSection::class,
            'template_section_id'
        );
    }
}
