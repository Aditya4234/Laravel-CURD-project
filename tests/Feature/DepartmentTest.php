<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('the dashboard shows statistics to authenticated users', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $departments = Department::factory()->count(2)->create(['user_id' => $user->id]);
    Employee::factory()->count(3)->create([
        'user_id' => $user->id,
        'department_id' => fn () => $departments->random()->id,
    ]);

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Total Employees')
        ->assertSee('Total Departments')
        ->assertViewHas('totalEmployees', 3)
        ->assertViewHas('totalDepartments', 2);
});

test('guests cannot see the dashboard', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('departments can be listed', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Department::factory()->create(['user_id' => $user->id, 'name' => 'Engineering']);

    $this->get('/departments')
        ->assertOk()
        ->assertSee('Engineering');
});

test('an admin can create a department', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post('/departments', [
            'name' => 'Marketing',
            'description' => 'Brand and growth.',
        ])
        ->assertRedirect('/departments');

    $this->assertDatabaseHas('departments', [
        'name' => 'Marketing',
        'user_id' => $admin->id,
    ]);
});

test('a regular user cannot create a department', function () {
    $this->actingAs(User::factory()->create())
        ->get('/departments/create')
        ->assertForbidden();

    $this->actingAs(User::factory()->create())
        ->post('/departments', ['name' => 'Sneaky'])
        ->assertForbidden();

    $this->assertDatabaseMissing('departments', ['name' => 'Sneaky']);
});

test('a department can be updated by an admin', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->put("/departments/{$department->id}", [
            'name' => 'Renamed Dept',
            'description' => null,
        ])
        ->assertRedirect('/departments');

    expect($department->fresh()->name)->toBe('Renamed Dept');
});

test('a department with employees cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    Employee::factory()->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
        ->delete("/departments/{$department->id}")
        ->assertSessionHasErrors('department');

    $this->assertDatabaseHas('departments', ['id' => $department->id]);
});

test('an empty department can be deleted', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->delete("/departments/{$department->id}")
        ->assertRedirect('/departments');

    $this->assertDatabaseMissing('departments', ['id' => $department->id]);
});
