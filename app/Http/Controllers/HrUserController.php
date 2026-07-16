<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class HrUserController extends Controller
{
    public function index(): View
    {
        $hrUsers = User::where('role', User::ROLE_HR)->latest()->paginate(10);

        return view('hr-users.index', compact('hrUsers'));
    }

    public function create(): View
    {
        return view('hr-users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_HR,
            'is_active' => true,
        ]);

        return redirect()->route('hr-users.index')->with('success', 'HR user created successfully.');
    }

    public function edit(User $hrUser): RedirectResponse|View
    {
        if ($hrUser->role !== User::ROLE_HR) {
            abort(404);
        }

        return view('hr-users.edit', compact('hrUser'));
    }

    public function update(Request $request, User $hrUser): RedirectResponse
    {
        if ($hrUser->role !== User::ROLE_HR) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$hrUser->id],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $hrUser->update($data);

        return redirect()->route('hr-users.index')->with('success', 'HR user updated successfully.');
    }

    public function destroy(User $hrUser): RedirectResponse
    {
        if ($hrUser->role !== User::ROLE_HR) {
            abort(404);
        }

        $hrUser->delete();

        return redirect()->route('hr-users.index')->with('success', 'HR user deleted successfully.');
    }
}
