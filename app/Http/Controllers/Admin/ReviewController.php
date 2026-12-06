<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class ReviewController extends Controller
{
    // Modération : tous les avis, du plus récent au plus ancien
    public function index(Request $request)
    {
        // recherche dans le commentaire, le nom du client ou le nom du plat
        $search = $request->query('q');

        $reviews = Review::with(['user', 'dish'])
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('comment', 'like', "%{$search}%")
                ->orWhereRelation('user', 'name', 'like', "%{$search}%")
                ->orWhereRelation('dish', 'name', 'like', "%{$search}%")))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    #[Authorize('delete', 'review')]
    public function destroy(Review $review)
    {
        $review->delete();

        return to_route('admin.review.index')
            ->with('success', 'Avis supprimé.');
    }
}
