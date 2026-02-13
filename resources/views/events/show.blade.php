<x-app-layout>
    <h3>{{ $event->title }}</h3>
    <p>{{ $event->description }}</p>
    <p><strong>Date:</strong> {{ $event->date }}</p>
    <p><strong>Lieu:</strong> {{ $event->location }}</p>

    <h5>Speakers</h5>
    <ul>
        @foreach($speakers as $s)
            <li>{{ $s->name }}</li>
        @endforeach
    </ul>

    <h5>Participants</h5>
    <ul>
        @foreach($participants as $p)
            <li>{{ $p->first_name }} {{ $p->last_name }}</li>
        @endforeach
    </ul>

    <a href="{{ route('events.pdf', $event) }}">
        Générer PDF
    </a>

    <a href="{{ route('events.export', $event) }}" >
        Exporter Participants
    </a>
</x-app-layout>