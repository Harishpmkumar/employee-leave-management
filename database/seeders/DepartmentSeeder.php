<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Human Resources',
            'Information Technology',
            'Finance',
            'Sales',
            'Marketing',
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['name' => $department],
                [
                    'status' => true,
                ]
            );
        }
    }
}
