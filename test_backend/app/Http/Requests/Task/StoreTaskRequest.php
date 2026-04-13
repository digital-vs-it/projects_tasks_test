<?php

namespace App\Http\Requests\Task;

use App\Models\Project;
use App\Models\Task;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(Task::STATUSES)],
            'priority' => ['required', Rule::in(Task::PRIORITIES)],
            'assignee_id' => [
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
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'status.required' => 'Task status is required.',
            'status.in' => 'Task status must be one of: todo, in_progress, done.',
            'priority.required' => 'Task priority is required.',
            'priority.in' => 'Task priority must be one of: low, medium, high.',
            'assignee_id.exists' => 'Selected assignee does not exist.',
            'due_date.date' => 'Due date must be a valid date.',
        ];
    }
}
