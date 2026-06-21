<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssignmentPublished extends Notification
{
    use Queueable;

    public function __construct(public Assignment $assignment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'assignment.published',
            'icon' => '📝',
            'title' => 'New assignment',
            'body' => $this->assignment->title,
            'meta' => [
                'assignment_id' => $this->assignment->id,
                'class_id' => $this->assignment->class_id,
                'due_date' => $this->assignment->due_date?->toIso8601String(),
                'max_marks' => $this->assignment->max_marks,
            ],
            'url' => route('student.assignment', $this->assignment),
        ];
    }
}
