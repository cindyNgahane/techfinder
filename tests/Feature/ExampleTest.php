<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_competence_list(): void
    {
        $response = $this->get("api/competence");

        $response->assertStatus(200);
    }
}
