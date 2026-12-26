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
    $user = User::factory()->create();
    $this->actingAs($user);

    Project::factory()->active()->create([
        'user_id' => $user->id,
        'name' => 'Apollo Mission',
    ]);
    Project::factory()->create([
        'user_id' => $user->id,
        'name' => 'Old Archive',
        'status' => ProjectStatus::Completed,
    ]);

    $this->get('/projects')
        ->assertOk()
        ->assertSee('Apollo Mission')
        ->assertSee('Old Archive');

    $this->get('/projects?status=completed')
        ->assertOk()
        ->assertSee('Old Archive')
        ->assertDontSee('Apollo Mission');
});

test('an admin can create a project and assign employees', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $employees = Employee::factory()->count(3)->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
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

    expect($project->user_id)->toBe($admin->id)
        ->and($project->employees()->count())->toBe(3);
});

test('a project deadline cannot be before its start date', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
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
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $project = Project::factory()->create(['user_id' => $admin->id]);
    $employee = Employee::factory()->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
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
    $user = User::factory()->create();
    $department = Department::factory()->create(['user_id' => $user->id]);
    $project = Project::factory()->create(['user_id' => $user->id]);
    Employee::factory()->create([
        'user_id' => $user->id,
        'department_id' => $department->id,
    ])->projects()->attach($project);

    $this->actingAs($user)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertSee($project->name)
        ->assertSee('Team members');
});

test('an admin can delete a project which cascades its tasks', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $project = Project::factory()->create(['user_id' => $admin->id]);
    Task::factory()->count(2)->create([
        'user_id' => $admin->id,
        'project_id' => $project->id,
        'employee_id' => null,
    ]);

    $this->actingAs($admin)
        ->delete("/projects/{$project->id}")
        ->assertRedirect('/projects');

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    $this->assertDatabaseCount('tasks', 0);

    expect($department)->not->toBeNull();
});
