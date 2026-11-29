@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    @include('partials.page-header', [
        'title' => 'Contact',
        'subtitle' => 'Une question, une commande pour un événement ? Écrivez-nous.',
    ])

    <section class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h5 class="mb-4">Nos coordonnées</h5>
                        <p class="mb-3"><i class="fa fa-map-marker-alt text-primary me-3"></i>Rue de Marseille, Tunis</p>
                        <p class="mb-3"><i class="fa fa-phone-alt text-primary me-3"></i>+216 71 000 000</p>
                        <p class="mb-3"><i class="fa fa-envelope text-primary me-3"></i>bonjour@dokkena.tn</p>
                        <p class="mb-0"><i class="fa fa-clock text-primary me-3"></i>Tous les jours dès 11 h 30</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <form method="POST" action="{{ route('contact.store') }}" class="form-card" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Votre nom" value="{{ old('name') }}">
                                    <label for="name">Votre nom</label>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Votre e-mail" value="{{ old('email') }}">
                                    <label for="email">Votre e-mail</label>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" placeholder="Sujet" value="{{ old('subject') }}">
                                    <label for="subject">Sujet</label>
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" placeholder="Votre message" style="height: 160px">{{ old('message') }}</textarea>
                                    <label for="message">Votre message</label>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Envoyer le message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
