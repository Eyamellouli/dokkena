<?php

namespace App\Mcp\Resources;

use App\Models\Category;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Attributes\Uri;
use Laravel\Mcp\Server\Resource;

#[Uri('dokkena://menu')]
#[MimeType('text/markdown')]
#[Description('La carte complète de Dokkena, classée par catégorie, avec prix et disponibilité.')]
class MenuResource extends Resource
{
    public function handle(Request $request): Response
    {
        $categories = Category::with(['dishes' => fn ($query) => $query->orderBy('price')])
            ->orderBy('id')
            ->get();

        $lines = ['# Carte de Dokkena', ''];

        foreach ($categories as $category) {
            $lines[] = "## {$category->name}";

            foreach ($category->dishes as $dish) {
                $price = number_format((float) $dish->price, 2, ',', ' ');
                $spicy = $dish->is_spicy ? ' · piquant' : '';
                $status = $dish->stock > 0 ? '' : ' · **épuisé**';
                $lines[] = "- #{$dish->id} {$dish->name} : {$price} DT{$spicy}{$status}";
            }

            $lines[] = '';
        }

        return Response::text(implode("\n", $lines));
    }
}
