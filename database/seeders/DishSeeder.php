<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        // catégorie => liste de plats
        $menu = [
            'Entrées' => [
                ["Brik à l'œuf", 4, 40, 'brik-oeuf', "Feuille de malsouka croustillante, œuf coulant, thon, persil et câpres.", 'gluten, œuf, poisson', false],
                ['Salade méchouia', 9, 25, 'salade-mechouia', "Poivrons et tomates grillés au feu de bois, ail, huile d'olive, œuf dur et thon.", 'œuf, poisson', true],
            ],
            'Soupes' => [
                ['Lablabi', 7, 30, 'lablabi', "Pois chiches, pain rassis, cumin, harissa et un filet d'huile d'olive.", 'gluten', true],
                ['Chorba frik', 8, 20, 'chorba-frik', "Soupe de blé vert concassé à l'agneau, tomate et coriandre, servie avec un citron.", 'gluten, céleri', false],
            ],
            'Couscous' => [
                ["Couscous à l'agneau", 28, 15, 'couscous-agneau', "Semoule fine roulée à la main, agneau mijoté, pois chiches et légumes de saison.", 'gluten', false],
                ['Couscous au poisson', 32, 10, 'couscous-poisson', "Le couscous des villes côtières : mérou, sauce relevée à l'harissa, coing et potiron.", 'gluten, poisson', true],
            ],
            'Plats mijotés' => [
                ['Ojja merguez', 15, 20, 'ojja-merguez', "Œufs pochés dans une sauce tomate et poivrons, merguez maison et harissa.", 'œuf', true],
                ['Kammounia', 22, 0, 'kammounia', "Bœuf mijoté longuement au cumin et à l'ail, la recette de Sfax.", null, false],
            ],
            'Pâtes' => [

                ['Makrouna au poulet', 16, 25, 'makrouna-poulet', "Pâtes en sauce rouge, poulet fondant, ail et piment doux.", 'gluten', true],
            ],
            'Pâtisseries' => [
                ['Makroudh (4 pièces)', 6, 50, 'makroudh', "Losanges de semoule fourrés aux dattes, frits puis trempés dans le miel.", 'gluten', false],
            ],
            'Boissons' => [
                ['Citronnade maison', 4, 60, 'citronnade', "Citrons entiers mixés, sucre et eau de fleur d'oranger, servie bien fraîche.", null, false],
                ['Thé aux pignons', 6, 60, 'the-pignons', "Thé rouge à la menthe servi avec des pignons de pin grillés.", 'fruits à coque', false],
            ],
        ];

        // Les photos de démonstration sont copiées sur le disque public (storage/app/public/dishes),
        // comme celles envoyées depuis le back-office
        foreach ($menu as $categoryName => $dishes) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($dishes as [$name, $price, $stock, $image, $description, $allergens, $spicy]) {
                // on prend la photo .png si elle existe, sinon la .jpg
                $extension = file_exists(public_path("img/dishes/$image.png")) ? 'png' : 'jpg';
                $file = "dishes/$image.$extension";
                Storage::disk('public')->put($file, file_get_contents(public_path("img/$file")));

                $category->dishes()->create([
                    'name' => $name,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => $file,
                    'description' => $description,
                    'allergens' => $allergens,
                    'is_spicy' => $spicy,
                ]);
            }

        }
    }
}