@extends('layouts.app')

@section('title', 'Accès refusé')

@section('content')
    <section class="container-xxl py-5">
        <div class="container text-center py-5">
            <p class="eyebrow mb-2">Erreur 403</p>
            <h1 class="mb-3">Accès refusé</h1>
            <p class="lead-soft mb-4">{{ $exception->getMessage() ?: 'Vous n\'avez pas le droit d\'accéder à cette page.' }}</p>
            <a href="{{ route('page.home') }}" class="btn btn-primary py-3 px-4">Retour à l'accueil</a>
        </div>
    </section>
@endsection
