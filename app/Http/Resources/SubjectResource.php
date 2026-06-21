<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'grade' => $this->grade,
            'icon' => $this->icon,
            'color' => $this->color,
            'description' => $this->description,
            'chapters_count' => $this->whenCounted('chapters'),
        ];
    }
}
