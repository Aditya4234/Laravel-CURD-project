<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('##########'),
            'address' => fake()->address(),
            'department_id' => Department::factory(),
            'designation' => fake()->jobTitle(),
            'salary' => fake()->randomFloat(2, 30000, 250000),
            'joining_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'image' => null,
        ];
    }

    /**
     * Indicate that the employee has an uploaded photo.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => 'employees/'.fake()->uuid().'.jpg',
        ]);
    }
}
