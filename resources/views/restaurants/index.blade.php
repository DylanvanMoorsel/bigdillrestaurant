@extends('layouts.app')

@section('content')
    <a href="/restaurants/create">+ Nieuw restaurant</a> 

    @foreach($restaurants as $r)
        <p>
            {{ $r->naam }} — {{ $r->categorie }} — {{ $r->bezorgtijd }} min
            <a href="/restaurants/{{ $r->id }}/edit">Bewerken</a>
            <form method="POST" action="/restaurants/{{ $r->id }}">
                @csrf
                @method('DELETE')
                <button type="submit">Verwijder</button>
            </form>
        </p>
    @endforeach
@endsection