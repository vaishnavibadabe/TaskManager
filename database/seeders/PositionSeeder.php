<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    { 
        $positions = [
            'Intern',
            'Junior',
            'Mid-level',
            'Senior',
            'Lead',
            'Assistant Manager',
            'Manager',
            'Senior Manager',
            'Team Lead',
            'Technical Architect',
            'Principal Engineer',
            'Product Owner',
            'Project Manager',
            'Director',
            'VP',
            'CTO',
            'CEO'
        ];

        foreach ($positions as $name) {
            Position::firstOrCreate([
                'name' => $name,
                'status' => 'active',
            ]);
        }
    }
}
