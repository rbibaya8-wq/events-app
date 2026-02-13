<x-app-layout>
    <h2>{{ $event->title }}</h2>
    <p>{{ $event->description }}</p>
    <p>Date: {{ $event->date }}</p>
    <p>Lieu: {{ $event->location }}</p>

    <h4>Speakers</h4>
    <ul>
        @foreach($speakers as $s)
            <li>{{ $s->name }}</li>
        @endforeach
    </ul>

    <h4>Participants</h4>
    <ul>
        @foreach($participants as $p)
            <li>{{ $p->first_name }} {{ $p->last_name }}</li>
        @endforeach
    </ul>
</x-app-layout>