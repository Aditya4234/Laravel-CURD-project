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
    $user = User::factory()->create();
    $this->actingAs($user);

    $engineering = Department::factory()->create(['user_id' => $user->id, 'name' => 'Engineering']);
    $marketing = Department::factory()->create(['user_id' => $user->id, 'name' => 'Marketing']);

    Employee::factory()->create([
        'user_id' => $user->id,
        'name' => 'Alice Wonder',
        'department_id' => $engineering->id,
    ]);
    Employee::factory()->create([
        'user_id' => $user->id,
        'name' => 'Bob Builder',
        'department_id' => $marketing->id,
    ]);

    $this->get('/employees?search=Alice')
        ->assertOk()
        ->assertSee('Alice Wonder')
        ->assertDontSee('Bob Builder');

    $this->get("/employees?department_id={$marketing->id}")
        ->assertOk()
        ->assertSee('Bob Builder')
        ->assertDontSee('Alice Wonder');
});

test('an admin can create an employee with a photo', function () {
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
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

    expect($employee->user_id)->toBe($admin->id);

    Storage::disk('public')->assertExists($employee->image);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'employee.created',
        'subject_id' => $employee->id,
    ]);
});

test('employee data is validated', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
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
    $user = User::factory()->create();
    $department = Department::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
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
    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $employee = Employee::factory()->withImage()->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
        ->put("/employees/{$employee->id}", [
            'name' => 'Updated Name',
            'email' => $employee->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'department_id' => $department->id,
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

    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $employee = Employee::factory()->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
        'image' => 'employees/old.jpg',
    ]);

    $this->actingAs($admin)
        ->put("/employees/{$employee->id}", [
            'name' => $employee->name,
            'email' => $employee->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'department_id' => $department->id,
            'designation' => $employee->designation,
            'salary' => $employee->salary,
            'joining_date' => $employee->joining_date->format('Y-m-d'),
            'remove_image' => 1,
        ]);

    expect($employee->fresh()->image)->toBeNull();
    Storage::disk('public')->assertMissing('employees/old.jpg');
});

test('an employee profile page shows assigned work', function () {
    $user = User::factory()->create();
    $department = Department::factory()->create(['user_id' => $user->id]);
    $employee = Employee::factory()->create([
        'user_id' => $user->id,
        'department_id' => $department->id,
    ]);

    $this->actingAs($user)
        ->get("/employees/{$employee->id}")
        ->assertOk()
        ->assertSee($employee->name)
        ->assertSee('Assigned projects');
});

test('an admin can delete an employee and their photo', function () {
    Storage::disk('public')->put('employees/doomed.jpg', 'photo');

    $admin = User::factory()->admin()->create();
    $department = Department::factory()->create(['user_id' => $admin->id]);
    $employee = Employee::factory()->create([
        'user_id' => $admin->id,
        'department_id' => $department->id,
        'image' => 'employees/doomed.jpg',
    ]);

    $this->actingAs($admin)
        ->delete("/employees/{$employee->id}")
        ->assertRedirect('/employees');

    $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    Storage::disk('public')->assertMissing('employees/doomed.jpg');
});
