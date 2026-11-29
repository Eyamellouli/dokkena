<article class="dish-card h-100">
    <a href="{{ route('dish.show', $dish) }}" class="dish-card-image">
        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" loading="lazy">
    </a>
    <div class="dish-card-body">
        <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="badge-soft badge-blue">{{ $dish->category->name }}</span>
            @if ($dish->is_spicy)
                <span class="badge-soft badge-terracotta"><i class="fa fa-pepper-hot me-1"></i>Piquant</span>
            @endif
            @if ($dish->stock === 0)
                <span class="badge-soft badge-grey">Épuisé</span>
            @endif
        </div>
        <h3 class="dish-card-title">
            <a href="{{ route('dish.show', $dish) }}">{{ $dish->name }}</a>
        </h3>
        <p class="dish-card-text">{{ $dish->description }}</p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
            <span class="price">{{ number_format($dish->price, 2, ',', ' ') }} DT</span>
            <div class="d-flex gap-2">
                <a href="{{ route('dish.show', $dish) }}" class="btn btn-outline-primary btn-sm">Voir le plat</a>
                @if ($dish->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $dish) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm" aria-label="Ajouter {{ $dish->name }} au panier">
                            <i class="fa fa-cart-plus"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</article>
