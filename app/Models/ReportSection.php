<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportSection extends Model
{
    protected $fillable = [
        'report_id',
        'template_section_id',
        'parent_id',
        'section_code',
        'section_title',
        'section_type',
        'content',
        'sequence_number',
        'is_required',
        'is_editable',
        'is_custom',
        'is_completed',
        'last_saved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_editable' => 'boolean',
            'is_custom' => 'boolean',
            'is_completed' => 'boolean',
            'last_saved_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function templateSection(): BelongsTo
    {
        return $this->belongsTo(TemplateSection::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            ReportSection::class,
            'parent_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            ReportSection::class,
            'parent_id'
        )->orderBy('sequence_number');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }
}
