@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    @component('partials.auth-card', ['title' => 'Connexion', 'subtitle' => 'Heureux de vous revoir !'])
        @if (session('status'))
            <x-alert>{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <x-form.input name="email" label="E-mail" type="email" autocomplete="email" autofocus />
            <x-form.input name="password" label="Mot de passe" type="password" autocomplete="current-password" />

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                </div>
                <a href="{{ route('password.request') }}" class="small">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3">Se connecter</button>
        </form>

        <p class="text-center text-muted-soft mt-4 mb-0">
            Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
        </p>
    @endcomponent
@endsection
