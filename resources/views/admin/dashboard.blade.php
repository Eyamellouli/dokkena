@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <p class="text-secondary mb-4">Bonjour {{ auth()->user()->name }}, voici les rubriques de votre rôle.</p>

    <div class="row g-3 mb-4">
        @can('category.manage')
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.category.index') }}" class="card stat-card text-decoration-none h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon badge-blue"><i class="bi bi-tags"></i></span>
                        <div>
                            <div class="stat-value">{{ $categoryCount }}</div>
                            <div class="stat-label">catégories</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('dish.manage')
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.dish.index') }}" class="card stat-card text-decoration-none h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon badge-olive"><i class="bi bi-egg-fried"></i></span>
                        <div>
                            <div class="stat-value">{{ $dishCount }}</div>
                            <div class="stat-label">plats, dont {{ $outOfStockCount }} en rupture</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('order.manage')
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.order.index', ['status' => 'received']) }}" class="card stat-card text-decoration-none h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon badge-blue"><i class="bi bi-receipt"></i></span>
                        <div>
                            <div class="stat-value">{{ $newOrderCount }}</div>
                            <div class="stat-label">nouvelles commandes</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('review.moderate')
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.review.index') }}" class="card stat-card text-decoration-none h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon badge-terracotta"><i class="bi bi-star"></i></span>
                        <div>
                            <div class="stat-value">{{ $reviewCount }}</div>
                            <div class="stat-label">avis clients</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('contact.view')
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('admin.message.index') }}" class="card stat-card text-decoration-none h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon badge-grey"><i class="bi bi-envelope"></i></span>
                        <div>
                            <div class="stat-value">{{ $messageCount }}</div>
                            <div class="stat-label">messages de contact</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
    </div>

    @can('dish.manage')
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Derniers plats ajoutés</h5>
                <a href="{{ route('admin.dish.create') }}" class="btn btn-sm btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> Nouveau plat
                </a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Plat</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($latestDishes as $dish)
                            <tr>
                                <td><a href="{{ route('admin.dish.show', $dish) }}">{{ $dish->name }}</a></td>
                                <td>{{ $dish->category->name }}</td>
                                <td class="price">{{ number_format($dish->price, 2, ',', ' ') }} DT</td>
                                <td>{{ $dish->stock }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Aucun plat pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan
@endsection
