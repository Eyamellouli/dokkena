@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')
    @include('admin.partials.search', ['placeholder' => 'Rechercher une commande : n°, client, téléphone…', 'results' => $orders, 'keep' => ['status' => $status]])
    {{-- filtre par statut --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.order.index', array_filter(['q' => request('q')])) }}" class="btn btn-sm {{ $status ? 'btn-light' : 'btn-primary' }}">Toutes</a>
        @foreach (\App\Models\Order::STATUSES as $value => $label)
            <a href="{{ route('admin.order.index', array_filter(['status' => $value, 'q' => request('q')])) }}" class="btn btn-sm {{ $status === $value ? 'btn-primary' : 'btn-light' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>N°</th><th>Date</th><th>Client</th><th>Mode</th><th>Plats</th><th>Total</th><th>Statut</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-medium">{{ $order->id }}</td>
                            <td class="text-nowrap text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->modeLabel() }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td class="text-nowrap">{{ number_format($order->total, 2, ',', ' ') }} DT</td>
                            <td><span class="badge badge-soft {{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i> Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-4">Aucune commande.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
            <div class="card-footer bg-transparent">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
