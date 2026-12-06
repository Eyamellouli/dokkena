@extends('layouts.app')

@section('title', 'Commande n° ' . $order->id)

@section('content')
    @include('partials.page-header', [
        'title' => 'Commande n° ' . $order->id,
        'subtitle' => 'Passée le ' . $order->created_at->format('d/m/Y à H:i'),
    ])

    <section class="container-xxl py-5">
        <div class="container" style="max-width: 900px;">
            {{-- suivi : les étapes déjà franchies sont colorées --}}
            @if ($order->status === 'cancelled')
                <x-alert type="danger">Cette commande a été annulée.</x-alert>
            @else
                @php($steps = ['received', 'preparing', 'ready', 'completed'])
                <div class="order-steps mb-4">
                    @foreach ($steps as $step)
                        <div class="order-step {{ array_search($step, $steps) <= array_search($order->status, $steps) ? 'done' : '' }}">
                            <span class="dot"></span>{{ \App\Models\Order::STATUSES[$step] }}
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                <div class="col-md-7">
                    <div class="form-card">
                        <h5 class="mb-3">Plats</h5>
                        @foreach ($order->items as $item)
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>{{ $item->dish_name }} <span class="text-muted-soft">× {{ $item->quantity }}</span></span>
                                <span>{{ number_format($item->subtotal(), 2, ',', ' ') }} DT</span>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between align-items-baseline mt-3">
                            <span class="h5 mb-0">Total</span>
                            <span class="price price-lg">{{ number_format($order->total, 2, ',', ' ') }} DT</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-card">
                        <h5 class="mb-3">Informations</h5>
                        <p class="mb-2"><span class="badge-soft {{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></p>
                                                <p class="mb-2"><i class="fa {{ ['delivery' => 'fa-motorcycle', 'pickup' => 'fa-shopping-bag', 'dine_in' => 'fa-utensils'][$order->mode] ?? 'fa-truck' }} text-primary me-2"></i>{{ $order->modeLabel() }}</p>
                        @if ($order->address)
                            <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $order->address }}</p>
                        @endif
                        <p class="mb-2"><i class="fa fa-phone-alt text-primary me-2"></i>{{ $order->phone }}</p>
                        @if ($order->note)
                            <p class="mb-2"><i class="fa fa-comment text-primary me-2"></i>{{ $order->note }}</p>
                        @endif
                        <p class="mb-0 small text-muted-soft">{{ $order->mode === 'dine_in' ? 'Paiement à la caisse en fin de repas.' : 'Paiement en espèces à la réception.' }}</p>
                    </div>
                    <a href="{{ route('order.index') }}" class="btn btn-light-outline w-100 mt-3">Toutes mes commandes</a>
                </div>
            </div>
        </div>
    </section>
@endsection
