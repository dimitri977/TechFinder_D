<?php

namespace Tests\Feature;

use App\Models\Competence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetenceTest extends TestCase
{
    use RefreshDatabase;
        /**
        * Set up the test environment.
        */
        protected function setUp(): void
        {
            parent::setUp();
            $this->seed(); // Seed the database before each test
        }

    /**
     * A basic feature test example.
     */
    public function testCompetenceList(): void
    {

        $response = $this->get('/api/competences');
        $response->assertStatus(200);
    }

    public function testCreateCompetence(): void
    {
        $data= Competence::factory()->make()->toArray();
        $response= $this->post('/api/competences', $data);
        $response->assertStatus(201);
    }

    public function testShowCompetence(): void
    {
        $competence= Competence::factory()->create();
        $response= $this->get("/api/competences/{$competence->code_comp}");
        $response->assertStatus(200);
    }

    public function testUpdateCompetence(): void
    {
        $competence= Competence::factory()->create();
        $data= Competence::factory()->make()->toArray();
        $response= $this->put("/api/competences/{$competence->code_comp}", $data);
        $response->assertStatus(200);
    }

    public function testDeleteCompetence(): void
    {
        $competence= Competence::factory()->create();
        $response= $this->delete("/api/competences/{$competence->code_comp}");
        $response->assertStatus(204);
    }
}
