<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Supprimer un avis : son auteur, ou un modérateur (permission review.moderate).
     * L'admin passe déjà grâce à Gate::before (AppServiceProvider).
     */
    public function delete(User $user, Review $review): bool
    {
        return $user->id === $review->user_id
            || $user->can('review.moderate');
    }
}
