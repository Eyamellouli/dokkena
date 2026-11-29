{{-- Champs communs aux formulaires create et edit ($dish n'existe qu'en modification) --}}
@if ($errors->any())
    <x-alert type="danger">Le formulaire contient des erreurs : vérifiez les champs en rouge.</x-alert>
@endif

<div class="row">
    <div class="col-md-8">
        <x-form.input name="name" label="Nom du plat" :value="$dish->name ?? ''" />
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">— Choisir —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $dish->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <x-form.input name="price" label="Prix (DT)" type="number" step="0.01" min="0" :value="$dish->price ?? ''" />
    </div>
    <div class="col-md-4">
        <x-form.input name="stock" label="Stock" type="number" min="0" :value="$dish->stock ?? 0" />
    </div>
    <div class="col-md-4">
        <x-form.input name="allergens" label="Allergènes (facultatif)" placeholder="gluten, œuf…" :value="$dish->allergens ?? ''" />
    </div>
</div>

<x-form.textarea name="description" label="Description (facultative)" :value="$dish->description ?? ''" />

<div class="form-check mb-4">
    {{-- case décochée : le champ caché envoie 0 --}}
    <input type="hidden" name="is_spicy" value="0">
    <input type="checkbox" class="form-check-input" id="is_spicy" name="is_spicy" value="1"
        @checked(old('is_spicy', $dish->is_spicy ?? false))>
    <label for="is_spicy" class="form-check-label">Plat piquant</label>
</div>
