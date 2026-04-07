@extends('layouts.app')

@section('content')
    <h1>Contactberichten</h1>

    @if($berichten->isEmpty())
        <p>Er zijn nog geen berichten ontvangen.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Naam</th>
                    <th>E-mail</th>
                    <th>Onderwerp</th>
                    <th>Bericht</th>
                    <th>Datum</th>
                    <th>Status</th>
                    <th>Actie</th>
                </tr>
            </thead>
            <tbody>
                @foreach($berichten as $bericht)
                    <tr style="{{ !$bericht->gelezen ? 'font-weight: bold; background: #fffbe6;' : '' }}">
                        <td>{{ $bericht->naam }}</td>
                        <td>{{ $bericht->email }}</td>
                        <td>{{ $bericht->onderwerp }}</td>
                        <td style="max-width:250px;">{{ Str::limit($bericht->bericht, 80) }}</td>
                        <td>{{ $bericht->created_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $bericht->gelezen ? '✅ Gelezen' : '🔴 Ongelezen' }}</td>
                        <td>
                            @if(!$bericht->gelezen)
                                <form method="POST" action="{{ route('contact.gelezen', $bericht) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn">Markeer gelezen</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
