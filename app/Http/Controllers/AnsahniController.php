<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AnsahniAgent;
use App\Http\Requests\AddMenuToCartRequest;
use App\Http\Requests\AskAnsahniRequest;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
        $question = $request->validated('question');

        try {
            $agent = new AnsahniAgent($dishes);
            $response = $agent->prompt($question);
            $lines = $this->checkedLines($response, $dishes);
            $budget = (float) ($response['budget'] ?? 0);

            // l'IA calcule mal : Laravel refait l'addition. Si le budget est dépassé,
            // on redemande UNE fois un menu moins cher, en donnant le chiffre exact.
            if ($budget > 0 && $lines->sum('subtotal') > $budget) {
                $response = $agent->prompt(
                    "{$question}\n\nAttention : ta proposition précédente coûtait {$lines->sum('subtotal')} DT, "
                    ."au-dessus du budget de {$budget} DT. Propose un autre menu dont le total ne dépasse pas {$budget} DT."
                );
                $lines = $this->checkedLines($response, $dishes);
            }
        } catch (Throwable $e) {
            report($e); // détail technique dans storage/logs/laravel.log

            return back()->withInput()
                ->with('error', 'Ansahni est indisponible pour le moment (clé API absente ou quota atteint). Réessayez dans un instant.');
        }

        $total = $lines->sum('subtotal');

        return to_route('ansahni.index')->withInput()->with('ansahni', [
            'question' => $question,
            'message' => $response['message'] ?? '',
            'lines' => $lines->all(),
            'total' => $total,
            'budget' => $budget,
            // vérifié par Laravel, pas par l'IA
            'over_budget' => $budget > 0 && $total > $budget,
        ]);
    }

    /**
     * On ne fait pas confiance à l'IA : chaque plat est revérifié en base,
     * la quantité est limitée au stock, et les sous-totaux sont calculés ici.
     */
    private function checkedLines($response, Collection $dishes): Collection
    {
        return collect($response['items'] ?? [])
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
