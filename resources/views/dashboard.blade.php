@extends('layouts.app')

@section('content')
    <h1>Dashboard</h1>
    <p>Welkom, {{ Auth::user()->name }}!</p>

    <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin: 1.5rem 0;">
        <div style="background:#fff; padding:1.5rem; border-radius:8px; flex:1; min-width:180px;">
            <h2 style="font-size:2rem;">{{ $aantalGerechten }}</h2>
            <p>Gerechten op de menukaart</p>
        </div>
        <div style="background:#fff; padding:1.5rem; border-radius:8px; flex:1; min-width:180px;">
            <h2 style="font-size:2rem; color: {{ $ongelezeBerichten > 0 ? '#c0392b' : '#27ae60' }};">
                {{ $ongelezeBerichten }}
            </h2>
            <p>Ongelezen contactberichten</p>
        </div>
    </div>

    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('menu.create') }}" class="btn">+ Gerecht toevoegen</a>
        <a href="{{ route('menu.index') }}" class="btn">Menukaart beheren</a>
        <a href="{{ route('restaurants.index') }}" class="btn">Restaurants beheren</a>
        <a href="{{ route('contact.berichten') }}" class="btn">Berichten inzien</a>
    </div>
@endsection
