@extends('layouts.app')

@section('title', 'Mes commandes')

@section('content')
    @include('partials.page-header', [
        'title' => 'Mes commandes',
        'subtitle' => 'Suivez vos commandes, de la cuisine jusqu\'à chez vous.',
    ])

    <section class="container-xxl py-5">
        <div class="container" style="max-width: 900px;">
            @forelse ($orders as $order)
                <a href="{{ route('order.show', $order) }}" class="order-row">
                    <div>
                        <strong>Commande n° {{ $order->id }}</strong>
                        <div class="small text-muted-soft">
                            {{ $order->created_at->format('d/m/Y à H:i') }} · {{ $order->modeLabel() }} · {{ $order->items_count }} plat(s)
                        </div>
                    </div>
                    <span class="badge-soft {{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span>
                    <span class="price">{{ number_format($order->total, 2, ',', ' ') }} DT</span>
                </a>
            @empty
                <div class="text-center py-4">
                    <p class="lead-soft mb-4">Vous n'avez pas encore passé de commande.</p>
                    <a href="{{ route('dish.index') }}" class="btn btn-primary py-3 px-4">Voir la carte</a>
                </div>
            @endforelse

            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
