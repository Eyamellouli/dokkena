@extends('layouts.app')

@section('title', 'Nouveau mot de passe')

@section('content')
    @component('partials.auth-card', ['title' => 'Nouveau mot de passe'])
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            {{-- jeton à usage unique reçu dans le lien de l'e-mail --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-form.input name="email" label="E-mail" type="email" :value="$request->email" autocomplete="email" />
            <x-form.input name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password" autofocus />
            <x-form.input name="password_confirmation" label="Confirmation" type="password" autocomplete="new-password" />

            <button type="submit" class="btn btn-primary w-100 py-3">Enregistrer le mot de passe</button>
        </form>
    @endcomponent
@endsection
