<?php

namespace Tests\Feature;

use App\Ai\Agents\AnsahniAgent;
use App\Models\Dish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Ansahni : l'IA est simulée (AnsahniAgent::fake), aucun appel à Gemini (php artisan test).
 */
class AnsahniTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    /** Une réponse de l'IA : [nom du plat => quantité] */
    private function answer(float $budget, array $items): array
    {
        return [
            'message' => 'Voici une proposition.',
            'budget' => $budget,
            'items' => collect($items)->map(fn ($quantity, $name) => [
                'dish_id' => Dish::where('name', $name)->value('id'),
                'quantity' => $quantity,
            ])->values()->all(),
        ];
    }

    public function test_menu_over_budget_is_asked_again(): void
    {
        AnsahniAgent::fake([
            // 1re réponse : 16 + 24 + 6 = 46 DT pour un budget de 40 DT
            $this->answer(40, ["Brik à l'œuf" => 4, 'Chorba frik' => 3, 'Makroudh (4 pièces)' => 1]),
            // 2e réponse après la remarque de Laravel : 16 + 16 = 32 DT
            $this->answer(40, ["Brik à l'œuf" => 4, 'Chorba frik' => 2]),
        ]);

        $this->post('/ansahni', ['question' => '4 personnes, budget 40 DT'])->assertRedirect(route('ansahni.index'));

        AnsahniAgent::assertPromptedTimes(2);
        $this->assertEquals(32, session('ansahni.total'));
        $this->assertFalse(session('ansahni.over_budget'));
    }

    public function test_warning_when_still_over_budget(): void
    {
        $tooExpensive = $this->answer(40, ["Couscous à l'agneau" => 2]); // 56 DT
        AnsahniAgent::fake([$tooExpensive, $tooExpensive]);

        $this->post('/ansahni', ['question' => '2 personnes, budget 40 DT']);

        $this->assertEquals(56, session('ansahni.total'));
        $this->assertTrue(session('ansahni.over_budget'));
    }

    public function test_no_budget_means_a_single_question(): void
    {
        AnsahniAgent::fake([$this->answer(0, ["Couscous à l'agneau" => 2])]);

        $this->post('/ansahni', ['question' => 'Un couscous pour deux']);

        AnsahniAgent::assertPromptedTimes(1);
        $this->assertFalse(session('ansahni.over_budget'));
    }
}
