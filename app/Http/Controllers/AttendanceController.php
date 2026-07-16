<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $query = Attendance::with(['employee.user', 'employee.department']);

        if ($user->isEmployee() && $user->employee) {
            $query->where('employee_id', $user->employee->id);
        }

        if ($date = $request->date('date')) {
            $query->whereDate('date', $date);
        }

        if ($employeeId = $request->integer('employee_id')) {
            $query->where('employee_id', $employeeId);
        }

        $attendances = $query->latest('date')->paginate(15)->withQueryString();
        $employees = Employee::with('user')->orderBy('employee_code')->get();

        return view('attendances.index', compact('attendances', 'employees'));
    }

    public function create(): View
    {
        $employees = Employee::with('user')->orderBy('employee_code')->get();

        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i', 'after:check_in'],
            'status' => ['required', 'in:present,absent,late,half_day,on_leave'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Attendance::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'date' => $validated['date'],
            ],
            $validated
        );

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully.');
    }

    public function checkIn(): RedirectResponse
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => today(),
            ],
            ['status' => 'present']
        );

        if ($attendance->check_in) {
            return back()->with('error', 'You have already checked in today.');
        }

        $attendance->update([
            'check_in' => now()->format('H:i:s'),
            'status' => now()->format('H') > 9 ? 'late' : 'present',
        ]);

        return back()->with('success', 'Checked in successfully.');
    }

    public function checkOut(): RedirectResponse
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if (! $attendance || ! $attendance->check_in) {
            return back()->with('error', 'Please check in first.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already checked out today.');
        }

        $attendance->update([
            'check_out' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Checked out successfully.');
    }
}
