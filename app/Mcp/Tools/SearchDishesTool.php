<?php

namespace App\Mcp\Tools;

use App\Models\Dish;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Cherche des plats sur la carte de Dokkena : par mot-clé, catégorie, prix maximum, sans piquant ou sans un allergène. Renvoie au plus 20 plats.')]
class SearchDishesTool extends Tool
{
    public function handle(Request $request): ResponseFactory
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'not_spicy' => ['nullable', 'boolean'],
            'without_allergen' => ['nullable', 'string', 'max:50'],
            'available_only' => ['nullable', 'boolean'],
        ], [
            'max_price.numeric' => 'Le prix maximum doit être un nombre.',
            'max_price.min' => 'Le prix maximum ne peut pas être négatif.',
            'search.max' => 'Le mot-clé ne doit pas dépasser 100 caractères.',
        ]);

        $dishes = Dish::with('category')
            ->when($data['search'] ?? null, fn ($query, $search) => $query->where(
                fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")
            ))
            ->when($data['category'] ?? null, fn ($query, $category) => $query->whereRelation('category', 'name', 'like', "%{$category}%"))
            ->when(isset($data['max_price']), fn ($query) => $query->where('price', '<=', $data['max_price']))
            ->when($data['not_spicy'] ?? false, fn ($query) => $query->where('is_spicy', false))
            ->when($data['without_allergen'] ?? null, fn ($query, $allergen) => $query->where(
                fn ($q) => $q->whereNull('allergens')->orWhere('allergens', 'not like', "%{$allergen}%")
            ))
            ->when($data['available_only'] ?? true, fn ($query) => $query->where('stock', '>', 0))
            ->orderBy('category_id')
            ->orderBy('price')
            ->limit(20)
            ->get();

        return Response::structured([
            'count' => $dishes->count(),
            'dishes' => $dishes->map(fn (Dish $dish) => [
                'id' => $dish->id,
                'name' => $dish->name,
                'category' => $dish->category->name,
                'price_dt' => (float) $dish->price,
                'spicy' => $dish->is_spicy,
                'allergens' => $dish->allergens ?? 'aucun',
                'available' => $dish->stock > 0,
                'url' => route('dish.show', $dish),
            ])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'search' => $schema->string()->description('Mot-clé dans le nom ou la description, par exemple « couscous »'),
            'category' => $schema->string()->description('Nom de catégorie : Entrées, Soupes, Couscous, Plats mijotés, Pâtes, Pâtisseries, Boissons'),
            'max_price' => $schema->number()->min(0)->description('Prix maximum en dinars (DT)'),
            'not_spicy' => $schema->boolean()->description('true pour exclure les plats piquants'),
            'without_allergen' => $schema->string()->description('Allergène à éviter, par exemple « poisson » ou « gluten »'),
            'available_only' => $schema->boolean()->description('true (par défaut) pour ne garder que les plats en stock'),
        ];
    }
}
