<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Designation;

class DesignationSeeder extends Seeder
{
     /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designations = [
            'Software Engineer',
            'Senior Software Engineer',
            'Backend Developer',
            'Frontend Developer',
            'Full Stack Developer',
            'QA Engineer',
            'DevOps Engineer',
            'UI/UX Designer',
            'Product Manager',
            'Project Manager',
            'HR Executive',
            'HR Manager',
            'Marketing Executive',
            'Sales Executive',
            'Technical Lead',
            'Assistant Manager',
            'Manager',
            'Director',
            'Vice President',
            'Chief Technology Officer',
        ];

        foreach ($designations as $name) {
            Designation::firstOrCreate([
                'name' => $name,
                'status' => 'active',
            ]);
        }
    }
}
