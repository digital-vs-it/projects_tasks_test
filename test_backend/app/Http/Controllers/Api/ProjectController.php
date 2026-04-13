<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $sort = $request->string('sort')->toString();

        $projects = Project::query()
            ->with(['owner:id,name,email', 'members:id,name,email'])
            ->withCount('tasks')
            ->when(
                ! $user->isAdmin(),
                fn (Builder $query) => $query->where(function (Builder $nested) use ($user): void {
                    $nested->where('owner_id', $user->id)
                        ->orWhereHas('members', fn (Builder $memberQuery) => $memberQuery->whereKey($user->id));
                })
            )
            ->when(
                $request->filled('q'),
                fn (Builder $query) => $query->where('name', 'like', '%'.$request->string('q')->trim()->toString().'%')
            );

        match ($sort) {
            'name', '-name', 'created_at', '-created_at' => $projects->orderBy(
                ltrim($sort, '-'),
                str_starts_with($sort, '-') ? 'desc' : 'asc'
            ),
            default => $projects->latest(),
        };

        return ProjectResource::collection($projects->paginate($request->integer('per_page', 10))->withQueryString());
    }

    /**
     * @param StoreProjectRequest $request
     * @return ProjectResource
     */
    public function store(StoreProjectRequest $request): ProjectResource
    {
        $project = Project::query()->create([
            'owner_id' => $request->user()->id,
            'name' => $request->string('name')->toString(),
            'description' => $request->input('description'),
        ]);

        $this->syncMembers($project, $request->input('member_ids', []));

        return new ProjectResource($project->load(['owner:id,name,email', 'members:id,name,email'])->loadCount('tasks'));
    }

    /**
     * @param Request $request
     * @param Project $project
     * @return ProjectResource
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(Request $request, Project $project): ProjectResource
    {
        $this->authorize('view', $project);

        return new ProjectResource($project->load(['owner:id,name,email', 'members:id,name,email'])->loadCount('tasks'));
    }

    /**
     * @param UpdateProjectRequest $request
     * @param Project $project
     * @return ProjectResource
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $this->authorize('update', $project);

        $project->fill($request->only(['name', 'description']))->save();

        if ($request->has('member_ids')) {
            $this->syncMembers($project, $request->input('member_ids', []));
        }

        return new ProjectResource($project->load(['owner:id,name,email', 'members:id,name,email'])->loadCount('tasks'));
    }

    /**
     * @param Request $request
     * @param Project $project
     * @return Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(Request $request, Project $project): Response
    {
        $this->authorize('delete', $project);
        $project->delete();

        return response()->noContent();
    }

    /**
     * @param Project $project
     * @param array $memberIds
     */
    private function syncMembers(Project $project, array $memberIds): void
    {
        $project->members()->sync(
            collect($memberIds)
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id !== $project->owner_id)
                ->unique()
                ->values()
                ->all()
        );
    }
}
