<x-app-layout>
    <h3>Créer Event</h3>

    <form method="POST" action="{{ route('events.store') }}">
        @csrf
        <input name="title" placeholder="Titre">
        <textarea name="description" placeholder="Description"></textarea>
        <input type="date" name="date">
        <input name="location" placeholder="Lieu">

        <label>Speakers</label>
        <select name="speakers[]" multiple>
            @foreach($speakers as $speaker)
                <option value="{{ $speaker->id }}">{{ $speaker->name }}</option>
            @endforeach
        </select>

        <button class="btn btn-success">Enregistrer</button>
    </form>
</x-app-layout>