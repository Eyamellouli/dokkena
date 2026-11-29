<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index()
    {
        // with('category') : évite le problème N + 1 dans la liste
        $dishes = Dish::with('category')->latest('id')->paginate(10);

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.dishes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Dish::create($data);

        return to_route('admin.dish.index')
            ->with('success', 'Plat ajouté.');
    }

    public function show(Dish $dish)
    {
        return view('admin.dishes.show', compact('dish'));
    }

    public function edit(Dish $dish)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.dishes.edit', compact('dish', 'categories'));
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $request->validate($this->rules());

        $dish->update($data);

        return to_route('admin.dish.index')
            ->with('success', 'Plat modifié.');
    }

    public function destroy(Dish $dish)
    {
        $dish->delete();

        return to_route('admin.dish.index')
            ->with('success', 'Plat supprimé.');
    }

    /** Règles communes à store et update (l'envoi d'image arrive en partie 3). */
    private function rules(): array
    {
        return [
            'name' => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|max:1000',
            'allergens' => 'nullable|max:255',
            'is_spicy' => 'boolean',
        ];
    }
}
