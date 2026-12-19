<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category,
            'priority' => $this->priority,
            'isPinned' => (bool) $this->is_pinned,
            'isCompleted' => (bool) $this->is_completed,
            'createdAt' => $this->created_at?->toISOString(),
        ];
    }
}
