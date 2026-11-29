@extends('layouts.app')

@section('title', $dish->name)

@section('content')
    <section class="container-xxl py-5">
        <div class="container">
            <nav aria-label="Fil d'Ariane" class="mb-4">
                <ol class="breadcrumb breadcrumb-soft">
                    <li class="breadcrumb-item"><a href="{{ route('page.home') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dish.index') }}">La carte</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('category.show', $dish->category) }}">{{ $dish->category->name }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dish->name }}</li>
                </ol>
            </nav>

            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <img class="img-fluid rounded-soft w-100 dish-photo" src="{{ asset($dish->image ?? 'img/dishes/placeholder.jpg') }}" alt="{{ $dish->name }}">
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ route('category.show', $dish->category) }}" class="badge-soft badge-blue">{{ $dish->category->name }}</a>
                        @if ($dish->is_spicy)
                            <span class="badge-soft badge-terracotta"><i class="fa fa-pepper-hot me-1"></i>Piquant</span>
                        @endif
                        @if ($dish->stock > 0)
                            <span class="badge-soft badge-olive">Disponible</span>
                        @else
                            <span class="badge-soft badge-grey">Épuisé aujourd'hui</span>
                        @endif
                    </div>
                    <h1 class="mb-3">{{ $dish->name }}</h1>
                    <p class="price price-lg mb-4">{{ number_format($dish->price, 2, ',', ' ') }} DT</p>
                    <p class="lead-soft mb-4">{{ $dish->description }}</p>
                    @if ($dish->allergens)
                        <p class="small mb-4"><span class="text-muted-soft">Allergènes :</span> {{ $dish->allergens }}</p>
                    @endif
                    <div class="d-flex gap-3 flex-wrap">
                        <button type="button" class="btn btn-primary py-3 px-4" disabled title="Disponible en partie 3">
                            <i class="fa fa-shopping-basket me-2"></i>Ajouter au panier
                        </button>
                        <a href="{{ route('dish.index') }}" class="btn btn-light-outline py-3 px-4">Retour à la carte</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
