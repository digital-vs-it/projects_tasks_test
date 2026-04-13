<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'role'])
            ->when(
                $request->filled('project_id'),
                function (Builder $query) use ($request): void {
                    $project = Project::query()->with('members')->findOrFail($request->integer('project_id'));
                    $this->authorize('view', $project);

                    $memberIds = $project->members->pluck('id')->push($project->owner_id)->unique()->all();
                    $query->whereIn('id', $memberIds);
                }
            )
            ->when(
                $request->filled('q'),
                fn (Builder $query) => $query->where(function (Builder $nested) use ($request): void {
                    $term = '%'.$request->string('q')->trim()->toString().'%';
                    $nested->where('name', 'like', $term)->orWhere('email', 'like', $term);
                })
            )
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => $users,
        ]);
    }
}
