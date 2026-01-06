<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class MonthlyNote extends Model
{
    protected $fillable = [
        'project_id',
        'year',
        'month',
        'work_summary_text',
        'tag_manager_goal_changes_text',
        'indexed_pages_manual',
    ];

    protected $casts = [
        'indexed_pages_manual' => 'int',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
