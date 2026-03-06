<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardTaskApiTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): string
    {
        return $user->createToken('api')->plainTextToken;
    }

    public function test_user_can_create_board_in_own_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/projects/{$project->id}/boards", [
                'name' => 'Todo',
                'position' => 1,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.name', 'Todo');
    }

    public function test_user_cannot_create_board_in_other_users_project(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $project = Project::factory()->create(['user_id' => $owner->id]);
        $token = $this->tokenFor($intruder);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/projects/{$project->id}/boards", [
                'name' => 'Hack',
                'position' => 1,
            ])
            ->assertStatus(403);
    }

    public function test_user_can_create_task_in_board_of_own_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        $board = Board::factory()->create(['project_id' => $project->id]);
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/boards/{$board->id}/tasks", [
                'title' => 'Implement tests',
                'description' => 'Add feature tests for API',
                'status' => 'todo',
                'position' => 1,
                'due_at' => '2026-02-20',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.title', 'Implement tests')
            ->assertJsonPath('data.board_id', $board->id);
    }

    public function test_user_cannot_view_task_from_other_users_project(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $project = Project::factory()->create(['user_id' => $owner->id]);
        $board = Board::factory()->create(['project_id' => $project->id]);
        $task = Task::factory()->create(['board_id' => $board->id]);

        $token = $this->tokenFor($intruder);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/tasks/{$task->id}")
            ->assertStatus(403);
    }

    public function test_validation_works_on_task_store(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        $board = Board::factory()->create(['project_id' => $project->id]);
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson("/api/boards/{$board->id}/tasks", [
                'title' => '',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }
}
