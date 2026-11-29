@extends('layouts.admin')

@section('title', $dish->name)

@section('actions')
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dish.edit', $dish) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        @include('admin.partials.delete-button', ['action' => route('admin.dish.destroy', $dish)])
        <a href="{{ route('admin.dish.index') }}" class="btn btn-light">Retour à la liste</a>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <img src="{{ asset($dish->image ?? 'img/dishes/placeholder.jpg') }}" alt="{{ $dish->name }}" class="img-fluid rounded-3 border">
                </div>
                <div class="col-md-8">
                    <dl class="details mb-0">
                        <dt>Catégorie</dt>
                        <dd><a href="{{ route('admin.category.show', $dish->category) }}">{{ $dish->category->name }}</a></dd>
                        <dt>Prix</dt>
                        <dd class="price">{{ number_format($dish->price, 2, ',', ' ') }} DT</dd>
                        <dt>Stock</dt>
                        <dd>{{ $dish->stock }}</dd>
                        <dt>Piquant</dt>
                        <dd>{{ $dish->is_spicy ? 'Oui' : 'Non' }}</dd>
                        <dt>Allergènes</dt>
                        <dd>{{ $dish->allergens ?? '—' }}</dd>
                        <dt>Description</dt>
                        <dd class="mb-0">{{ $dish->description ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
