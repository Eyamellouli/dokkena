<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan migrate:fresh --seed recrée la base de démonstration.
     *
     * Pas de WithoutModelEvents ici : laravel-permission a besoin des
     * événements des modèles pour mettre à jour son cache des droits.
     */
    public function run(): void
    {
        // L'ordre compte : rôles avant comptes, catégories avant plats, plats et comptes avant avis et commandes
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            DishSeeder::class,
            ReviewSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
