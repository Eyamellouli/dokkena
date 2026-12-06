<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Valider le panier : il faut être connecté.
 * Un visiteur est envoyé vers la connexion, puis ramené ici (redirection « intended »).
 */
#[Middleware('auth')]
class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return to_route('cart.index')->with('error', 'Votre panier est vide.');
        }

        // comme dans le panier : les prix sont relus en base
        $dishes = Dish::whereIn('id', array_keys($cart))->get();
        $lines = $dishes->map(fn (Dish $dish) => [
            'dish' => $dish,
            'quantity' => $cart[$dish->id],
            'subtotal' => $dish->price * $cart[$dish->id],
        ]);
        $total = $lines->sum('subtotal');

        return view('checkout.create', compact('lines', 'total'));
    }

    #[Middleware('throttle:5,1')] // 5 commandes par minute au maximum
    public function store(StoreOrderRequest $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return to_route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $data = $request->validated();
        // on ne garde que l'information utile au mode choisi
        if ($data['mode'] !== 'delivery') {
            $data['address'] = null;
        }
        if ($data['mode'] !== 'dine_in') {
            $data['table_number'] = null;
        }

        // tout ou rien : si un plat manque, aucune ligne n'est enregistrée et aucun stock ne bouge
        $order = DB::transaction(function () use ($request, $cart, $data) {
            // lockForUpdate : deux clients ne peuvent pas acheter le dernier plat en même temps
            $dishes = Dish::whereIn('id', array_keys($cart))->lockForUpdate()->get();

            foreach ($dishes as $dish) {
                if ($dish->stock < $cart[$dish->id]) {
                    throw ValidationException::withMessages([
                        'cart' => "Il ne reste que {$dish->stock} « {$dish->name} ». Modifiez votre panier.",
                    ]);
                }
            }

            // le client vient de l'utilisateur connecté, le total est calculé ici
            $order = $request->user()->orders()->make($data);
            $order->status = 'received';
            $order->total = $dishes->sum(fn (Dish $dish) => $dish->price * $cart[$dish->id]);
            $order->save();

            foreach ($dishes as $dish) {
                $order->items()->create([
                    'dish_id' => $dish->id,
                    'dish_name' => $dish->name,
                    'unit_price' => $dish->price,
                    'quantity' => $cart[$dish->id],
                ]);

                $dish->decrement('stock', $cart[$dish->id]);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return to_route('order.show', $order)
            ->with('success', "Merci ! Votre commande n° {$order->id} est bien reçue.");
    }
}
