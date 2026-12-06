{{--
    Barre de recherche des listes de l'espace gestion (formulaire GET : ?q=...).
    Paramètres : $placeholder, $results (le paginateur), $keep (champs à garder, ex. ['status' => ...])
--}}
@php($search = request('q'))
<form method="GET" class="admin-search mb-3" role="search" id="admin-search">
    @foreach ($keep ?? [] as $name => $value)
        @if ($value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endif
    @endforeach
    <div class="input-group">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ $search }}" class="form-control" id="admin-search-input" autocomplete="off" placeholder="{{ $placeholder }}" aria-label="Rechercher">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        @if ($search)
            <a href="{{ url()->current() . (array_filter($keep ?? []) ? '?' . http_build_query(array_filter($keep)) : '') }}" class="btn btn-light">Effacer</a>
        @endif
    </div>
    @if ($search)
        <p class="small text-secondary mt-2 mb-0">
            {{ $results->total() }} résultat(s) pour « <strong>{{ $search }}</strong> »
        </p>
    @endif
</form>

{{-- recherche « en direct » : la liste se filtre seule quand on s'arrête de taper (0,5 s) --}}
<script>
    (() => {
        const input = document.getElementById('admin-search-input');
        let timer;

        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => document.getElementById('admin-search').submit(), 500);
        });

        // après le rechargement, on remet le curseur à la fin du texte pour continuer à écrire
        if (input.value) {
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
        }
    })();
</script>
