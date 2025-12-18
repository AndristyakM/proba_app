<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRegistrationNotification extends Notification
{
    use Queueable;

    public function __construct(public Event $event, public User $registrant)
    {
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $count = $this->event->registrations()->count();
        
        return (new MailMessage)
            ->subject('Új jelentkezés: ' . $this->event->name)
            ->greeting('Szia ' . $notifiable->name . '!')
            ->line('Új jelentkezés érkezett az eseményedre.')
            ->line('Jelentkező: ' . $this->registrant->name . ' (' . $this->registrant->email . ')')
            ->line('Jelenlegi jelentkezések: ' . $count . '/' . $this->event->limit)
            ->action('Részletek', route('events.show', $this->event));
    }
}
