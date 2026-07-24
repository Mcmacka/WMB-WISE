<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_project(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/projects', [
            'title' => ['en' => 'New Project', 'sw' => 'Mradi Mpya'],
            'description' => ['en' => 'Project description', 'sw' => 'Maelezo ya mradi'],
            'client' => 'Client Inc',
            'location' => 'Dar es Salaam',
            'category' => 'construction',
            'status' => 'completed',
            'is_featured' => '1',
        ]);

        $response->assertRedirect('/admin/projects');
        $this->assertDatabaseHas('projects', [
            'category' => 'construction',
            'status' => 'completed',
        ]);
    }
}
