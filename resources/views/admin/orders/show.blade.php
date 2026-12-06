@extends('layouts.admin')

@section('title', 'Commande n° ' . $order->id)

@section('actions')
    <a href="{{ route('admin.order.index') }}" class="btn btn-light">Retour aux commandes</a>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Plat</th><th>Prix</th><th>Qté</th><th class="text-end">Sous-total</th></tr></thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->dish_name }}</td>
                                    <td class="text-nowrap">{{ number_format($item->unit_price, 2, ',', ' ') }} DT</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end text-nowrap">{{ number_format($item->subtotal(), 2, ',', ' ') }} DT</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><th colspan="3">Total</th><th class="text-end text-nowrap">{{ number_format($order->total, 2, ',', ' ') }} DT</th></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-body">
                    <dl class="details mb-0">
                        <dt>Client</dt>
                        <dd>{{ $order->user->name }} · {{ $order->user->email }}</dd>
                        <dt>Passée le</dt>
                        <dd>{{ $order->created_at->format('d/m/Y à H:i') }}</dd>
                        <dt>Mode</dt>
                        <dd>{{ $order->modeLabel() }}</dd>
                        @if ($order->address)
                            <dt>Adresse</dt>
                            <dd>{{ $order->address }}</dd>
                        @endif
                        <dt>Téléphone</dt>
                        <dd>{{ $order->phone }}</dd>
                        @if ($order->note)
                            <dt>Remarque</dt>
                            <dd class="mb-0">{{ $order->note }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.order.update', $order) }}" class="card">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <label for="status" class="form-label fw-medium">Statut</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (\App\Models\Order::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <p class="small text-secondary mt-2 mb-3">Annuler une commande remet ses plats en stock.</p>
                    <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
@endsection
