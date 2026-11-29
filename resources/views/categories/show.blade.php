@extends('layouts.app')

@section('title', $category->name)

@section('content')
    @include('partials.page-header', [
        'title' => $category->name,
        'subtitle' => $category->description,
    ])

    <section class="container-xxl py-5">
        <div class="container">
            @include('partials.category-filter', ['current' => $category])

            <div class="row g-4">
                @forelse ($dishes as $dish)
                    <div class="col-lg-4 col-md-6 wow fadeInUp">
                        @include('partials.dish-card', ['dish' => $dish])
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center">Aucun plat dans cette catégorie pour le moment.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $dishes->links() }}
            </div>
        </div>
    </section>
@endsection
