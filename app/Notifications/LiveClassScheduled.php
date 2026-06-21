<?php

namespace App\Notifications;

use App\Models\LiveClass;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LiveClassScheduled extends Notification
{
    use Queueable;

    public function __construct(public LiveClass $liveClass) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $when = $this->liveClass->scheduled_at->format('M j, Y · g:i A');
        return [
            'type' => 'live_class.scheduled',
            'icon' => '🎥',
            'title' => 'New live class',
            'body' => "{$this->liveClass->title} on {$when}",
            'meta' => [
                'live_class_id' => $this->liveClass->id,
                'scheduled_at' => $this->liveClass->scheduled_at?->toIso8601String(),
                'host' => $this->liveClass->host?->name,
            ],
            'url' => route('student.live.show', $this->liveClass),
        ];
    }
}
