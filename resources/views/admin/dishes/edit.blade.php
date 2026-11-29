@extends('layouts.admin')

@section('title', 'Modifier le plat')

@section('content')
    <div class="card" style="max-width: 900px;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.dish.update', $dish) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.dishes.form')

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.dish.index') }}" class="btn btn-light">Annuler</a>
            </form>
        </div>
    </div>
@endsection
