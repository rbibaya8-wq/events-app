<x-app-layout>
    <a href="{{ route('speakers.create') }}">Ajouter Speaker</a>

    <ul class="list-group">
        @foreach($speakers as $speaker)
        <li>
            {{ $speaker->name }}
            <div>
                <a href="{{ route('speakers.edit', $speaker) }}">Edit</a>
                <form method="POST" action="{{ route('speakers.destroy', $speaker) }}" >
                    @csrf
                    @method('DELETE')
                    <button>X</button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>
</x-app-layout>