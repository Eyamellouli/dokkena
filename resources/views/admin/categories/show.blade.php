@extends('layouts.admin')

@section('title', $category->name)

@section('actions')
    <div class="d-flex gap-2">
        <a href="{{ route('admin.category.edit', $category) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Éditer
        </a>
        <a href="{{ route('admin.category.index') }}" class="btn btn-light">Retour à la liste</a>
    </div>
@endsection

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <dl class="details mb-0">
                <dt>Description</dt>
                <dd>{{ $category->description ?? '—' }}</dd>
                <dt>Créée le</dt>
                <dd class="mb-0">{{ $category->created_at->format('d/m/Y à H:i') }}</dd>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Plats de cette catégorie</h5>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Plat</th><th>Prix</th><th>Stock</th></tr>
                </thead>
                <tbody>
                    @forelse ($dishes as $dish)
                        <tr>
                            <td><a href="{{ route('admin.dish.show', $dish) }}">{{ $dish->name }}</a></td>
                            <td class="price">{{ number_format($dish->price, 2, ',', ' ') }} DT</td>
                            <td>{{ $dish->stock }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">Aucun plat dans cette catégorie.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($dishes->hasPages())
            <div class="card-footer bg-transparent">{{ $dishes->links() }}</div>
        @endif
    </div>
@endsection
