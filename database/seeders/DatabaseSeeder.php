<?php

namespace Database\Seeders;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Product;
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
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
        ]);

        // Demo HR data
        $departments = Department::factory()->count(5)->create();

        $employees = Employee::factory()->count(12)->create([
            'department_id' => fn () => $departments->random()->id,
        ]);

        $projects = Project::factory()->count(6)->create();

        $projects->each(function (Project $project) use ($employees) {
            $project->employees()->sync(
                $employees->random(rand(2, 5))->pluck('id')
            );
        });

        Task::factory()->count(20)->create([
            'project_id' => fn () => $projects->random()->id,
            'employee_id' => fn () => $employees->random()->id,
        ]);

        // A couple of "done" tasks so the dashboard chart has variety
        Task::factory()->count(5)->create([
            'project_id' => fn () => $projects->random()->id,
            'employee_id' => fn () => $employees->random()->id,
            'status' => TaskStatus::Done,
            'priority' => TaskPriority::Low,
        ]);

        // Existing product module demo data
        Product::factory(10)->create();
    }
}
