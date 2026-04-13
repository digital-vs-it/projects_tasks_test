<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_create_task_in_project_where_they_participate(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);
        $project->members()->sync([$member->id]);

        $response = $this->actingAs($member)->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'Ship MVP',
            'description' => 'Keep it tidy',
            'status' => 'todo',
            'priority' => 'high',
            'assignee_id' => $member->id,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.title', 'Ship MVP')
            ->assertJsonPath('data.assignee.email', $member->email);
    }

    public function test_task_list_supports_filters_and_search(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);
        $project->members()->sync([$member->id]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Backend cleanup',
            'status' => 'todo',
            'priority' => 'high',
            'assignee_id' => $member->id,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Frontend polish',
            'status' => 'done',
            'priority' => 'low',
            'assignee_id' => $owner->id,
        ]);

        $response = $this->actingAs($member)->getJson(
            "/api/projects/{$project->id}/tasks?status=todo&priority=high&assignee_id={$member->id}&q=Backend"
        );

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Backend cleanup');
    }
}
