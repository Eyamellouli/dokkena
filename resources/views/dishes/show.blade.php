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
                    <img class="img-fluid rounded-soft w-100 dish-photo" src="{{ $dish->image_url }}" alt="{{ $dish->name }}">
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
                    <h1 class="mb-2">{{ $dish->name }}</h1>
                    @if ($dish->reviews->isNotEmpty())
                        <p class="rating-summary mb-3">
                            <i class="fa fa-star"></i> {{ $averageRating }}/5
                            <span class="text-muted-soft">· {{ $dish->reviews->count() }} avis</span>
                        </p>
                    @endif
                    <p class="price price-lg mb-4">{{ number_format($dish->price, 2, ',', ' ') }} DT</p>
                    <p class="lead-soft mb-4">{{ $dish->description }}</p>
                    @if ($dish->allergens)
                        <p class="small mb-4"><span class="text-muted-soft">Allergènes :</span> {{ $dish->allergens }}</p>
                    @endif
                    <div class="d-flex gap-3 flex-wrap">
                        @if ($dish->stock > 0)
                            <form method="POST" action="{{ route('cart.add', $dish) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary py-3 px-4">
                                    <i class="fa fa-shopping-basket me-2"></i>Ajouter au panier
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('dish.index') }}" class="btn btn-light-outline py-3 px-4">Retour à la carte</a>
                    </div>
                </div>
            </div>

            {{-- Avis des clients --}}
            <div class="row g-5 mt-4">
                <div class="col-lg-7">
                    <h2 class="section-heading h3 mb-4">Avis des clients</h2>

                    @forelse ($dish->reviews as $review)
                        <article class="review-card mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span class="stars ms-2" aria-label="{{ $review->rating }} sur 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa fa-star {{ $i <= $review->rating ? 'on' : '' }}"></i>
                                        @endfor
                                    </span>
                                    <div class="small text-muted-soft">{{ $review->created_at->format('d/m/Y') }}</div>
                                </div>

                                {{-- bouton visible pour l'auteur et les modérateurs ; la policy est aussi vérifiée côté serveur --}}
                                @can('delete', $review)
                                    <form method="POST" action="{{ route('review.destroy', $review) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0"
                                                onclick="return confirm('Supprimer cet avis ?')">Supprimer</button>
                                    </form>
                                @endcan
                            </div>
                            <p class="mb-0 mt-2">{{ $review->comment }}</p>
                        </article>
                    @empty
                        <p class="text-muted-soft">Aucun avis pour le moment. Soyez le premier à donner le vôtre !</p>
                    @endforelse
                </div>

                <div class="col-lg-5">
                    <div class="form-card">
                        <h3 class="h5 mb-3">Donner mon avis</h3>
                        @auth
                            <form method="POST" action="{{ route('review.store', $dish) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Note</label>
                                    <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror">
                                        <option value="">— Choisir —</option>
                                        @foreach ([5 => 'Excellent', 4 => 'Très bon', 3 => 'Bon', 2 => 'Moyen', 1 => 'Décevant'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('rating') == $value)>{{ $value }}/5 · {{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <x-form.textarea name="comment" label="Commentaire" rows="4" />
                                <button type="submit" class="btn btn-primary w-100">Publier mon avis</button>
                            </form>
                        @else
                            <p class="text-muted-soft mb-3">Connectez-vous pour laisser un avis sur ce plat.</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Se connecter</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
