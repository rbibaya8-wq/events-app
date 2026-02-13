<x-app-layout>
    <h3>Modifier Event</h3>

    <form method="POST" action="{{ route('events.update', $event) }}">
    @csrf
    @method('PUT')

        <input name="title" value="{{ $event->title }}">
        <textarea name="description">{{ $event->description }}</textarea>
        <input type="date" name="date" value="{{ $event->date }}">
        <input name="location" value="{{ $event->location }}">

        <label>Speakers</label>
        <select name="speakers[]" multiple>
            @foreach($speakers as $speaker)
                <option value="{{ $speaker->id }}"
                    {{ $event->speakers->contains($speaker->id) ? 'selected' : '' }}>
                    {{ $speaker->name }}
                </option>
            @endforeach
        </select>

        <button>Modifier</button>
    </form>
</x-app-layout>