<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewInquiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $inquiryId,
        public readonly string $inquiryNumber,
        public readonly string $type,
        public readonly string $buyerName,
        public readonly ?string $companyName,
        public readonly string $buyerEmail,
    ) {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Clothify website inquiry '.$this->inquiryNumber)
            ->greeting('New website inquiry')
            ->line('Reference: '.$this->inquiryNumber)
            ->line('Type: '.ucfirst($this->type))
            ->line('From: '.$this->buyerName)
            ->line('Company: '.($this->companyName ?: 'Not provided'))
            ->line('Email: '.$this->buyerEmail)
            ->action('Review inquiry', route('inquiries.show', $this->inquiryId));
    }
}
