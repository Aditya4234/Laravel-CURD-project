<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
});

test('employees can be listed with search and department filter', function () {
    $engineering = Department::factory()->create(['name' => 'Engineering']);
    $marketing = Department::factory()->create(['name' => 'Marketing']);

    Employee::factory()->create(['name' => 'Alice Wonder', 'department_id' => $engineering->id]);
    Employee::factory()->create(['name' => 'Bob Builder', 'department_id' => $marketing->id]);

    $this->actingAs(User::factory()->create())
        ->get('/employees?search=Alice')
        ->assertOk()
        ->assertSee('Alice Wonder')
        ->assertDontSee('Bob Builder');

    $this->actingAs(User::factory()->create())
        ->get("/employees?department_id={$marketing->id}")
        ->assertOk()
        ->assertSee('Bob Builder')
        ->assertDontSee('Alice Wonder');
});

test('an admin can create an employee with a photo', function () {
    $department = Department::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->post('/employees', [
            'name' => 'Carol Danvers',
            'email' => 'carol@example.com',
            'phone' => '9876543210',
            'address' => '123 Hero Lane',
            'department_id' => $department->id,
            'designation' => 'Captain',
            'salary' => 150000,
            'joining_date' => '2025-01-15',
            'image' => UploadedFile::fake()->image('carol.jpg'),
        ])
        ->assertRedirect('/employees');

    $employee = Employee::where('email', 'carol@example.com')->firstOrFail();

    Storage::disk('public')->assertExists($employee->image);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'employee.created',
        'subject_id' => $employee->id,
    ]);
});

test('employee data is validated', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->from('/employees/create')
        ->post('/employees', [
            'name' => '',
            'email' => 'not-an-email',
            'department_id' => 999999,
            'designation' => '',
            'salary' => -5,
            'joining_date' => 'not-a-date',
        ])
        ->assertRedirect('/employees/create')
        ->assertSessionHasErrors(['name', 'email', 'department_id', 'designation', 'salary', 'joining_date']);

    $this->assertDatabaseCount('employees', 0);
});

test('a regular user cannot create employees', function () {
    $department = Department::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post('/employees', [
            'name' => 'Nope',
            'email' => 'nope@example.com',
            'department_id' => $department->id,
            'designation' => 'Hacker',
            'salary' => 1,
            'joining_date' => '2025-01-01',
        ])
        ->assertForbidden();

    $this->assertDatabaseCount('employees', 0);
});

test('an admin can update an employee and replace the photo', function () {
    $employee = Employee::factory()->withImage()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->put("/employees/{$employee->id}", [
            'name' => 'Updated Name',
            'email' => $employee->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'department_id' => $employee->department_id,
            'designation' => 'Lead Engineer',
            'salary' => 200000,
            'joining_date' => $employee->joining_date->format('Y-m-d'),
            'image' => UploadedFile::fake()->image('new-photo.jpg'),
        ])
        ->assertRedirect('/employees');

    $employee->refresh();

    expect($employee->name)->toBe('Updated Name')
        ->and($employee->designation)->toBe('Lead Engineer');

    Storage::disk('public')->assertExists($employee->image);
});

test('an employee photo can be removed on update', function () {
    Storage::disk('public')->put('employees/old.jpg', 'photo');
    $employee = Employee::factory()->create(['image' => 'employees/old.jpg']);

    $this->actingAs(User::factory()->admin()->create())
        ->put("/employees/{$employee->id}", [
            'name' => $employee->name,
            'email' => $employee->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'department_id' => $employee->department_id,
            'designation' => $employee->designation,
            'salary' => $employee->salary,
            'joining_date' => $employee->joining_date->format('Y-m-d'),
            'remove_image' => 1,
        ]);

    expect($employee->fresh()->image)->toBeNull();
    Storage::disk('public')->assertMissing('employees/old.jpg');
});

test('an employee profile page shows assigned work', function () {
    $employee = Employee::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get("/employees/{$employee->id}")
        ->assertOk()
        ->assertSee($employee->name)
        ->assertSee('Assigned projects');
});

test('an admin can delete an employee and their photo', function () {
    Storage::disk('public')->put('employees/doomed.jpg', 'photo');
    $employee = Employee::factory()->create(['image' => 'employees/doomed.jpg']);

    $this->actingAs(User::factory()->admin()->create())
        ->delete("/employees/{$employee->id}")
        ->assertRedirect('/employees');

    $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    Storage::disk('public')->assertMissing('employees/doomed.jpg');
});
