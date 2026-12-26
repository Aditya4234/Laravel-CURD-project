<?php

namespace Database\Seeders;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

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
            'name' => 'Regular User',
            'email' => 'user@example.com',
        ]);

        // Each account gets its own isolated workspace.
        $this->seedWorkspace($admin, departmentCount: 5, employeeCount: 12, projectCount: 6, taskCount: 25);
        $this->seedWorkspace($member, departmentCount: 2, employeeCount: 3, projectCount: 2, taskCount: 5);

        // Existing product module demo data (shared, outside the workspace).
        Product::factory(10)->create();
    }

    /**
     * Build a complete workspace for a single user.
     */
    private function seedWorkspace(
        User $owner,
        int $departmentCount,
        int $employeeCount,
        int $projectCount,
        int $taskCount,
    ): void {
        $departments = Department::factory()->count($departmentCount)->create([
            'user_id' => $owner->id,
        ]);

        $employees = Employee::factory()->count($employeeCount)->create([
            'user_id' => $owner->id,
            'department_id' => fn () => $departments->random()->id,
        ]);

        $projects = Project::factory()->count($projectCount)->create([
            'user_id' => $owner->id,
        ]);

        $projects->each(function (Project $project) use ($employees) {
            $size = rand(max(1, min(2, $employees->count())), min(5, $employees->count()));

            $project->employees()->sync($employees->random($size)->pluck('id'));
        });

        Task::factory()->count($taskCount)->create([
            'user_id' => $owner->id,
            'project_id' => fn () => $projects->random()->id,
            'employee_id' => fn () => $employees->random()->id,
        ]);

        // A few completed tasks so the dashboard chart has variety.
        Task::factory()->count(max(1, intdiv($taskCount, 5)))->create([
            'user_id' => $owner->id,
            'project_id' => fn () => $projects->random()->id,
            'employee_id' => fn () => $employees->random()->id,
            'status' => TaskStatus::Done,
            'priority' => TaskPriority::Low,
        ]);

        $this->seedActivityLogs($owner, $departments, $employees, $projects);
    }

    /**
     * Seed a handful of recent activity entries for the dashboard feed.
     *
     * @param  Collection<int, Department>  $departments
     * @param  Collection<int, Employee>  $employees
     * @param  Collection<int, Project>  $projects
     */
    private function seedActivityLogs(User $owner, Collection $departments, Collection $employees, Collection $projects): void
    {
        $entries = [
            [
                'action' => 'project.created',
                'description' => "Created project \"{$projects->first()->name}\"",
                'subject' => $projects->first(),
                'minutesAgo' => 120,
            ],
            [
                'action' => 'employee.created',
                'description' => "Created employee \"{$employees->first()->name}\" ({$employees->first()->designation})",
                'subject' => $employees->first(),
                'minutesAgo' => 95,
            ],
            [
                'action' => 'department.updated',
                'description' => "Updated department \"{$departments->first()->name}\"",
                'subject' => $departments->first(),
                'minutesAgo' => 45,
            ],
            [
                'action' => 'employee.updated',
                'description' => "Updated employee \"{$employees->last()->name}\"",
                'subject' => $employees->last(),
                'minutesAgo' => 20,
            ],
            [
                'action' => 'project.updated',
                'description' => "Updated project \"{$projects->last()->name}\"",
                'subject' => $projects->last(),
                'minutesAgo' => 5,
            ],
        ];

        foreach ($entries as $entry) {
            ActivityLog::create([
                'user_id' => $owner->id,
                'action' => $entry['action'],
                'description' => $entry['description'],
                'subject_type' => $entry['subject']->getMorphClass(),
                'subject_id' => $entry['subject']->getKey(),
                'created_at' => now()->subMinutes($entry['minutesAgo']),
                'updated_at' => now()->subMinutes($entry['minutesAgo']),
            ]);
        }
    }
}
