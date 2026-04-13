<?php

namespace App\Http\Requests\Task;

use App\Models\Project;
use App\Models\Task;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        $project = $this->resolveProject();

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'required', Rule::in(Task::STATUSES)],
            'priority' => ['sometimes', 'required', Rule::in(Task::PRIORITIES)],
            'assignee_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:users,id',
                function (string $attribute, mixed $value, Closure $fail) use ($project): void {
                    if (! $value || ! $project instanceof Project) {
                        return;
                    }

                    if (! $project->owner()->whereKey($value)->exists() && ! $project->members()->whereKey($value)->exists()) {
                        $fail('Assignee must belong to the project.');
                    }
                },
            ],
            'due_date' => ['sometimes', 'nullable', 'date'],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'status.in' => 'Task status must be one of: todo, in_progress, done.',
            'priority.in' => 'Task priority must be one of: low, medium, high.',
            'assignee_id.exists' => 'Selected assignee does not exist.',
            'due_date.date' => 'Due date must be a valid date.',
        ];
    }

    /**
     * @return Project|null
     */
    private function resolveProject(): ?Project
    {
        $project = $this->route('project');

        if ($project instanceof Project) {
            return $project;
        }

        $task = $this->route('task');

        return $task?->project;
    }
}
