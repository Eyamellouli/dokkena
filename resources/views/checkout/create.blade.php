@extends('layouts.app')

@section('title', 'Valider ma commande')

@section('content')
    @include('partials.page-header', [
        'title' => 'Valider ma commande',
        'subtitle' => 'Livraison, à emporter ou sur place. Le paiement se fait en espèces.',
    ])

    <section class="container-xxl py-5">
        <div class="container">
            @error('cart')
                <x-alert type="danger">{{ $message }} <a href="{{ route('cart.index') }}">Retour au panier</a></x-alert>
            @enderror

            <div class="row g-4">
                <div class="col-lg-7">
                    <form method="POST" action="{{ route('checkout.store') }}" class="form-card" novalidate>
                        @csrf
                        <h5 class="mb-3">Comment souhaitez-vous recevoir votre commande ?</h5>

                        <div class="row g-3 mb-4">
                            @foreach (\App\Models\Order::MODES as $value => $label)
                                <div class="col-sm-4">
                                    <input type="radio" class="btn-check" name="mode" id="mode-{{ $value }}" value="{{ $value }}"
                                           @checked(old('mode', 'delivery') === $value)>
                                    <label class="mode-option" for="mode-{{ $value }}">
                                        <i class="fa {{ ['delivery' => 'fa-motorcycle', 'pickup' => 'fa-shopping-bag', 'dine_in' => 'fa-utensils'][$value] }}"></i>
                                        <span>{{ $label }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('mode')<div class="text-danger small mb-3">{{ $message }}</div>@enderror

                        <div id="address-field">
                            <x-form.input name="address" label="Adresse de livraison" placeholder="Rue, numéro, quartier, ville" />
                        </div>
                        <div id="table-field">
                            <x-form.input name="table_number" label="Numéro de table" type="number" min="1" :max="\App\Models\Order::TABLES" placeholder="Il est indiqué sur votre table" />
                        </div>
                        <x-form.input name="phone" label="Téléphone" type="tel" placeholder="22 123 456" />
                        <x-form.textarea name="note" label="Remarque (facultatif)" rows="3" placeholder="Étage, code d'entrée, sans oignons…" />

                        <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                            <i class="fa fa-check me-2"></i>Confirmer la commande · {{ number_format($total, 2, ',', ' ') }} DT
                        </button>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="form-card">
                        <h5 class="mb-3">Récapitulatif</h5>
                        @foreach ($lines as $line)
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>{{ $line['dish']->name }} <span class="text-muted-soft">× {{ $line['quantity'] }}</span></span>
                                <span>{{ number_format($line['subtotal'], 2, ',', ' ') }} DT</span>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between align-items-baseline mt-3">
                            <span class="h5 mb-0">Total</span>
                            <span class="price price-lg">{{ number_format($total, 2, ',', ' ') }} DT</span>
                        </div>
                        <a href="{{ route('cart.index') }}" class="btn btn-light-outline w-100 mt-4">Modifier le panier</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- on n'affiche que le champ utile : adresse (livraison) ou numéro de table (sur place) --}}
    <script>
        const toggleFields = () => {
            document.getElementById('address-field').hidden = ! document.getElementById('mode-delivery').checked;
            document.getElementById('table-field').hidden = ! document.getElementById('mode-dine_in').checked;
        };
        document.querySelectorAll('input[name="mode"]').forEach((radio) => radio.addEventListener('change', toggleFields));
        toggleFields();
    </script>
@endsection
