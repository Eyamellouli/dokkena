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
#[Description("Donne la fiche complète d'un plat de Dokkena (description, prix, allergènes, stock) avec sa note moyenne et ses derniers avis.")]
class GetDishTool extends Tool
{
    public function handle(Request $request): Response|ResponseFactory
    {
        $data = $request->validate([
            'dish_id' => ['required', 'integer', 'min:1'],
        ], [
            'dish_id.required' => 'Le numéro du plat est obligatoire.',
            'dish_id.integer' => 'Le numéro du plat doit être un nombre entier.',
        ]);

        $dish = Dish::with(['category', 'reviews' => fn ($query) => $query->with('user')->latest()])
            ->find($data['dish_id']);

        if (! $dish) {
            return Response::error("Aucun plat ne porte le numéro {$data['dish_id']}. Utilisez search-dishes-tool pour trouver les numéros.");
        }

        return Response::structured([
            'id' => $dish->id,
            'name' => $dish->name,
            'category' => $dish->category->name,
            'description' => $dish->description,
            'price_dt' => (float) $dish->price,
            'spicy' => $dish->is_spicy,
            'allergens' => $dish->allergens ?? 'aucun',
            'stock' => $dish->stock,
            'available' => $dish->stock > 0,
            'average_rating' => $dish->reviews->isEmpty() ? null : round($dish->reviews->avg('rating'), 1),
            'reviews_count' => $dish->reviews->count(),
            'latest_reviews' => $dish->reviews->take(3)->map(fn ($review) => [
                'author' => $review->user?->name,
                'rating' => $review->rating,
                'comment' => $review->comment,
            ])->values()->all(),
            'url' => route('dish.show', $dish),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'dish_id' => $schema->integer()->min(1)->description('Numéro (id) du plat, donné par search-dishes-tool')->required(),
        ];
    }
}
