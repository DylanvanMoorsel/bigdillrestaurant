@extends('layouts.app')

@section('content')
    <form method="POST" action="/restaurants/{{ $restaurant->id }}">
        @csrf
        @method('PUT')
        <input type="text"   name="naam"       value="{{ $restaurant->naam }}"/><br/>
        <input type="text"   name="categorie"  value="{{ $restaurant->categorie }}"/><br/>
        <input type="number" name="bezorgtijd" value="{{ $restaurant->bezorgtijd }}"/><br/>
        <button type="submit">Bijwerken</button>
    </form>
@endsection