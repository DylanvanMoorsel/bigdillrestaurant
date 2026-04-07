@extends('layouts.app')

@section('content')
    <h1>Contact</h1>

    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <div style="flex:1; min-width:280px; background:#fff; padding:1.5rem; border-radius:8px;">
            <h2 style="margin-bottom:1rem;">Stuur ons een bericht</h2>
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <label for="naam">Naam</label>
                <input type="text" id="naam" name="naam" value="{{ old('naam') }}" placeholder="Jouw naam" required/>

                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="jouw@email.nl" required/>

                <label for="onderwerp">Onderwerp</label>
                <input type="text" id="onderwerp" name="onderwerp" value="{{ old('onderwerp') }}" placeholder="Waar gaat het over?" required/>

                <label for="bericht">Bericht</label>
                <textarea id="bericht" name="bericht" rows="5" placeholder="Schrijf hier je bericht..." required>{{ old('bericht') }}</textarea>

                <button type="submit" class="btn">Verstuur bericht</button>
            </form>
        </div>

        <div style="flex:1; min-width:220px;">
            <div style="background:#fff; padding:1.5rem; border-radius:8px; margin-bottom:1rem;">
                <h2>📍 Adres</h2>
                <p>Grote Markt 1</p>
                <p>6511 KK Nijmegen</p>
            </div>
            <div style="background:#fff; padding:1.5rem; border-radius:8px; margin-bottom:1rem;">
                <h2>📞 Telefoon</h2>
                <p>024 - 123 45 67</p>
            </div>
            <div style="background:#fff; padding:1.5rem; border-radius:8px;">
                <h2>🕐 Openingstijden</h2>
                <p>Ma–Vr: 11:00 – 22:00</p>
                <p>Za–Zo: 12:00 – 23:00</p>
            </div>
        </div>
    </div>
@endsection
