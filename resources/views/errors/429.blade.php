@extends('layouts.app')

@section('title', 'Trop de demandes')

@section('content')
    <section class="container-xxl py-5">
        <div class="container text-center py-5">
            <p class="eyebrow mb-2">Erreur 429</p>
            <h1 class="mb-3">Doucement !</h1>
            <p class="lead-soft mb-4">Vous avez envoyé trop de demandes en peu de temps. Patientez une minute, puis réessayez.</p>
            <a href="{{ url()->previous() }}" class="btn btn-primary py-3 px-4">Revenir à la page précédente</a>
        </div>
    </section>
@endsection
