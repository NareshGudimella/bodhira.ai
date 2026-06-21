<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $includeAnswers = (bool) $request->attributes->get('include_answers', false);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'duration_min' => $this->duration_min,
            'total_marks' => $this->total_marks,
            'pass_marks' => $this->pass_marks,
            'is_published' => (bool) $this->is_published,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'subject' => $this->whenLoaded('subject', fn () => [
                'id' => $this->subject->id,
                'name' => $this->subject->name,
                'icon' => $this->subject->icon,
            ]),
            'chapter' => $this->whenLoaded('chapter', fn () => [
                'id' => $this->chapter->id,
                'title' => $this->chapter->title,
            ]),
            'questions' => $this->whenLoaded('questions', fn () => $this->questions->map(fn ($q) => array_filter([
                'id' => $q->id,
                'body' => $q->body,
                'type' => $q->type,
                'marks' => $q->marks,
                'options' => $q->options,
                'sort_order' => $q->sort_order,
                'correct_answer' => $includeAnswers ? $q->correct_answer : null,
                'explanation' => $includeAnswers ? $q->explanation : null,
            ], fn ($v) => $v !== null))),
        ];
    }
}
