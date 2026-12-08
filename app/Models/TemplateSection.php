<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TemplateSection extends Model
{
    protected $fillable = [
        'template_version_id',
        'parent_id',
        'section_code',
        'section_title',
        'section_type',
        'description',
        'default_content',
        'sequence_number',
        'is_required',
        'is_editable',
        'page_break_before',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'is_required' => 'boolean',
            'is_editable' => 'boolean',
            'page_break_before' => 'boolean',
            'settings' => 'array',
        ];
    }

     public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            TemplateSection::class,
            'parent_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            TemplateSection::class,
            'parent_id'
        )->orderBy('sequence_number');
    }

    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(
            TemplateField::class,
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
