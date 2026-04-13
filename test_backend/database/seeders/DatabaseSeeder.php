<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $member = User::factory()->create([
            'name' => 'Member User',
            'email' => 'member@example.com',
        ]);

        $owner = User::factory()->create([
            'name' => 'Project Owner',
            'email' => 'owner@example.com',
        ]);

        $project = Project::factory()->create([
            'owner_id' => $owner->id,
            'name' => 'Website Refresh',
            'description' => 'Refresh the product website and task flow.',
        ]);

        $project->members()->sync([$member->id]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assignee_id' => $member->id,
            'title' => 'Prepare first task board',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        Comment::factory()->create([
            'task_id' => $task->id,
            'user_id' => $owner->id,
            'body' => 'Let us keep the first version minimal and readable.',
        ]);

        Project::factory(2)->create(['owner_id' => $admin->id]);
    }
}
