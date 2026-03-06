<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectPageController extends Controller
{
    public function index()
    {
        // временно показываем user_id=1 (потом сделаем auth)
        $projects = Project::query()
            ->where('user_id', 1)
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        abort_unless($project->user_id === 1, 404);

        $project->load([
            'boards' => fn($q) => $q->orderBy('position')->with([
                'tasks' => fn($t) => $t->orderBy('position')
            ])
        ]);

        return view('projects.show', compact('project'));
    }
}
