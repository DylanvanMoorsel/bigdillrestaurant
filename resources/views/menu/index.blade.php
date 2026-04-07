@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1>Menukaart</h1>
        @auth
            <a href="{{ route('menu.create') }}" class="btn">+ Gerecht toevoegen</a>
        @endauth
    </div>

    @if($menuItems->isEmpty())
        <p>Er staan nog geen gerechten op de menukaart.</p>
    @else
        @php $categorieën = $menuItems->groupBy('categorie'); @endphp

        @foreach($categorieën as $categorie => $items)
            <h2 style="margin: 1.5rem 0 0.75rem; border-bottom: 2px solid #2c2c2c; padding-bottom: 0.25rem;">
                {{ $categorie }}
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>Naam</th>
                        <th>Omschrijving</th>
                        <th>Prijs</th>
                        @auth <th>Acties</th> @endauth
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item->naam }}</td>
                            <td>{{ $item->omschrijving }}</td>
                            <td>€ {{ number_format($item->prijs, 2, ',', '.') }}</td>
                            @auth
                            <td>
                                <a href="{{ route('menu.edit', $item) }}" class="btn">Bewerken</a>
                                <form method="POST" action="{{ route('menu.destroy', $item) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Gerecht verwijderen?')">Verwijder</button>
                                </form>
                            </td>
                            @endauth
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif
@endsection
