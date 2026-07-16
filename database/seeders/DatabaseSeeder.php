<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@ems.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $hr = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'hr@ems.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_HR,
            'is_active' => true,
        ]);

        $departments = collect([
            ['name' => 'Engineering', 'description' => 'Software development and technical operations'],
            ['name' => 'Human Resources', 'description' => 'Employee relations and recruitment'],
            ['name' => 'Marketing', 'description' => 'Brand management and digital marketing'],
            ['name' => 'Finance', 'description' => 'Financial planning and accounting'],
            ['name' => 'Operations', 'description' => 'Business operations and logistics'],
        ])->map(fn ($dept) => Department::create($dept));

        $employeesData = [
            ['name' => 'John Smith', 'email' => 'john@ems.com', 'code' => 'EMP001', 'dept' => 'Engineering', 'designation' => 'Senior Developer', 'salary' => 75000],
            ['name' => 'Emily Davis', 'email' => 'emily@ems.com', 'code' => 'EMP002', 'dept' => 'Marketing', 'designation' => 'Marketing Manager', 'salary' => 68000],
            ['name' => 'Michael Brown', 'email' => 'michael@ems.com', 'code' => 'EMP003', 'dept' => 'Finance', 'designation' => 'Financial Analyst', 'salary' => 62000],
            ['name' => 'Lisa Wilson', 'email' => 'lisa@ems.com', 'code' => 'EMP004', 'dept' => 'Human Resources', 'designation' => 'HR Coordinator', 'salary' => 55000],
            ['name' => 'David Lee', 'email' => 'david@ems.com', 'code' => 'EMP005', 'dept' => 'Operations', 'designation' => 'Operations Lead', 'salary' => 70000],
            ['name' => 'Anna Garcia', 'email' => 'anna@ems.com', 'code' => 'EMP006', 'dept' => 'Engineering', 'designation' => 'UI/UX Designer', 'salary' => 65000],
        ];

        foreach ($employeesData as $index => $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => User::ROLE_EMPLOYEE,
                'is_active' => true,
            ]);

            $department = $departments->firstWhere('name', $data['dept']);

            $employee = Employee::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'employee_code' => $data['code'],
                'phone' => '+1-555-0'.str_pad((string) ($index + 100), 3, '0', STR_PAD_LEFT),
                'designation' => $data['designation'],
                'date_of_joining' => now()->subMonths(rand(6, 36))->format('Y-m-d'),
                'salary' => $data['salary'],
                'status' => 'active',
                'address' => '123 Business Ave, Suite '.($index + 1).', New York, NY',
            ]);

            for ($i = 0; $i < 5; $i++) {
                $date = now()->subDays($i);
                if ($date->isWeekend()) {
                    continue;
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date->format('Y-m-d'),
                    'check_in' => '09:0'.rand(0, 5).':00',
                    'check_out' => '17:3'.rand(0, 5).':00',
                    'status' => $i === 2 && $index === 0 ? 'late' : 'present',
                ]);
            }

            if ($index < 3) {
                LeaveRequest::create([
                    'employee_id' => $employee->id,
                    'leave_type' => ['sick', 'casual', 'annual'][$index],
                    'start_date' => now()->addDays(5 + $index),
                    'end_date' => now()->addDays(7 + $index),
                    'reason' => 'Personal leave request for family matters.',
                    'status' => $index === 0 ? 'pending' : ($index === 1 ? 'approved' : 'rejected'),
                    'reviewed_by' => $index > 0 ? $hr->id : null,
                    'reviewed_at' => $index > 0 ? now() : null,
                    'review_note' => $index === 2 ? 'Insufficient leave balance.' : null,
                ]);
            }
        }
    }
}
