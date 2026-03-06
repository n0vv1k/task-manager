<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\Board;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()
            ->count(2)
            ->create()
            ->each(function (User $user) {
                $projects = Project::factory()
                    ->count(2)
                    ->for($user)
                    ->create();

                $projects->each(function (Project $project) {
                    $boards = Board::factory()
                        ->count(3)
                        ->for($project)
                        ->create();

                    $boards->each(function (Board $board) {
                        Task::factory()
                            ->count(8)
                            ->for($board)
                            ->create();
                    });
                });
            });
    }
}
