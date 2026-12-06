@extends('layouts.admin')

@section('title', 'Messages de contact')

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher un message : nom, e-mail, sujet…', 'results' => $messages])
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Reçu le</th><th>Nom</th><th>E-mail</th><th>Sujet</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr>
                            <td class="text-nowrap text-secondary">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td class="fw-medium">{{ $message->subject }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.message.show', $message) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i> Lire</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Aucun message.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($messages->hasPages())
            <div class="card-footer bg-transparent">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
