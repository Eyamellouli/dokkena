<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\PlanMealPrompt;
use App\Mcp\Resources\MenuResource;
use App\Mcp\Tools\GetDishTool;
use App\Mcp\Tools\SearchDishesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

/**
 * Serveur MCP de Dokkena (bonus MCP).
 *
 * Il permet à un assistant IA (Claude Desktop, MCP Inspector…) de consulter
 * la carte du restaurant. Il est en lecture seule : aucun outil ne modifie la base.
 */
#[Name('Dokkena')]
#[Version('1.0.0')]
#[Instructions("Serveur de Dokkena, restaurant de cuisine tunisienne traditionnelle. Utilisez search-dishes-tool pour chercher des plats (prix, catégorie, piquant, allergènes), get-dish-tool pour le détail et les avis d'un plat, et la ressource dokkena://menu pour la carte complète. Les prix sont en dinars tunisiens (DT). Répondez en français.")]
class DokkenaServer extends Server
{
    protected array $tools = [
        SearchDishesTool::class,
        GetDishTool::class,
    ];

    protected array $resources = [
        MenuResource::class,
    ];

    protected array $prompts = [
        PlanMealPrompt::class,
    ];
}
