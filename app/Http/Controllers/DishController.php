<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dish;

class DishController extends Controller
{
    public function index()
    {
        // La carte suit l'ordre des catégories (Entrées, Soupes, Couscous…)
        $dishes = Dish::with('category')->orderBy('category_id')->orderBy('name')->paginate(12);
        $categories = Category::orderBy('id')->get();

        return view('dishes.index', compact('dishes', 'categories'));
    }

    // Liaison de modèle : plat inconnu → 404 automatique
    public function show(Dish $dish)
    {
        // avis + auteurs en une seule fois (pas de N + 1)
        $dish->load(['category', 'reviews' => fn ($query) => $query->latest('id'), 'reviews.user']);

        return view('dishes.show', [
            'dish' => $dish,
            'averageRating' => round($dish->reviews->avg('rating') ?? 0, 1),
        ]);
    }
}
