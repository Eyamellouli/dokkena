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
        return view('dishes.show', compact('dish'));
    }
}
