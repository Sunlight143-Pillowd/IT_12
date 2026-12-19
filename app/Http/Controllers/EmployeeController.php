<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->is_active && $actor->isEmployee(), 403);

        $status = $request->query('status', 'active');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'active';
        $employees = User::query()
            ->with('role')
            ->whereHas('role', fn ($query) => $query->where('slug', '!=', 'customer'))
            ->where('is_active', $status === 'active')
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();
        $roles = Role::query()->where('slug', '!=', 'customer')->orderBy('name')->get();
        $canManageEmployees = $actor->hasPermission('employees.manage');

        return view('employees', compact('employees', 'roles', 'status', 'canManageEmployees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $roleIds = Role::query()->where('slug', '!=', 'customer')->pluck('id')->all();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'integer', Rule::in($roleIds)],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Employee account created.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $roleIds = Role::query()->where('slug', '!=', 'customer')->pluck('id')->all();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'integer', Rule::in($roleIds)],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->user()->is($user) && ! $request->boolean('is_active')) {
            return back()->withErrors(['is_active' => 'You cannot deactivate your own account.']);
        }

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'is_active' => $data['is_active'],
        ]);
        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('success', 'Employee account updated.');
    }

    public function archive(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->is_active && $actor->isEmployee(), 403);
        abort_unless($user->isEmployee(), 404);

        if ($actor->is($user)) {
            return back()->withErrors(['employee' => 'You cannot remove your own account from the staff directory.']);
        }

        if ($user->role?->slug === 'owner' && ! $actor->hasPermission('employees.manage')) {
            abort(403);
        }

        $user->update(['is_active' => false]);

        return redirect()
            ->route('employees.index', ['status' => 'active'])
            ->with('success', 'Employee removed from the staff directory. Their account and historical records were preserved.');
    }

    public function restore(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor !== null && $actor->is_active && $actor->isEmployee(), 403);
        abort_unless($user->isEmployee(), 404);

        $user->update(['is_active' => true]);

        return redirect()
            ->route('employees.index', ['status' => 'inactive'])
            ->with('success', 'Employee restored to the staff directory.');
    }
}
