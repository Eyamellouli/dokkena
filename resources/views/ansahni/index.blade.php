@extends('layouts.app')

@section('title', 'Ansahni')

@section('content')
    @include('partials.page-header', [
        'title' => 'Ansahni',
        'subtitle' => '« Conseille-moi » : décrivez votre envie, notre assistante compose votre menu avec les plats du jour.',
    ])

    <section class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <form method="POST" action="{{ route('ansahni.ask') }}" class="form-card" id="ansahni-form" novalidate>
                        @csrf
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="ansahni-avatar"><i class="fa fa-comments"></i></span>
                            <div>
                                <strong>Ansahni</strong>
                                <div class="small text-muted-soft">Assistante IA · propose uniquement des plats disponibles</div>
                            </div>
                        </div>

                        <x-form.textarea name="question" label="Votre demande" rows="4"
                            placeholder="Nous sommes 4, budget 60 DT, pas de piquant et une personne allergique au poisson." />

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach (['Dîner pour 2, budget 40 DT', 'Repas pour 4 sans piquant', 'Un menu végétarien pour 1', 'Goûter sucré pour 3'] as $example)
                                <button type="button" class="chip-example" onclick="document.getElementById('question').value = this.textContent">{{ $example }}</button>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3" id="ansahni-submit">
                            <i class="fa fa-magic me-2"></i>Ansahni, propose-moi un menu
                        </button>
                        <p class="small text-muted-soft mt-3 mb-0">
                            Les suggestions sont générées par une IA (Gemini). Vérifiez les allergènes sur la fiche de chaque plat.
                        </p>
                    </form>
                </div>

                <div class="col-lg-7">
                    @if ($suggestion)
                        <div class="form-card">
                            <p class="small text-muted-soft mb-2">Vous : « {{ $suggestion['question'] }} »</p>
                            <div class="ansahni-bubble mb-4">{{ $suggestion['message'] }}</div>

                            @if (count($suggestion['lines']) > 0)
                                @foreach ($suggestion['lines'] as $line)
                                    <div class="cart-line px-0">
                                        <img src="{{ $line['image_url'] }}" alt="{{ $line['name'] }}" class="cart-thumb">
                                        <div class="flex-grow-1">
                                            <a href="{{ route('dish.show', $line['dish_id']) }}" class="cart-name">{{ $line['name'] }}</a>
                                            <div class="small text-muted-soft">{{ $line['category'] }} · {{ number_format($line['price'], 2, ',', ' ') }} DT × {{ $line['quantity'] }}</div>
                                        </div>
                                        <span class="price">{{ number_format($line['subtotal'], 2, ',', ' ') }} DT</span>
                                    </div>
                                @endforeach

                                <div class="d-flex justify-content-between align-items-baseline mt-4 mb-3">
                                    <span class="h5 mb-0">Total du menu</span>
                                    <span class="price price-lg">{{ number_format($suggestion['total'], 2, ',', ' ') }} DT</span>
                                </div>

                                {{-- le budget est vérifié par Laravel, pas par l'IA --}}
                                @if (($suggestion['budget'] ?? 0) > 0)
                                    @if ($suggestion['over_budget'])
                                        <x-alert type="warning">
                                            <i class="fa fa-exclamation-triangle me-2"></i>Ce menu dépasse votre budget de
                                            {{ number_format($suggestion['total'] - $suggestion['budget'], 2, ',', ' ') }} DT :
                                            retirez un plat dans le panier, ou relancez Ansahni.
                                        </x-alert>
                                    @else
                                        <p class="small text-success mb-4">
                                            <i class="fa fa-check-circle me-1"></i>Dans votre budget de {{ number_format($suggestion['budget'], 2, ',', ' ') }} DT
                                            (vérifié par Dokkena).
                                        </p>
                                    @endif
                                @endif

                                <form method="POST" action="{{ route('ansahni.cart') }}">
                                    @csrf
                                    @foreach ($suggestion['lines'] as $line)
                                        <input type="hidden" name="items[{{ $line['dish_id'] }}]" value="{{ $line['quantity'] }}">
                                    @endforeach
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        <i class="fa fa-shopping-basket me-2"></i>Tout ajouter au panier
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="ansahni-empty">
                            <i class="fa fa-utensils fa-2x mb-3"></i>
                            <p class="mb-0">Votre menu apparaîtra ici.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    {{-- pendant que Gemini répond (quelques secondes) : on le montre et on évite les doubles clics --}}
    <script>
        document.getElementById('ansahni-form').addEventListener('submit', () => {
            const button = document.getElementById('ansahni-submit');
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Ansahni réfléchit…';
        });
    </script>
@endsection
