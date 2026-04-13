<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_add_comment_to_visible_task(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);
        $project->members()->sync([$member->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assignee_id' => $member->id,
        ]);

        $response = $this->actingAs($member)->postJson("/api/tasks/{$task->id}/comments", [
            'body' => 'Looks good, moving on.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.body', 'Looks good, moving on.')
            ->assertJsonPath('data.user.email', $member->email);
    }
}
