<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Description('Prépare une demande de menu Dokkena pour un groupe, avec un budget et des préférences.')]
class PlanMealPrompt extends Prompt
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'people' => ['required', 'integer', 'min:1', 'max:20'],
            'budget' => ['nullable', 'numeric', 'min:1'],
            'preferences' => ['nullable', 'string', 'max:200'],
        ], [
            'people.required' => 'Le nombre de personnes est obligatoire.',
            'people.integer' => 'Le nombre de personnes doit être un nombre entier.',
            'people.max' => 'Le menu est prévu pour 20 personnes au maximum.',
        ]);

        $budget = isset($data['budget']) ? "un budget de {$data['budget']} DT" : 'pas de budget précis';
        $preferences = $data['preferences'] ?? 'aucune';

        return Response::text(
            "Compose un menu Dokkena pour {$data['people']} personne(s), avec {$budget}. Préférences : {$preferences}.\n"
            ."Utilise search-dishes-tool pour ne proposer que des plats disponibles, vérifie les allergènes avec get-dish-tool, "
            ."puis donne la liste des plats avec les quantités, le prix de chaque ligne et le total en DT."
        );
    }

    public function arguments(): array
    {
        return [
            new Argument('people', 'Nombre de personnes', required: true),
            new Argument('budget', 'Budget total en dinars (DT)'),
            new Argument('preferences', 'Préférences : sans piquant, allergies, végétarien…'),
        ];
    }
}
