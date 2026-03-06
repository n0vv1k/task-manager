<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_projects(): void
    {
        $this->getJson('/api/projects')->assertStatus(401);
    }

    public function test_user_can_create_project(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/projects', [
                'name' => 'My Project',
                'description' => 'Test',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.name', 'My Project');
    }

    public function test_user_sees_only_own_projects(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Project::factory()->count(2)->create(['user_id' => $user1->id]);
        Project::factory()->count(3)->create(['user_id' => $user2->id]);

        $token = $user1->createToken('api')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/projects')
            ->assertOk();

        $this->assertCount(2, $res->json('data'));
    }

    public function test_user_cannot_view_other_users_project(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $project = Project::factory()->create(['user_id' => $user2->id]);
        $token = $user1->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/projects/' . $project->id)
            ->assertStatus(403);
    }

    public function test_validation_works_on_project_store(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/projects', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }
}
