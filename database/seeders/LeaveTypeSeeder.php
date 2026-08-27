<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Casual Leave',
                'days_allowed' => 12,
            ],
            [
                'name' => 'Sick Leave',
                'days_allowed' => 8,
            ],
            [
                'name' => 'Earned Leave',
                'days_allowed' => 20,
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::updateOrCreate(
                ['name' => $leaveType['name']],
                [
                    'days_allowed' => $leaveType['days_allowed'],
                    'status' => true,
                ]
            );
        }
    }
}
