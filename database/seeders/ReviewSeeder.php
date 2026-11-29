<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Dish;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    // Quelques avis et messages pour la démonstration (client et support)
    public function run(): void
    {
        $client = User::where('email', 'client@dokkena.test')->first();
        $manager = User::where('email', 'manager@dokkena.test')->first();

        $reviews = [
            ["Couscous à l'agneau", $client, 5, 'Comme chez ma grand-mère à Nabeul. La semoule est parfaite.'],
            ['Brik à l\'œuf', $client, 4, 'Bien croustillante, l\'œuf coule comme il faut.'],
            ['Lablabi', $manager, 5, 'Le meilleur lablabi de la ville, avec beaucoup de cumin.'],
            ['Ojja merguez', $client, 3, 'Très bon mais un peu trop piquant pour moi.'],
        ];

        foreach ($reviews as [$dishName, $author, $rating, $comment]) {
            $author->reviews()->create([
                'dish_id' => Dish::where('name', $dishName)->value('id'),
                'rating' => $rating,
                'comment' => $comment,
            ]);
        }

        ContactMessage::create([
            'name' => 'Karim B.',
            'email' => 'karim@example.tn',
            'subject' => 'Commande pour un mariage',
            'message' => "Bonjour,\nPouvez-vous préparer 200 makroudh pour samedi prochain ?",
        ]);
        ContactMessage::create([
            'name' => 'Leila M.',
            'email' => 'leila@example.tn',
            'subject' => 'Allergie au gluten',
            'message' => 'Avez-vous des plats sans gluten ?',
        ]);
    }
}
