<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskCommentController extends Controller
{
    /**
     * @param Request $request
     * @param Task $task
     * @return AnonymousResourceCollection
     * @throws AuthorizationException
     */
    public function index(Request $request, Task $task): AnonymousResourceCollection
    {
        $task->loadMissing('project');
        $this->authorize('view', $task);

        return CommentResource::collection(
            $task->comments()
                ->with('user:id,name,email')
                ->latest()
                ->paginate($request->integer('per_page', 10))
                ->withQueryString()
        );
    }

    /**
     * @param StoreCommentRequest $request
     * @param Task $task
     * @return CommentResource
     * @throws AuthorizationException
     */
    public function store(StoreCommentRequest $request, Task $task): CommentResource
    {
        $task->loadMissing('project');
        $this->authorize('view', $task);

        $comment = $task->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->string('body')->toString(),
        ]);

        return new CommentResource($comment->load('user:id,name,email'));
    }
}
