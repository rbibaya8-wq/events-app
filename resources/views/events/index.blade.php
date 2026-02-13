<x-app-layout>
    <h1>Events</h1>

    <a href="{{ route('events.create') }}">Ajouter Event</a>

    <form method="GET" >
    <input type="text" name="search" placeholder="Rechercher un event..."
            value="{{ request('search') }}">
    </form>

    <table>
        <tr>
            <th>Titre</th><th>Date</th><th>Lieu</th><th>Actions</th>
        </tr>
        @foreach($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ $event->date }}</td>
            <td>{{ $event->location }}</td>
            <td>
                <a href="{{ route('events.show',$event) }}">Voir</a>
                <a href="{{ route('events.edit',$event) }}">Edit</a>
                <form action="{{ route('events.destroy', $event) }}" method="POST">
                @csrf
                @method('DELETE')
    
                    <button>Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>