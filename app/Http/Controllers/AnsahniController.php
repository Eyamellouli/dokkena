<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AnsahniAgent;
use App\Http\Requests\AddMenuToCartRequest;
use App\Http\Requests\AskAnsahniRequest;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Throwable;

class AnsahniController extends Controller
{
    public function index(Request $request)
    {
        // la dernière suggestion est transmise par la session (Post / Redirect / Get)
        return view('ansahni.index', [
            'suggestion' => $request->session()->get('ansahni'),
        ]);
    }

    #[Middleware('throttle:5,1')] // 5 demandes par minute : protège le quota de l'API
    public function ask(AskAnsahniRequest $request)
    {
        $dishes = Dish::with('category')->where('stock', '>', 0)->orderBy('category_id')->get();

        try {
            $response = (new AnsahniAgent($dishes))->prompt($request->validated('question'));
        } catch (Throwable $e) {
            report($e); // détail technique dans storage/logs/laravel.log

            return back()->withInput()
                ->with('error', 'Ansahni est indisponible pour le moment (clé API absente ou quota atteint). Réessayez dans un instant.');
        }

        // On ne fait pas confiance à l'IA : chaque plat est revérifié en base, le total est calculé ici
        $lines = collect($response['items'] ?? [])
            ->filter(fn ($item) => $dishes->contains('id', $item['dish_id'] ?? null))
            ->map(function ($item) use ($dishes) {
                $dish = $dishes->firstWhere('id', $item['dish_id']);
                $quantity = min(max(1, (int) $item['quantity']), $dish->stock);

                return [
                    'dish_id' => $dish->id,
                    'name' => $dish->name,
                    'category' => $dish->category->name,
                    'image_url' => $dish->image_url,
                    'price' => (float) $dish->price,
                    'quantity' => $quantity,
                    'subtotal' => $dish->price * $quantity,
                ];
            })
            ->values();

        return to_route('ansahni.index')->withInput()->with('ansahni', [
            'question' => $request->validated('question'),
            'message' => $response['message'] ?? '',
            'lines' => $lines->all(),
            'total' => $lines->sum('subtotal'),
        ]);
    }

    // « Tout ajouter au panier » : même tableau [id => quantité] que CartController
    public function addToCart(AddMenuToCartRequest $request)
    {
        $cart = $request->session()->get('cart', []);
        $dishes = Dish::whereIn('id', array_keys($request->validated('items')))->where('stock', '>', 0)->pluck('id');

        foreach ($request->validated('items') as $dishId => $quantity) {
            if ($dishes->contains($dishId)) {
                $cart[$dishId] = ($cart[$dishId] ?? 0) + $quantity;
            }
        }

        $request->session()->put('cart', $cart);

        return to_route('cart.index')->with('success', 'Le menu d\'Ansahni a été ajouté à votre panier.');
    }
}
