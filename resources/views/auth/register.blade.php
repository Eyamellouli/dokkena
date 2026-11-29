@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
    @component('partials.auth-card', ['title' => 'Créer un compte', 'subtitle' => 'Pour laisser vos avis sur nos plats.'])
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <x-form.input name="name" label="Nom" autocomplete="name" autofocus />
            <x-form.input name="email" label="E-mail" type="email" autocomplete="email" />
            <x-form.input name="password" label="Mot de passe (8 caractères minimum)" type="password" autocomplete="new-password" />
            <x-form.input name="password_confirmation" label="Confirmation du mot de passe" type="password" autocomplete="new-password" />

            <button type="submit" class="btn btn-primary w-100 py-3 mt-2">Créer mon compte</button>
        </form>

        <p class="text-center text-muted-soft mt-4 mb-0">
            Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
        </p>
    @endcomponent
@endsection
