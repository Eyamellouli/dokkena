<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class ReviewController extends Controller
{
    // Modération : tous les avis, du plus récent au plus ancien
    public function index()
    {
        $reviews = Review::with(['user', 'dish'])->latest('id')->paginate(15);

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
