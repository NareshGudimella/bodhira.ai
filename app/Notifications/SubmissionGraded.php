<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SubmissionGraded extends Notification
{
    use Queueable;

    public function __construct(public AssignmentSubmission $submission) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $a = $this->submission->assignment;
        return [
            'type' => 'submission.graded',
            'icon' => '✅',
            'title' => 'Assignment graded',
            'body' => "{$a?->title} — {$this->submission->score}/{$a?->max_marks}",
            'meta' => [
                'submission_id' => $this->submission->id,
                'assignment_id' => $this->submission->assignment_id,
                'score' => $this->submission->score,
                'max_marks' => $a?->max_marks,
            ],
            'url' => route('student.assignment', $this->submission->assignment_id),
        ];
    }
}
