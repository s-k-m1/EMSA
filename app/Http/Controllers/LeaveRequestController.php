<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $query = LeaveRequest::with(['employee.user', 'employee.department', 'reviewer']);

        if ($user->isEmployee() && $user->employee) {
            $query->where('employee_id', $user->employee->id);
        }

        if ($status = $request->string('status')->trim()) {
            $query->where('status', $status);
        }

        $leaves = $query->latest()->paginate(10)->withQueryString();

        return view('leaves.index', compact('leaves'));
    }

    public function create(): View
    {
        return view('leaves.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $validated = $request->validate([
            'leave_type' => ['required', 'in:sick,casual,annual,unpaid'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        LeaveRequest::create([
            'employee_id' => $employee->id,
            ...$validated,
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully.');
    }

    public function review(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:500'],
        ]);

        $leave->update([
            'status' => $validated['status'],
            'review_note' => $validated['review_note'] ?? null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        if ($validated['status'] === 'approved') {
            $leave->employee->update(['status' => 'on_leave']);
        }

        return back()->with('success', 'Leave request '.$validated['status'].' successfully.');
    }
}
