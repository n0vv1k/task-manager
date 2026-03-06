<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $with = $request->boolean('with_boards') ? ['boards'] : [];
        $projects = Project::query()
            ->where('user_id', auth()->id())
            ->with($with)
            ->latest()
            ->paginate(10);

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            'user_id' => auth()->id(),
            ...$request->validated(),
        ]);

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Project $project)
    {
        $this->authorize('view', $project);

        if ($request->boolean('with_boards')) {
            $project->load([
                'boards' => function ($q) use ($request) {
                    $q->orderBy('position');

                    if ($request->boolean('with_tasks')) {
                        $q->with(['tasks' => fn($t) => $t->orderBy('position')]);
                    }
                }
            ]);
        }

        return new ProjectResource($project);
    }


    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return new ProjectResource($project);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->noContent();
    }
}
