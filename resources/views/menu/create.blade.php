@extends('layouts.app')

@section('content')
    <h1>Gerecht toevoegen</h1>

    <div style="background:#fff; padding:1.5rem; border-radius:8px; max-width:600px;">
        <form method="POST" action="{{ route('menu.store') }}">
            @csrf
            <label for="naam">Naam</label>
            <input type="text" id="naam" name="naam" value="{{ old('naam') }}" placeholder="Naam van het gerecht" required/>

            <label for="omschrijving">Omschrijving</label>
            <textarea id="omschrijving" name="omschrijving" rows="3" placeholder="Korte omschrijving" required>{{ old('omschrijving') }}</textarea>

            <label for="prijs">Prijs (€)</label>
            <input type="number" id="prijs" name="prijs" value="{{ old('prijs') }}" step="0.01" min="0" placeholder="9.95" required/>

            <label for="categorie">Categorie</label>
            <input type="text" id="categorie" name="categorie" value="{{ old('categorie') }}" placeholder="bijv. Voorgerecht, Hoofdgerecht, Dessert" required/>

            <button type="submit" class="btn">Opslaan</button>
            <a href="{{ route('menu.index') }}" class="btn" style="background:#666; margin-left:0.5rem;">Annuleren</a>
        </form>
    </div>
@endsection
