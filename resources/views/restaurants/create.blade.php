@extends('layouts.app')

@section('content')
    <form method="POST" action="/restaurants">
        @csrf
        <input type="text"   name="naam"      placeholder="Naam"/><br/>
        <input type="text"   name="categorie" placeholder="Categorie"/><br/>
        <input type="number" name="bezorgtijd" placeholder="Bezorgtijd in minuten"/><br/>
        <button type="submit">Opslaan</button>
    </form>
@endsection