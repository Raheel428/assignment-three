<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Exclude uid from mass assignment to protect the ownership field.
#[Fillable([
    'title',
    'start_date',
    'end_date',
    'short_description',
    'phase',
])]
class Project extends Model
{
    // Shared values and labels for project phases.
    public const PHASES = [
        'design' => 'Design',
        'development' => 'Development',
        'testing' => 'Testing',
        'deployment' => 'Deployment',
        'complete' => 'Complete',
    ];

    protected $primaryKey = 'pid';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uid', 'uid');
    }
}
