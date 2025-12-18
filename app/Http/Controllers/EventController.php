<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('user', 'registrations')
            ->where('event_date', '>', now())
            ->orderBy('event_date')
            ->paginate(6);

        return Inertia::render('Events/Index', ['events' => $events]);
    }

    public function myEvents()
    {
        // saját események listázása
        $events = Event::with('user', 'registrations')
            ->where('user_id', auth()->id())
            ->orderBy('event_date', 'desc')
            ->paginate(9);

        return Inertia::render('Events/MyEvents', ['events' => $events]);
    }

    public function create()
    {
        return Inertia::render('Events/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:5|max:255',
            'description' => 'required|max:5000',
            'event_date' => 'required|date|after:now',
            'limit' => 'required|integer|min:1',
            'image' => 'nullable|image|max:3072',
        ], [
            'name.required' => 'Az esemény neve kötelező',
            'name.min' => 'Minimum 5 karakter',
            'description.required' => 'A leírás kötelező',
            'event_date.after' => 'Csak jövőbeli dátum',
            'limit.min' => 'Minimum 1 fő',
        ]);

        // kép feltöltés ha van
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['user_id'] = auth()->id();
        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Esemény létrehozva!');
    }

    public function show(Event $event)
    {
        return Inertia::render('Events/Show', [
            'event' => $event->load('user', 'registrations'),
        ]);
    }

    public function edit(Event $event)
    {
        if ($event->user_id != auth()->id()) {
            abort(403);
        }

        return Inertia::render('Events/Edit', ['event' => $event]);
    }

    public function update(Request $request, Event $event)
    {
        if ($event->user_id != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|min:5|max:255',
            'description' => 'required',
            'event_date' => 'required|date|after:now',
            'limit' => 'required|integer|min:1',
            'image' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('image')) {
            // töröljük a régit ha volt
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Frissítve!');
    }

    public function destroy(Event $event)
    {
        if ($event->user_id != auth()->id()) {
            abort(403);
        }

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Törölve!');
    }
}
