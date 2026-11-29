@extends('layouts.admin')

@section('title', 'Nouveau plat')

@section('content')
    <div class="card" style="max-width: 900px;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.dish.store') }}" enctype="multipart/form-data">
                @csrf

                @include('admin.dishes.form')

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('admin.dish.index') }}" class="btn btn-light">Annuler</a>
            </form>
        </div>
    </div>
@endsection
