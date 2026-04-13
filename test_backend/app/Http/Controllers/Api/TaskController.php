<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    /**
     * @param Request $request
     * @param Task $task
     * @return TaskResource
     * @throws AuthorizationException
     */
    public function show(Request $request, Task $task): TaskResource
    {
        $task->loadMissing('project');
        $this->authorize('view', $task);

        return new TaskResource($task->load(['assignee:id,name,email', 'project:id,name'])->loadCount('comments'));
    }

    /**
     * @param UpdateTaskRequest $request
     * @param Task $task
     * @return TaskResource
     * @throws AuthorizationException
     */
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->loadMissing('project');
        $this->authorize('update', $task);

        $task->fill($request->validated())->save();

        return new TaskResource($task->load(['assignee:id,name,email', 'project:id,name'])->loadCount('comments'));
    }

    /**
     * @param Request $request
     * @param Task $task
     * @return Response
     * @throws AuthorizationException
     */
    public function destroy(Request $request, Task $task): Response
    {
        $task->loadMissing('project');
        $this->authorize('delete', $task);
        $task->delete();

        return response()->noContent();
    }
}
