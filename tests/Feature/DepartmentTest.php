<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('the dashboard shows statistics to authenticated users', function () {
    Department::factory()->count(2)->create();
    Employee::factory()->count(3)->create();

    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Total Employees')
        ->assertSee('Total Departments');
});

test('guests cannot see the dashboard', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('departments can be listed', function () {
    $department = Department::factory()->create(['name' => 'Engineering']);

    $this->actingAs(User::factory()->create())
        ->get('/departments')
        ->assertOk()
        ->assertSee('Engineering');
});

test('an admin can create a department', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/departments', [
            'name' => 'Marketing',
            'description' => 'Brand and growth.',
        ])
        ->assertRedirect('/departments');

    $this->assertDatabaseHas('departments', ['name' => 'Marketing']);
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
    $department = Department::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->put("/departments/{$department->id}", [
            'name' => 'Renamed Dept',
            'description' => null,
        ])
        ->assertRedirect('/departments');

    expect($department->fresh()->name)->toBe('Renamed Dept');
});

test('a department with employees cannot be deleted', function () {
    $department = Department::factory()->create();
    Employee::factory()->create(['department_id' => $department->id]);

    $this->actingAs(User::factory()->admin()->create())
        ->delete("/departments/{$department->id}")
        ->assertSessionHasErrors('department');

    $this->assertDatabaseHas('departments', ['id' => $department->id]);
});

test('an empty department can be deleted', function () {
    $department = Department::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->delete("/departments/{$department->id}")
        ->assertRedirect('/departments');

    $this->assertDatabaseMissing('departments', ['id' => $department->id]);
});
