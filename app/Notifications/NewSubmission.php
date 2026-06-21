<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSubmission extends Notification
{
    use Queueable;

    public function __construct(public AssignmentSubmission $submission) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'submission.received',
            'icon' => '📥',
            'title' => 'New submission',
            'body' => "{$this->submission->student?->name} submitted '{$this->submission->assignment?->title}'",
            'meta' => [
                'submission_id' => $this->submission->id,
                'assignment_id' => $this->submission->assignment_id,
                'student_id' => $this->submission->student_id,
            ],
            'url' => route('teacher.grade', $this->submission),
        ];
    }
}
