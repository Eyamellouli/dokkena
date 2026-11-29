<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Entrées' => 'Brik, salades et petites assiettes pour commencer.',
            'Soupes' => 'Chorba, lablabi : les soupes qui réchauffent.',
            'Couscous' => 'Le plat du vendredi, roulé à la main.',
            'Plats mijotés' => 'Ojja, kammounia et sauces longuement mijotées.',
            'Pâtes' => 'Makrouna et pâtes en sauce rouge.',
            'Pâtisseries' => 'Makroudh, baklawa et douceurs au miel.',
            'Boissons' => 'Citronnade, thé et boissons maison.',
        ];

        foreach ($categories as $name => $description) {
            Category::create([
                'name' => $name,
                'description' => $description,
            ]);
        }
    }
}
