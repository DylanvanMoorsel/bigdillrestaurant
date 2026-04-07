@extends('layouts.app')

@section('content')
    <h1>Gerecht bewerken</h1>

    <div style="background:#fff; padding:1.5rem; border-radius:8px; max-width:600px;">
        <form method="POST" action="{{ route('menu.update', $menu) }}">
            @csrf
            @method('PUT')

            <label for="naam">Naam</label>
            <input type="text" id="naam" name="naam" value="{{ old('naam', $menu->naam) }}" required/>

            <label for="omschrijving">Omschrijving</label>
            <textarea id="omschrijving" name="omschrijving" rows="3" required>{{ old('omschrijving', $menu->omschrijving) }}</textarea>

            <label for="prijs">Prijs (€)</label>
            <input type="number" id="prijs" name="prijs" value="{{ old('prijs', $menu->prijs) }}" step="0.01" min="0" required/>

            <label for="categorie">Categorie</label>
            <input type="text" id="categorie" name="categorie" value="{{ old('categorie', $menu->categorie) }}" required/>

            <button type="submit" class="btn">Bijwerken</button>
            <a href="{{ route('menu.index') }}" class="btn" style="background:#666; margin-left:0.5rem;">Annuleren</a>
        </form>
    </div>
@endsection
