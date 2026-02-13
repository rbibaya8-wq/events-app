<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::all();
        return view('speakers.index')->with('speakers', $speakers);
    }

    public function create()
    {
        return view('speakers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required',
            'email' => 'required|email|unique:speakers,email',
        ]);

        Speaker::create($request->all());

        return redirect()->route('speakers.index')
            ->with('success', 'Speaker ajouté avec succès');
    }

    public function show(Speaker $speaker)
    {
        return view('speakers.show')->with('speaker', $speaker);
    }

    public function edit(Speaker $speaker)
    {
        return view('speakers.edit')->with('speaker', $speaker);
    }

    public function update(Request $request, Speaker $speaker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required',
            'email' => 'required|email|unique:speakers,email,' . $speaker->id,
        ]);

        $speaker->update($request->all());

        return redirect()->route('speakers.index')
            ->with('success', 'Speaker modifié avec succès');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();

        return redirect()->route('speakers.index')
            ->with('success', 'Speaker supprimé');
    }
}
