<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectTaskController extends Controller
{
    /**
     * @param Request $request
     * @param Project $project
     * @return AnonymousResourceCollection
     * @throws AuthorizationException
     */
    public function index(Request $request, Project $project): AnonymousResourceCollection
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['assignee:id,name,email'])
            ->withCount('comments')
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('priority'), fn (Builder $query) => $query->where('priority', $request->string('priority')->toString()))
            ->when($request->filled('assignee_id'), fn (Builder $query) => $query->where('assignee_id', $request->integer('assignee_id')))
            ->when(
                $request->filled('q'),
                fn (Builder $query) => $query->where('title', 'like', '%'.$request->string('q')->trim()->toString().'%')
            )
            ->latest();

        return TaskResource::collection($tasks->paginate($request->integer('per_page', 10))->withQueryString());
    }

    /**
     * @param StoreTaskRequest $request
     * @param Project $project
     * @return TaskResource
     * @throws AuthorizationException
     */
    public function store(StoreTaskRequest $request, Project $project): TaskResource
    {
        $this->authorize('create', [Task::class, $project]);

        $task = $project->tasks()->create($request->validated());

        return new TaskResource($task->load(['assignee:id,name,email', 'project:id,name'])->loadCount('comments'));
    }
}
