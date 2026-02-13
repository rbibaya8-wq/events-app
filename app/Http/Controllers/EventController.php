<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

class EventController extends Controller
{
    public function index(Request $request)
    {
       $events = Event::when($request->search, function ($query) use ($request) {
        $query->where('title', 'like', '%' . $request->search . '%');
    })->get();

        return view('events.index')->with('events', $events);
    }

    public function create()
    {
        $speakers = Speaker::all();
        return view('events.create')->with('speakers', $speakers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'location' => 'required',
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'location' => $request->location,
            'user_id' => auth()->id(),
        ]);

        if ($request->has('speakers')) {
            $event->speakers()->sync($request->speakers);
        }

        return redirect()->route('events.index')
            ->with('success', 'Event créé avec succès');
    }

    public function show(Event $event)
    {
        return view('events.show')
            ->with('event', $event)
            ->with('speakers', $event->speakers)
            ->with('participants', $event->participants);
    }

    public function edit(Event $event)
    {
        if ($event->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('events.edit')
            ->with('event', $event)
            ->with('speakers', Speaker::all());
    }

    public function update(Request $request, Event $event)
    {
        if ($event->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'location' => 'required',
        ]);

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'location' => $request->location,
        ]);

        if ($request->has('speakers')) {
            $event->speakers()->sync($request->speakers);
        }

        return redirect()->route('events.index')
            ->with('success', 'Event modifié avec succès');
    }

    public function destroy(Event $event)
    {
        if ($event->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event supprimé');
    }

    public function generatePdf(Event $event)
{
    $pdf = PDF::loadView('events.pdf', [
        'event' => $event,
        'speakers' => $event->speakers,
        'participants' => $event->participants
    ]);

    return $pdf->download('event_'.$event->id.'.pdf');
}

    public function exportExcel(Event $event)
{
    return Excel::download(
        new ParticipantsExport($event),
        'participants_event_'.$event->id.'.xlsx'
    );
}
}
