<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * La page d'accueil s'affiche avec les plats de démonstration.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Storage::fake('public');
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}