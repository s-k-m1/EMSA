<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'employees' => Employee::count(),
            'departments' => Department::count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
            'present_today' => Attendance::whereDate('date', today())->where('status', 'present')->count(),
            'hr_users' => User::where('role', User::ROLE_HR)->count(),
        ];

        $recentLeaves = LeaveRequest::with(['employee.user', 'employee.department'])
            ->latest()
            ->take(5)
            ->get();

        $recentEmployees = Employee::with(['user', 'department'])
            ->latest()
            ->take(5)
            ->get();

        if ($user->isEmployee() && $user->employee) {
            $employee = $user->employee;

            $stats = [
                'my_leaves' => $employee->leaveRequests()->count(),
                'pending_leaves' => $employee->leaveRequests()->where('status', 'pending')->count(),
                'approved_leaves' => $employee->leaveRequests()->where('status', 'approved')->count(),
                'attendance_this_month' => $employee->attendances()
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->where('status', 'present')
                    ->count(),
            ];

            $recentLeaves = $employee->leaveRequests()->latest()->take(5)->get();
            $recentEmployees = collect();
        }

        return view('dashboard', compact('stats', 'recentLeaves', 'recentEmployees'));
    }
}
