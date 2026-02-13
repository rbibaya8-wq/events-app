@extends('layouts.app')

@section('content')
<form method="POST" action="{{ isset($speaker) ? route('speakers.update',$speaker) : route('speakers.store') }}">
@csrf
@if(isset($speaker)) @method('PUT') @endif

<input name="name" value="{{ $speaker->name ?? '' }}" placeholder="Nom">
<textarea name="bio">{{ $speaker->bio ?? '' }}</textarea>
<input name="email" value="{{ $speaker->email ?? '' }}">

<button>Save</button>
</form>
@endsection
