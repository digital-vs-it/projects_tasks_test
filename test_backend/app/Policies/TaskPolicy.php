<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function view(User $user, Task $task): bool
    {
        return $user->belongsToProject($task->project);
    }

    /**
     * @param User $user
     * @param \App\Models\Project|null $project
     * @return bool
     */
    public function create(User $user, ?\App\Models\Project $project = null): bool
    {
        if ($project === null) {
            return true;
        }

        return $user->belongsToProject($project);
    }

    /**
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function update(User $user, Task $task): bool
    {
        return $user->belongsToProject($task->project);
    }

    /**
     * @param User $user
     * @param Task $task
     * @return bool
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->belongsToProject($task->project);
    }
}
