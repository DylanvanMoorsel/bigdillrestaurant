@extends('layouts.app')

@section('content')
    <div style="text-align:center; padding: 3rem 0;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Welkom bij Big Dill Restaurant</h1>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
            Vers, lekker en snel bezorgd in Nijmegen. Bekijk onze menukaart of neem contact met ons op.
        </p>
        <a href="{{ route('menu.index') }}" class="btn" style="margin-right: 1rem;">Bekijk menukaart</a>
        <a href="{{ route('contact.index') }}" class="btn">Neem contact op</a>
    </div>

    <hr style="margin: 2rem 0;"/>

    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <div style="flex:1; min-width: 200px; background:#fff; padding:1.5rem; border-radius:8px;">
            <h2>🕐 Openingstijden</h2>
            <p>Maandag t/m vrijdag: 11:00 – 22:00</p>
            <p>Zaterdag & zondag: 12:00 – 23:00</p>
        </div>
        <div style="flex:1; min-width: 200px; background:#fff; padding:1.5rem; border-radius:8px;">
            <h2>📍 Locatie</h2>
            <p>Grote Markt 1</p>
            <p>6511 KK Nijmegen</p>
        </div>
        <div style="flex:1; min-width: 200px; background:#fff; padding:1.5rem; border-radius:8px;">
            <h2>🚴 Bezorging</h2>
            <p>Wij bezorgen binnen Nijmegen.</p>
            <p>Gemiddelde bezorgtijd: 30 min.</p>
        </div>
    </div>
@endsection
