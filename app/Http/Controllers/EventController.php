<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // READ - List all events
    public function index() {
        $events = Event::with(['file'])->where('user_id', auth()->id())->orderBy('event_date')->get();
        return response()->json($events);
    }

    // CREATE - Create new event
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date'
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'file_id' => $request->file_id,
            'user_id' => auth()->id()
        ]);

        return response()->json($event, 201);
    }

    // READ - Show single event
    public function show($id) {
        $event = Event::with(['file'])->findOrFail($id);
        return response()->json($event);
    }

    // UPDATE - Update event (reschedule)
    public function update(Request $request, $id) {
        $event = Event::findOrFail($id);
        $event->update($request->only(['title', 'description', 'event_date', 'file_id']));
        return response()->json($event);
    }

    // DELETE - Delete event
    public function destroy($id) {
        $event = Event::findOrFail($id);
        $event->delete();
        return response()->json(['message' => 'Event deleted']);
    }
}
