@extends('layouts.admin')

@section('title', 'Catégories')

@section('actions')
    <a href="{{ route('admin.category.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nouvelle catégorie
    </a>
@endsection

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher une catégorie…', 'results' => $categories])
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Plats</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-medium">{{ $category->name }}</td>
                            <td class="text-secondary">{{ $category->description }}</td>
                            <td><span class="badge badge-soft badge-blue">{{ $category->dishes_count }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.category.show', $category) }}" class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i> Voir
                                </a>
                                <a href="{{ route('admin.category.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Éditer
                                </a>
                                @include('admin.partials.delete-button', [
                                    'action' => route('admin.category.destroy', $category),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Aucune catégorie.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="card-footer bg-transparent">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
