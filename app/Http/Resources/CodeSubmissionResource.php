<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CodeSubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
{
    return [
        'id'           => $this->id,
        'project_id'   => $this->project_id,
        'language'     => $this->language,
        'status'       => $this->status,
        'submitted_at' => $this->created_at->format('Y-m-d H:i'),
        'analysis'     => $this->analysisResult ? [
            'efficiency_score' => $this->analysisResult->efficiency_score,
            'issues_count'     => count(json_decode($this->analysisResult->issues_found ?? '[]', true)),
            'suggestions_count'=> count(json_decode($this->analysisResult->suggestions ?? '[]', true)),
        ] : null,
    ];
}
}