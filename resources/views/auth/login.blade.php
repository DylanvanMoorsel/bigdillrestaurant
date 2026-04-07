@extends('layouts.app')

@section('content')
    <div style="max-width: 400px; margin: 2rem auto; background: #fff; padding: 2rem; border-radius: 8px;">
        <h1>Inloggen</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus/>

            <label for="password">Wachtwoord</label>
            <input type="password" id="password" name="password" required/>

            <button type="submit" class="btn" style="width:100%; margin-top:0.5rem;">Inloggen</button>
        </form>
    </div>
@endsection
