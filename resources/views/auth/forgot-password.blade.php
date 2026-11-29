@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')
    @component('partials.auth-card', [
        'title' => 'Mot de passe oublié',
        'subtitle' => 'Indiquez votre e-mail : nous vous envoyons un lien pour choisir un nouveau mot de passe.',
    ])
        @if (session('status'))
            <x-alert>{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <x-form.input name="email" label="E-mail" type="email" autocomplete="email" autofocus />

            <button type="submit" class="btn btn-primary w-100 py-3">Envoyer le lien</button>
        </form>

        <p class="text-center text-muted-soft mt-4 mb-0">
            <a href="{{ route('login') }}">Retour à la connexion</a>
        </p>
    @endcomponent
@endsection
