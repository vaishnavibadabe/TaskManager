<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Department;
class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'HR',
            'Development',
            'Marketing',
            'Sales',
            'Management',
            'Finance',
            'Operations',
            'Legal',
            'Support',
            'IT',
            'Product Management',
            'Design',
            'Quality Assurance',
            'Admin',
            'Procurement',
            'Business Development',
            'R&D',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate([
                'name' => $name,
                'status' => 'active',
            ]);
        }
    }
}
