<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_formulaire_somme_affiche_correctement(): void
    {
        $response = $this->get('/somme');

        $response->assertStatus(200);
        $response->assertSee('Valeur de X');
        $response->assertSee('Valeur de Y');
    }

    public function test_calculer_somme_de_deux_nombres(): void
    {
        $response = $this->post('/somme', [
            'x' => 3,
            'y' => 5,
        ]);

        $response->assertStatus(200);
        $response->assertSee('8');
        $response->assertViewHas('somme', 8);
    }
}