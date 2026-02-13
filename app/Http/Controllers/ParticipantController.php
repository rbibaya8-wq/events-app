<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::all();
        return view('participants.index')->with('participants', $participants);
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email',
            'phone' => 'required',
        ]);

        Participant::create($request->all());

        return redirect()->route('participants.index')
            ->with('success', 'Participant ajouté avec succès');
    }

    public function show(Participant $participant)
    {
        return view('participants.show')->with('participant', $participant);
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit')->with('participant', $participant);
    }

    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email,' . $participant->id,
            'phone' => 'required',
        ]);

        $participant->update($request->all());

        return redirect()->route('participants.index')
            ->with('success', 'Participant modifié avec succès');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant supprimé');
    }
}

