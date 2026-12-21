<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class sommeTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_addition_deux_nombre(): void
    {
        $response = $this->get('/somme/3/5');

        $response->assertStatus(200);
        $response->assertSee(3);
        $response->assertSee(5);
        $response->assertViewHas('somme',8);
    }
}
