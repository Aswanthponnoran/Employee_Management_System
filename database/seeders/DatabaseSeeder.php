<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default administrator account — change the password after first login.
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrator', 'password' => 'password']
        );

        $departments = collect([
            'Human Resources' => 'Recruitment, payroll and employee relations',
            'Engineering'     => 'Software development and infrastructure',
            'Finance'         => 'Accounting, budgeting and reporting',
            'Sales'           => 'Business development and client accounts',
            'Marketing'       => 'Brand, campaigns and communications',
            'Operations'      => 'Facilities, logistics and administration',
        ])->map(fn ($description, $name) => Department::firstOrCreate(
            ['name' => $name],
            ['description' => $description]
        ));

        // Sample employees so search and pagination can be tried right away.
        if (Employee::count() === 0) {
            Employee::factory()
                ->count(35)
                ->sequence(fn ($seq) => ['department_id' => $departments->values()[$seq->index % $departments->count()]->id])
                ->create();
        }
    }
}
