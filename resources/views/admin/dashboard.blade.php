@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon badge-blue"><i class="bi bi-tags"></i></span>
                    <div>
                        <div class="stat-value">{{ $categoryCount }}</div>
                        <div class="stat-label">catégories</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon badge-olive"><i class="bi bi-egg-fried"></i></span>
                    <div>
                        <div class="stat-value">{{ $dishCount }}</div>
                        <div class="stat-label">plats à la carte</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon badge-terracotta"><i class="bi bi-exclamation-circle"></i></span>
                    <div>
                        <div class="stat-value">{{ $outOfStockCount }}</div>
                        <div class="stat-label">plats en rupture de stock</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
@endsection
