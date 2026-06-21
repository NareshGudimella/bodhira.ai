<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Reset your Bodhira password')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('You requested a password reset for your Bodhira account. Click the button below to set a new password.')
            ->action('Reset Password', $url)
            ->line('This link expires in 60 minutes.')
            ->line("If you didn't request this, you can safely ignore this email.");
    }
}
