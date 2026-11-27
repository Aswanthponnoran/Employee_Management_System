<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        return [
            'department_id' => Department::factory(),
            'name'          => fake()->name($gender),
            'email'         => fake()->unique()->safeEmail(),
            'phone'         => '9' . fake()->numerify('#########'),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-21 years')->format('Y-m-d'),
            'gender'        => $gender,
            'address'       => fake()->address(),
            'photo'         => null,
        ];
    }
}
