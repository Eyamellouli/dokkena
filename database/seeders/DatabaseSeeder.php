<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * php artisan migrate:fresh --seed recrée la base de démonstration.
     */
    public function run(): void
    {
        // Les catégories d'abord : les plats en dépendent (clé étrangère)
        $this->call([
            CategorySeeder::class,
            DishSeeder::class,
        ]);
    }
}
