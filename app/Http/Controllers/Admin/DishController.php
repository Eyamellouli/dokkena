<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Support\Facades\Storage;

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

    public function store(StoreDishRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // nom unique choisi par Laravel, ex. dishes/aZ3x….jpg
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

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

    public function update(UpdateDishRequest $request, Dish $dish)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // nouvelle photo : on supprime l'ancienne avant d'enregistrer la nouvelle
            if ($dish->image) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }
        // sans nouvelle photo, on ne touche pas à image : l'ancienne est conservée

        $dish->update($data);

        return to_route('admin.dish.index')
            ->with('success', 'Plat modifié.');
    }

    public function destroy(Dish $dish)
    {
        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }

        $dish->delete();

        return to_route('admin.dish.index')
            ->with('success', 'Plat supprimé.');
    }
}
