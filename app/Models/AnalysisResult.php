<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalysisResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'issues_found',
        'suggestions',
        'efficiency_score',
        'raw_output',
    ];

    protected $casts = [
        'issues_found' => 'array',
        'suggestions' => 'array',
        'efficiency_score' => 'float',
    ];

    public function codeSubmission(): BelongsTo
    {
        return $this->belongsTo(CodeSubmission::class);
    }
}