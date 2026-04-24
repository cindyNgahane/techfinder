<?php

namespace Tests\Feature;

use App\Models\Competence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetenceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test listing all competencies
     */
    public function test_index_returns_all_competences()
    {
        Competence::factory()->count(3)->create();

        $response = $this->getJson('/api/competences');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /**
     * Test searching competencies
     */
    public function test_search_competences()
    {
        Competence::factory()->create(['label_comp' => 'PHP Development']);
        Competence::factory()->create(['label_comp' => 'JavaScript']);

        $response = $this->getJson('/api/competences/search?q=PHP');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonFragment(['label_comp' => 'PHP Development']);
    }

    /**
     * Test creating a competence
     */
    public function test_store_creates_competence()
    {
        $data = [
            'label_comp' => 'Laravel Framework',
            'description_comp' => 'A PHP framework for web artisans'
        ];

        $response = $this->postJson('/api/competences', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment($data);

        $this->assertDatabaseHas('competences', $data);
    }

    /**
     * Test showing a specific competence
     */
    public function test_show_returns_competence()
    {
        $competence = Competence::factory()->create();

        $response = $this->getJson("/api/competences/{$competence->code_comp}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['code_comp' => $competence->code_comp]);
    }

    /**
     * Test updating a competence
     */
    public function test_update_modifies_competence()
    {
        $competence = Competence::factory()->create();
        $updateData = ['label_comp' => 'Updated Label'];

        $response = $this->putJson("/api/competences/{$competence->code_comp}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonFragment($updateData);

        $this->assertDatabaseHas('competences', $updateData);
    }

    /**
     * Test deleting a competence
     */
    public function test_destroy_deletes_competence()
    {
        $competence = Competence::factory()->create();

        $response = $this->deleteJson("/api/competences/{$competence->code_comp}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('competences', ['code_comp' => $competence->code_comp]);
    }

    /**
     * Test validation for store
     */
    public function test_store_validates_required_fields()
    {
        $response = $this->postJson('/api/competences', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['label_comp']);
    }

    /**
     * Test validation for update
     */
    public function test_update_validates_fields()
    {
        $competence = Competence::factory()->create();

        $response = $this->putJson("/api/competences/{$competence->code_comp}", [
            'label_comp' => ''
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['label_comp']);
    }
}
