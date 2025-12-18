<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Notifications\EventRegistrationConfirmation;
use App\Notifications\NewRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{
    public function store(Request $request, Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Race condition kezelés transaction-nal és pessimistic lock-kal
        try {
            DB::transaction(function () use ($event) {
                // Pessimistic lock: zárolunk az event sort olvasásnál
                $lockedEvent = Event::lockForUpdate()->find($event->id);

                // Ellenőrizzük ismét hogy nem betelt-e
                if ($lockedEvent->isFull()) {
                    throw new \Exception('Az esemény betelt!');
                }

                // Ellenőrizzük hogy már jelentkezett-e
                if ($lockedEvent->registrations()->where('user_id', auth()->id())->exists()) {
                    throw new \Exception('Már jelentkeztél!');
                }

                // Regisztráció hozzáadása
                $lockedEvent->registrations()->attach(auth()->id());
                
                // Mailok küldése
                $lockedEvent->user->notify(new NewRegistrationNotification($lockedEvent, auth()->user()));
                auth()->user()->notify(new EventRegistrationConfirmation($lockedEvent));
            }, attempts: 3);

            return back()->with('success', 'Sikeresen jelentkeztél!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, Event $event)
    {
        try {
            DB::transaction(function () use ($event) {
                $lockedEvent = Event::lockForUpdate()->find($event->id);
                $lockedEvent->registrations()->detach(auth()->id());
            }, attempts: 3);

            return back()->with('success', 'Lemondva!');
        } catch (\Exception $e) {
            return back()->with('error', 'Hiba történt a lemondaskor!');
        }
    }
}
