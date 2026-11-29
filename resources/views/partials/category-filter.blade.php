{{-- Filtres par catégorie ($current = catégorie affichée, ou null pour toute la carte) --}}
<nav class="category-filter mb-5" aria-label="Catégories">
    <a href="{{ route('dish.index') }}" class="chip {{ $current === null ? 'active' : '' }}">Toute la carte</a>
    @foreach ($categories as $category)
        <a href="{{ route('category.show', $category) }}"
           class="chip {{ $current?->is($category) ? 'active' : '' }}">{{ $category->name }}</a>
    @endforeach
</nav>
