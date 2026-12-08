<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TemplateField extends Model
{
    protected $fillable = [
        'template_version_id',
        'field_key',
        'field_label',
        'field_type',
        'placeholder',
        'help_text',
        'default_value',
        'options',
        'validation_rules',
        'is_required',
        'is_active',
        'sequence_number',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'validation_rules' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class);
    }

    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(
            TemplateSection::class,
            'template_field_sections'
        )
        ->using(TemplateFieldSection::class)
        ->withPivot([
            'id',
            'sequence_number',
            'settings',
        ])
        ->withTimestamps()
        ->orderByPivot('sequence_number');
    }
}
