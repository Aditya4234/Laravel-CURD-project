<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('tasks can be listed and filtered', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create(['user_id' => $user->id]);

    Task::factory()->create([
        'user_id' => $user->id,
        'title' => 'Design the homepage',
        'project_id' => $project->id,
        'employee_id' => null,
        'status' => TaskStatus::Todo,
    ]);
    Task::factory()->create([
        'user_id' => $user->id,
        'title' => 'Ship the API',
        'project_id' => $project->id,
        'employee_id' => null,
        'status' => TaskStatus::Done,
    ]);

    $this->get('/tasks')
        ->assertOk()
        ->assertSee('Design the homepage')
        ->assertSee('Ship the API');

    $this->get('/tasks?status=todo')
        ->assertOk()
        ->assertSee('Design the homepage')
        ->assertDontSee('Ship the API');

    $this->get("/tasks?project_id={$project->id}&search=API")
        ->assertOk()
        ->assertSee('Ship the API')
        ->assertDontSee('Design the homepage');
});

test('an admin can create a task', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->post('/tasks', [
            'project_id' => $project->id,
            'employee_id' => null,
            'title' => 'Write the docs',
            'description' => 'Cover every endpoint.',
            'status' => TaskStatus::Todo->value,
            'priority' => TaskPriority::High->value,
            'due_date' => '2026-03-01',
        ])
        ->assertRedirect('/tasks');

    $this->assertDatabaseHas('tasks', [
        'title' => 'Write the docs',
        'user_id' => $admin->id,
    ]);
});

test('a regular user cannot create tasks', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post('/tasks', [
            'project_id' => $project->id,
            'title' => 'Sneaky task',
            'status' => TaskStatus::Todo->value,
            'priority' => TaskPriority::Low->value,
        ])
        ->assertForbidden();

    $this->assertDatabaseCount('tasks', 0);
});

test('any authenticated user can change a task status', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);
    $task = Task::factory()->create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'employee_id' => null,
        'status' => TaskStatus::Todo,
    ]);

    $this->actingAs($user)
        ->patch("/tasks/{$task->id}/status", [
            'status' => TaskStatus::InProgress->value,
        ])
        ->assertRedirect();

    expect($task->fresh()->status)->toBe(TaskStatus::InProgress);
});

test('task status changes are recorded in the activity log', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);
    $task = Task::factory()->create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'employee_id' => null,
        'status' => TaskStatus::Todo,
    ]);

    $this->actingAs($user)
        ->patch("/tasks/{$task->id}/status", ['status' => TaskStatus::Done->value]);

    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $user->id,
        'action' => 'task.status_changed',
        'subject_id' => $task->id,
    ]);
});

test('an invalid task status is rejected', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);
    $task = Task::factory()->create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'employee_id' => null,
    ]);

    $this->actingAs($user)
        ->from('/tasks')
        ->patch("/tasks/{$task->id}/status", ['status' => 'made-up'])
        ->assertSessionHasErrors('status');
});

test('an admin can update and delete a task', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create(['user_id' => $admin->id]);
    $task = Task::factory()->create([
        'user_id' => $admin->id,
        'project_id' => $project->id,
        'employee_id' => null,
    ]);

    $this->actingAs($admin)
        ->put("/tasks/{$task->id}", [
            'project_id' => $project->id,
            'employee_id' => null,
            'title' => 'Updated task title',
            'description' => null,
            'status' => $task->status->value,
            'priority' => TaskPriority::Urgent->value,
            'due_date' => '2026-04-01',
        ])
        ->assertRedirect('/tasks');

    expect($task->fresh()->title)->toBe('Updated task title');

    $this->actingAs($admin)
        ->delete("/tasks/{$task->id}")
        ->assertRedirect('/tasks');

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});

test('a regular user cannot delete tasks', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);
    $task = Task::factory()->create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'employee_id' => null,
    ]);

    $this->actingAs($user)
        ->delete("/tasks/{$task->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id]);
});

test('activity logs are visible to admins only', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/activity-logs')
        ->assertOk()
        ->assertSee('Activity Logs');

    $this->actingAs(User::factory()->create())
        ->get('/activity-logs')
        ->assertForbidden();
});
