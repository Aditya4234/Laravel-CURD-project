<?php

use App\Enums\ProjectStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('projects can be listed and filtered by status', function () {
    Project::factory()->active()->create(['name' => 'Apollo Mission']);
    Project::factory()->create([
        'name' => 'Old Archive',
        'status' => ProjectStatus::Completed,
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/projects')
        ->assertOk()
        ->assertSee('Apollo Mission')
        ->assertSee('Old Archive');

    $this->actingAs(User::factory()->create())
        ->get('/projects?status=completed')
        ->assertOk()
        ->assertSee('Old Archive')
        ->assertDontSee('Apollo Mission');
});

test('an admin can create a project and assign employees', function () {
    $department = Department::factory()->create();
    $employees = Employee::factory()->count(3)->create(['department_id' => $department->id]);

    $this->actingAs(User::factory()->admin()->create())
        ->post('/projects', [
            'name' => 'Website Redesign',
            'description' => 'Fresh new look.',
            'status' => ProjectStatus::Planning->value,
            'start_date' => '2026-01-01',
            'deadline' => '2026-06-30',
            'employees' => $employees->pluck('id')->all(),
        ])
        ->assertRedirect('/projects');

    $project = Project::where('name', 'Website Redesign')->firstOrFail();

    expect($project->employees()->count())->toBe(3);
});

test('a project deadline cannot be before its start date', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->from('/projects/create')
        ->post('/projects', [
            'name' => 'Backwards',
            'status' => ProjectStatus::Active->value,
            'start_date' => '2026-06-01',
            'deadline' => '2026-01-01',
        ])
        ->assertSessionHasErrors('deadline');
});

test('a regular user cannot create projects', function () {
    $this->actingAs(User::factory()->create())
        ->post('/projects', [
            'name' => 'Nope',
            'status' => ProjectStatus::Active->value,
            'start_date' => '2026-01-01',
            'deadline' => '2026-06-01',
        ])
        ->assertForbidden();

    $this->assertDatabaseCount('projects', 0);
});

test('project assignments can be updated', function () {
    $department = Department::factory()->create();
    $project = Project::factory()->create();
    $employee = Employee::factory()->create(['department_id' => $department->id]);

    $this->actingAs(User::factory()->admin()->create())
        ->put("/projects/{$project->id}", [
            'name' => $project->name,
            'status' => $project->status->value,
            'start_date' => $project->start_date->format('Y-m-d'),
            'deadline' => $project->deadline->format('Y-m-d'),
            'employees' => [$employee->id],
        ])
        ->assertRedirect('/projects');

    expect($project->fresh()->employees->pluck('id')->all())->toBe([$employee->id]);
});

test('the project page shows team and tasks', function () {
    $project = Project::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertSee($project->name)
        ->assertSee('Team members');
});

test('an admin can delete a project which cascades its tasks', function () {
    $project = Project::factory()->create();
    Task::factory()->count(2)->create(['project_id' => $project->id]);

    $this->actingAs(User::factory()->admin()->create())
        ->delete("/projects/{$project->id}")
        ->assertRedirect('/projects');

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    $this->assertDatabaseCount('tasks', 0);
});
