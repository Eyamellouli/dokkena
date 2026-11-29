<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Dish;
use App\Models\Review;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth')]
class ReviewController extends Controller
{
    #[Middleware('throttle:10,1')] // 10 avis par minute au maximum
    public function store(StoreReviewRequest $request, Dish $dish)
    {
        $data = $request->validated();
        $data['dish_id'] = $dish->id;

        // l'auteur vient de l'utilisateur connecté, jamais du formulaire
        $request->user()->reviews()->create($data);

        return back()->with('success', 'Merci pour votre avis !');
    }

    // ReviewPolicy::delete() est vérifiée avant d'entrer dans la méthode (sinon 403)
    #[Authorize('delete', 'review')]
    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Avis supprimé.');
    }
}
