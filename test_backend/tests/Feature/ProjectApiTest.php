<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_sees_only_owned_and_assigned_projects(): void
    {
        $member = User::factory()->create();
        $owner = User::factory()->create();

        Project::factory()->create([
            'owner_id' => $member->id,
            'name' => 'Owned Project',
        ]);

        $assignedProject = Project::factory()->create([
            'owner_id' => $owner->id,
            'name' => 'Assigned Project',
        ]);
        $assignedProject->members()->sync([$member->id]);

        Project::factory()->create([
            'owner_id' => $owner->id,
            'name' => 'Hidden Project',
        ]);

        $response = $this->actingAs($member)->getJson('/api/projects?q=Project&sort=name');

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Assigned Project')
            ->assertJsonPath('data.1.name', 'Owned Project');
    }

    public function test_only_owner_or_admin_can_update_project(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($member)
            ->putJson("/api/projects/{$project->id}", ['name' => 'Blocked'])
            ->assertForbidden();

        $this->actingAs($owner)
            ->putJson("/api/projects/{$project->id}", ['name' => 'Updated'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated');
    }
}
