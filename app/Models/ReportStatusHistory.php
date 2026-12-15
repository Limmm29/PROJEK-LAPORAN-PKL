<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatusHistory extends Model
{
    
    public const UPDATED_AT = null;
    public const CREATED_AT = null;
    
    protected $fillable = [
        'report_id',
        'submission_id',
        'review_id',
        'old_status',
        'new_status',
        'changed_by',
        'change_reason',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    
    public function submission(): BelongsTo
    {
        return $this->belongsTo(ReportSubmission::class);
    }

    
    public function review(): BelongsTo
    {
        return $this->belongsTo(ReportReview::class);
    }

    
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}