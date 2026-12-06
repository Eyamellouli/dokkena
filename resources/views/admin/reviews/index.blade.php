@extends('layouts.admin')

@section('title', 'Avis clients')

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher un avis : client, plat ou commentaire…', 'results' => $reviews])
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Date</th><th>Client</th><th>Plat</th><th>Note</th><th>Commentaire</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td class="text-nowrap text-secondary">{{ $review->created_at->format('d/m/Y') }}</td>
                            <td>{{ $review->user->name }}</td>
                            <td><a href="{{ route('dish.show', $review->dish) }}" target="_blank">{{ $review->dish->name }}</a></td>
                            <td><span class="badge badge-soft badge-terracotta">{{ $review->rating }}/5</span></td>
                            <td class="text-secondary">{{ $review->comment }}</td>
                            <td class="text-end">
                                @can('delete', $review)
                                    @include('admin.partials.delete-button', ['action' => route('admin.review.destroy', $review)])
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Aucun avis pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer bg-transparent">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
