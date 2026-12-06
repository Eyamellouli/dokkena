<?php

namespace App\Ai\Agents;

use App\Models\Dish;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Collection;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Attributes\UseCheapestModel;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

/**
 * Ansahni (« conseille-moi ») : propose un menu à partir des plats réellement disponibles.
 * Réponse structurée (JSON) : l'application vérifie ensuite chaque plat et calcule le total elle-même.
 */
#[Provider(Lab::Gemini)]
#[UseCheapestModel] // modèle le plus léger : suffisant ici et compris dans l'offre gratuite
#[Timeout(30)]
class AnsahniAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * @param  Collection<int, Dish>  $dishes  plats en stock, catégorie chargée
     */
    public function __construct(private Collection $dishes)
    {
    }

    /**
     * Consignes de l'assistante : rôle, règles et carte du jour.
     */
    public function instructions(): Stringable|string
    {
        $menu = $this->dishes->map(fn (Dish $dish) => sprintf(
            '#%d | %s | %s | %s DT | piquant : %s | allergènes : %s',
            $dish->id,
            $dish->name,
            $dish->category->name,
            $dish->price,
            $dish->is_spicy ? 'oui' : 'non',
            $dish->allergens ?? 'aucun',
        ))->implode("\n");

        return <<<PROMPT
        Tu es Ansahni (« conseille-moi » en tunisien), l'assistante du restaurant tunisien Dokkena.
        Le client décrit son besoin (nombre de personnes, budget en dinars, goûts, allergies, envie de piquant ou non).
        Tu composes un menu en choisissant UNIQUEMENT des plats de la carte ci-dessous, par leur numéro (#).

        Règles :
        - N'invente jamais de plat et n'utilise que les numéros de la carte.
        - Si le client donne un budget, la somme (prix × quantité) de tous les plats ne doit JAMAIS le dépasser.
          Fais l'addition avant de répondre ; en cas de doute, choisis moins de plats ou des plats moins chers.
        - Adapte les quantités au nombre de personnes : en général une portion par personne pour les soupes et les plats.
        - Respecte les allergies et les refus (par exemple « pas de piquant » : aucun plat piquant).
        - Propose un repas équilibré quand c'est possible : entrée ou soupe, plat, dessert ou boisson.
        - Si la demande ne concerne pas un repas chez Dokkena, réponds poliment avec un message et une liste de plats vide.
        - Le message est en français, chaleureux, en 2 ou 3 phrases maximum, sans répéter les prix.

        Carte du jour (plats disponibles) :
        {$menu}
        PROMPT;
    }

    /**
     * Forme exacte de la réponse attendue.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'message' => $schema->string()
                ->description('Conseil court pour le client, en français')
                ->required(),
            'budget' => $schema->number()->min(0)
                ->description('Budget total en dinars donné par le client, ou 0 s\'il n\'en donne pas')
                ->required(),
            'items' => $schema->array()
                ->items($schema->object([
                    'dish_id' => $schema->integer()->description('Numéro # du plat sur la carte')->required(),
                    'quantity' => $schema->integer()->min(1)->required(),
                ]))
                ->required(),
        ];
    }
}
