
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewComment extends Model
{
    protected $fillable = [
        'review_id',
        'report_section_id',
        'parent_comment_id',
        'commented_by',
        'comment_type',
        'comment_content',
        'resolution_status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

   
    public function review(): BelongsTo
    {
        return $this->belongsTo(ReportReview::class, 'review_id');
    }

   
    public function reportSection(): BelongsTo
    {
        return $this->belongsTo(ReportSection::class, 'report_section_id');
    }

   
    public function commenter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commented_by');
    }

    
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ReviewComment::class, 'parent_comment_id');
    }

   
    public function replies(): HasMany
    {
        return $this->hasMany(ReviewComment::class, 'parent_comment_id');
    }
}