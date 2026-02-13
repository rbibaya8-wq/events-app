<x-app-layout>
    <form method="POST" action="{{ isset($participant) ? route('participants.update', $participant) : route('participants.store') }}">
        @csrf
        @if(isset($participant))
            @method('PUT')
        @endif

        <input name="first_name" value="{{ $participant->first_name ?? '' }}" placeholder="Prénom">
        <input name="last_name" value="{{ $participant->last_name ?? '' }}" placeholder="Nom">
        <input name="email" value="{{ $participant->email ?? '' }}" placeholder="Email">
        <input  name="phone" value="{{ $participant->phone ?? '' }}" placeholder="Phone">

        <button>Save</button>
    </form>
</x-app-layout>