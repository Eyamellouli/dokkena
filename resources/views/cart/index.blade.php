@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
    @include('partials.page-header', [
        'title' => 'Mon panier',
        'subtitle' => 'Les prix sont relus à chaque affichage : ils sont toujours à jour.',
    ])

    <section class="container-xxl py-5">
        <div class="container">
            @if ($lines->isEmpty())
                <div class="text-center py-4">
                    <p class="lead-soft mb-4">Votre panier est vide.</p>
                    <a href="{{ route('dish.index') }}" class="btn btn-primary py-3 px-4">Voir la carte</a>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="form-card p-0 overflow-hidden">
                            @foreach ($lines as $line)
                                <div class="cart-line">
                                    <img src="{{ $line['dish']->image_url }}" alt="{{ $line['dish']->name }}" class="cart-thumb">
                                    <div class="flex-grow-1">
                                        <a href="{{ route('dish.show', $line['dish']) }}" class="cart-name">{{ $line['dish']->name }}</a>
                                        <div class="small text-muted-soft">
                                            {{ number_format($line['dish']->price, 2, ',', ' ') }} DT × {{ $line['quantity'] }}
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('cart.add', $line['dish']) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-light-outline" aria-label="Un de plus">+1</button>
                                    </form>
                                    <span class="price cart-subtotal">{{ number_format($line['subtotal'], 2, ',', ' ') }} DT</span>
                                    <form method="POST" action="{{ route('cart.remove', $line['dish']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger" aria-label="Retirer {{ $line['dish']->name }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-card">
                            <div class="d-flex justify-content-between align-items-baseline mb-4">
                                <span class="h5 mb-0">Total</span>
                                <span class="price price-lg">{{ number_format($total, 2, ',', ' ') }} DT</span>
                            </div>
                            {{-- un visiteur est d'abord envoyé vers la connexion (middleware auth), puis ramené ici --}}
                            <a href="{{ route('checkout.create') }}" class="btn btn-primary w-100 py-3 mb-2">
                                <i class="fa fa-check me-2"></i>Commander
                            </a>
                            @guest
                                <p class="small text-muted-soft text-center mb-3">Vous devrez vous connecter ou créer un compte.</p>
                            @else
                                <div class="mb-3"></div>
                            @endguest
                            <form method="POST" action="{{ route('cart.clear') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light-outline w-100" onclick="return confirm('Vider le panier ?')">
                                    Vider le panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
