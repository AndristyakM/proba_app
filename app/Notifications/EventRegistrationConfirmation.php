<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventRegistrationConfirmation extends Notification
{
    use Queueable;

    public function __construct(public Event $event)
    {
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Jelentkezés: ' . $this->event->name)
            ->greeting('Szia ' . $notifiable->name . '!')
            ->line('Sikeresen jelentkeztél az eseményre.')
            ->line('Esemény: ' . $this->event->name)
            ->line('Időpont: ' . $this->event->event_date->format('Y.m.d. H:i'))
            ->action('Esemény megtekintése', route('events.show', $this->event));
    }
}
