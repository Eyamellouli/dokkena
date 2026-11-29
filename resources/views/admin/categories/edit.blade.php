@extends('layouts.admin')

@section('title', 'Modifier la catégorie')

@section('content')
    <div class="card" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.category.update', $category) }}">
                @csrf
                @method('PUT')

                <x-form.input name="name" label="Nom" :value="$category->name" />
                <x-form.textarea name="description" label="Description (facultative)" rows="3" :value="$category->description" />

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.category.index') }}" class="btn btn-light">Annuler</a>
            </form>
        </div>
    </div>
@endsection
