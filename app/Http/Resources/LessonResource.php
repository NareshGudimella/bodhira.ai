<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'chapter_id' => $this->chapter_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'type' => $this->type,
            'thumbnail' => $this->thumbnail,
            'content_url' => $this->content_url,
            'content_body' => $this->when($request->routeIs('*.show'), $this->content_body),
            'duration_sec' => (int) $this->duration_sec,
            'duration_label' => $this->formatDuration((int) $this->duration_sec),
            'is_free' => (bool) $this->is_free,
            'sort_order' => $this->sort_order,
            'chapter' => $this->whenLoaded('chapter', fn () => [
                'id' => $this->chapter->id,
                'title' => $this->chapter->title,
                'subject' => $this->chapter->subject ? [
                    'id' => $this->chapter->subject->id,
                    'name' => $this->chapter->subject->name,
                    'icon' => $this->chapter->subject->icon,
                ] : null,
            ]),
        ];
    }

    protected function formatDuration(int $sec): string
    {
        if ($sec < 60) {
            return "{$sec}s";
        }
        $min = intdiv($sec, 60);
        $rem = $sec % 60;

        return $rem === 0 ? "{$min}m" : "{$min}m {$rem}s";
    }
}
