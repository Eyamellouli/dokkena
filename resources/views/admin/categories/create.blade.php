@extends('layouts.admin')

@section('title', 'Nouvelle catégorie')

@section('content')
    <div class="card" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.category.store') }}">
                @csrf

                <x-form.input name="name" label="Nom" />
                <x-form.textarea name="description" label="Description (facultative)" rows="3" />

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.category.index') }}" class="btn btn-light">Annuler</a>
            </form>
        </div>
    </div>
@endsection
