<x-app-layout>
    <a href="{{ route('participants.create') }}">Ajouter Participant</a>

    <table class="table">
        @foreach($participants as $p)
        <tr>
            <td>{{ $p->first_name }} {{ $p->last_name }}</td>
            <td>{{ $p->email }}</td>
            <td>
                <a href="{{ route('participants.edit', $p) }}">Edit</a>
                <form method="POST" action="{{ route('participants.destroy', $p) }}">
                    @csrf
                    @method('DELETE')
                    <button>X</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>