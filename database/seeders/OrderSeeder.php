<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Deux commandes de démonstration pour la cliente Yasmine :
 * une ancienne déjà terminée, et une nouvelle à traiter par le gérant.
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@dokkena.test')->first();

        $orders = [
            // [mode, adresse, statut, il y a combien de jours, [nom du plat => quantité]]
            ['delivery', '12 rue de Marseille, Tunis', 'completed', 3, ["Couscous à l'agneau" => 2, 'Citronnade maison' => 2]],
            ['pickup', null, 'received', 0, ["Brik à l'œuf" => 3, 'Makroudh (4 pièces)' => 1]],
        ];

        foreach ($orders as [$mode, $address, $status, $daysAgo, $items]) {
            $dishes = Dish::whereIn('name', array_keys($items))->get();

            $order = $client->orders()->make(['mode' => $mode, 'address' => $address, 'phone' => '22 123 456']);
            $order->status = $status;
            $order->total = $dishes->sum(fn (Dish $dish) => $dish->price * $items[$dish->name]);
            $order->created_at = now()->subDays($daysAgo);
            $order->save();

            foreach ($dishes as $dish) {
                $order->items()->create([
                    'dish_id' => $dish->id,
                    'dish_name' => $dish->name,
                    'unit_price' => $dish->price,
                    'quantity' => $items[$dish->name],
                ]);
            }
        }
    }
}
