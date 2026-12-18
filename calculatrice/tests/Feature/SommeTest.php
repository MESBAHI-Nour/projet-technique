<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_calculer_somme_de_deux_nombres(): void
    {
        $response = $this->get('/somme/3/5');

        $response->assertStatus(200);

        $response->assertSee('3');
        $response->assertSee('5');
        $response->assertSee('8');
        $response->assertViewHas('somme', 8);
    }
}