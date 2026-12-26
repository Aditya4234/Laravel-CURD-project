<?php

use App\Enums\TaskStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

/**
 * Build a small workspace owned by the given user.
 *
 * @return array{department: Department, employee: Employee, project: Project, task: Task}
 */
function buildWorkspace(User $owner): array
{
    $department = Department::factory()->create([
        'user_id' => $owner->id,
        'name' => "Dept of {$owner->name}",
    ]);

    $employee = Employee::factory()->create([
        'user_id' => $owner->id,
        'department_id' => $department->id,
        'name' => "Worker {$owner->name}",
        'email' => strtolower(str_replace(' ', '.', $owner->name)).'@example.com',
    ]);

    $project = Project::factory()->create([
        'user_id' => $owner->id,
        'name' => "Project of {$owner->name}",
    ]);

    $task = Task::factory()->create([
        'user_id' => $owner->id,
        'project_id' => $project->id,
        'employee_id' => $employee->id,
        'title' => "Task of {$owner->name}",
        'status' => TaskStatus::Todo,
    ]);

    return compact('department', 'employee', 'project', 'task');
}

test('a newly registered user starts with an empty workspace', function () {
    $existing = User::factory()->create(['name' => 'Existing Owner']);
    buildWorkspace($existing);

    $this->post('/register', [
        'name' => 'Fresh Person',
        'email' => 'fresh.person@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/dashboard');

    $this->get('/dashboard')
        ->assertOk()
        ->assertViewHas('totalEmployees', 0)
        ->assertViewHas('totalDepartments', 0)
        ->assertViewHas('totalProjects', 0)
        ->assertViewHas('totalTasks', 0);

    $this->get('/departments')
        ->assertOk()
        ->assertSee('No departments found.')
        ->assertDontSee("Dept of {$existing->name}");

    $this->get('/employees')
        ->assertOk()
        ->assertSee('No employees found.')
        ->assertDontSee("Worker {$existing->name}");

    $this->get('/projects')
        ->assertOk()
        ->assertSee('No projects found.')
        ->assertDontSee("Project of {$existing->name}");

    $this->get('/tasks')
        ->assertOk()
        ->assertSee('No tasks found.')
        ->assertDontSee("Task of {$existing->name}");
});

test('the dashboard only counts the current user records', function () {
    $owner = User::factory()->create(['name' => 'Owner One']);
    buildWorkspace($owner);

    $other = User::factory()->create(['name' => 'Owner Two']);
    buildWorkspace($other);

    $this->actingAs($owner)
        ->get('/dashboard')
        ->assertOk()
        ->assertViewHas('totalEmployees', 1)
        ->assertViewHas('totalDepartments', 1)
        ->assertViewHas('totalProjects', 1)
        ->assertViewHas('totalTasks', 1);
});

test('a regular user cannot see records from another workspace', function () {
    $owner = User::factory()->create(['name' => 'Secret Owner']);
    $workspace = buildWorkspace($owner);

    $intruder = User::factory()->create();

    $this->actingAs($intruder)
        ->get('/departments')
        ->assertOk()
        ->assertDontSee("Dept of {$owner->name}");

    $this->actingAs($intruder)
        ->get('/employees')
        ->assertOk()
        ->assertDontSee("Worker {$owner->name}");

    $this->actingAs($intruder)
        ->get('/projects')
        ->assertOk()
        ->assertDontSee("Project of {$owner->name}");

    $this->actingAs($intruder)
        ->get('/tasks')
        ->assertOk()
        ->assertDontSee("Task of {$owner->name}");

    $this->actingAs($intruder)->get("/departments/{$workspace['department']->id}")->assertNotFound();
    $this->actingAs($intruder)->get("/employees/{$workspace['employee']->id}")->assertNotFound();
    $this->actingAs($intruder)->get("/projects/{$workspace['project']->id}")->assertNotFound();
});

test('a regular user cannot change the status of a foreign task', function () {
    $owner = User::factory()->create();
    $workspace = buildWorkspace($owner);

    $intruder = User::factory()->create();

    $this->actingAs($intruder)
        ->patch("/tasks/{$workspace['task']->id}/status", ['status' => 'done'])
        ->assertNotFound();

    $this->assertDatabaseHas('tasks', [
        'id' => $workspace['task']->id,
        'status' => TaskStatus::Todo->value,
    ]);
});

test('an admin can see every workspace', function () {
    $first = User::factory()->create(['name' => 'First Owner']);
    $firstWorkspace = buildWorkspace($first);

    $second = User::factory()->create(['name' => 'Second Owner']);
    $secondWorkspace = buildWorkspace($second);

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/departments')
        ->assertOk()
        ->assertSee("Dept of {$first->name}")
        ->assertSee("Dept of {$second->name}");

    $this->actingAs($admin)
        ->get("/projects/{$firstWorkspace['project']->id}")
        ->assertOk()
        ->assertSee("Project of {$first->name}");

    $this->actingAs($admin)
        ->get("/projects/{$secondWorkspace['project']->id}")
        ->assertOk()
        ->assertSee("Project of {$second->name}");

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertViewHas('totalEmployees', 2)
        ->assertViewHas('totalProjects', 2);
});
