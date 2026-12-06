@extends('layouts.admin')

@section('title', 'Plats')

@section('actions')
    <a href="{{ route('admin.dish.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nouveau plat
    </a>
@endsection

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher un plat : couscous, brik, boissons…', 'results' => $dishes])
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th></th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dishes as $dish)
                        <tr>
                            <td><img src="{{ $dish->image_url }}" alt="" class="thumb"></td>
                            <td class="fw-medium">
                                {{ $dish->name }}
                                @if ($dish->is_spicy)
                                    <span class="badge badge-soft badge-terracotta ms-1">Piquant</span>
                                @endif
                            </td>
                            <td>{{ $dish->category->name }}</td>
                            <td class="price">{{ number_format($dish->price, 2, ',', ' ') }} DT</td>
                            <td>
                                @if ($dish->stock > 0)
                                    {{ $dish->stock }}
                                @else
                                    <span class="badge badge-soft badge-grey">Rupture</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.dish.show', $dish) }}" class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i> Voir
                                </a>
                                <a href="{{ route('admin.dish.edit', $dish) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Éditer
                                </a>
                                @include('admin.partials.delete-button', [
                                    'action' => route('admin.dish.destroy', $dish),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Aucun plat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($dishes->hasPages())
            <div class="card-footer bg-transparent">{{ $dishes->links() }}</div>
        @endif
    </div>
@endsection
