<?php

namespace App\Http\Controllers\Api;

use App\Models\Board;
use App\Models\Project;
use App\Http\Controllers\Controller;
use App\Http\Resources\BoardResource;
use App\Http\Requests\Board\StoreBoardRequest;
use App\Http\Requests\Board\UpdateBoardRequest;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorize('view', $project);

        $with = $request->boolean('with_tasks') ? ['tasks'] : [];

        $boards = $project->boards()
            ->with($with)
            ->orderBy('position')
            ->get();

        return BoardResource::collection($boards);
    }

    public function store(StoreBoardRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $board = $project->boards()->create([
            'position' => 0,
            ...$request->validated(),
        ]);

        return (new BoardResource($board))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Board $board)
    {
        $this->authorize('view', $board);

        if ($request->boolean('with_tasks')) {
            $board->load(['tasks']);
        }

        return new BoardResource($board);
    }

    public function update(UpdateBoardRequest $request, Board $board)
    {
        $this->authorize('update', $board);

        $board->update($request->validated());

        return new BoardResource($board);
    }

    public function destroy(Board $board)
    {
        $this->authorize('delete', $board);

        $board->delete();

        return response()->noContent();
    }
}
