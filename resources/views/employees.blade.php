<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-800">Staff Directory</h2>
            <div class="flex gap-2">
                @if ($canManageEmployees)
                    <a href="{{ route('roles.index') }}" class="rounded border border-green-200 bg-green-50 px-3 py-2 text-sm font-semibold text-green-800 hover:bg-green-100">Manage Roles</a>
                @endif
                <a href="{{ route('dashboard') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Dashboard</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <p class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">{{ session('success') }}</p>
            @endif
            @if ($errors->any())
                <ul class="list-disc rounded border border-red-200 bg-red-50 px-4 py-3 pl-8 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($canManageEmployees)
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">Create Employee Account</h3>
                    <form method="POST" action="{{ route('employees.store') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        @csrf
                        <input name="name" value="{{ old('name') }}" required placeholder="Employee name" class="rounded border-gray-300 text-sm">
                        <input name="email" type="email" value="{{ old('email') }}" required placeholder="Email" class="rounded border-gray-300 text-sm">
                        <select name="role_id" required class="rounded border-gray-300 text-sm">
                            <option value="">Assign role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <input name="password" type="password" required minlength="8" placeholder="Temporary password" class="rounded border-gray-300 text-sm">
                        <input name="password_confirmation" type="password" required minlength="8" placeholder="Confirm password" class="rounded border-gray-300 text-sm">
                        <button class="rounded bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Create account</button>
                    </form>
                </section>
            @endif

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-gray-100 p-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Staff Directory</h3>
                        <p class="mt-1 text-sm text-gray-500">Removing a staff member deactivates their account and preserves business history.</p>
                    </div>
                    <nav class="flex gap-2" aria-label="Staff account status">
                        <a href="{{ route('employees.index', ['status' => 'active']) }}"
                           @class(['rounded border px-3 py-2 text-sm font-semibold', 'border-green-700 bg-green-700 text-white' => $status === 'active', 'border-gray-300 bg-white text-gray-700' => $status !== 'active'])>Active</a>
                        <a href="{{ route('employees.index', ['status' => 'inactive']) }}"
                           @class(['rounded border px-3 py-2 text-sm font-semibold', 'border-green-700 bg-green-700 text-white' => $status === 'inactive', 'border-gray-300 bg-white text-gray-700' => $status !== 'inactive'])>Removed</a>
                    </nav>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($employees as $employee)
                        <div class="flex flex-col gap-4 p-5 xl:flex-row xl:items-center xl:justify-between">
                            @if ($canManageEmployees && $status === 'active')
                                <form method="POST" action="{{ route('employees.update', $employee) }}" class="grid flex-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                    @csrf
                                    @method('PATCH')
                                    <input name="name" value="{{ $employee->name }}" required aria-label="Employee name" class="rounded border-gray-300 text-sm">
                                    <input name="email" type="email" value="{{ $employee->email }}" required aria-label="Employee email" class="rounded border-gray-300 text-sm">
                                    <select name="role_id" required aria-label="Employee role" class="rounded border-gray-300 text-sm">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" @selected($employee->role_id === $role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1" @checked($employee->is_active) class="rounded border-gray-300 text-green-700">
                                        Active
                                    </label>
                                    <input name="password" type="password" minlength="8" placeholder="New password (optional)" class="rounded border-gray-300 text-sm">
                                    <input name="password_confirmation" type="password" minlength="8" placeholder="Confirm new password" class="rounded border-gray-300 text-sm">
                                    <button class="rounded border border-green-200 bg-green-50 px-3 py-2 text-sm font-semibold text-green-800 hover:bg-green-100 xl:col-span-2">Save account</button>
                                </form>
                            @else
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-gray-900">{{ $employee->name }}</p>
                                    <p class="mt-1 text-sm text-gray-600">{{ $employee->email }}</p>
                                    <p class="mt-1 text-xs text-gray-500">{{ $employee->role->name }} · {{ $employee->is_active ? 'Active' : 'Removed' }}</p>
                                </div>
                            @endif

                            @if ($status === 'active')
                                @if (! auth()->user()->is($employee) && ($employee->role?->slug !== 'owner' || $canManageEmployees))
                                    <form method="POST" action="{{ route('employees.archive', $employee) }}">
                                        @csrf
                                        <button type="submit" class="w-full rounded border border-red-200 bg-white px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50 xl:w-auto">Remove from directory</button>
                                    </form>
                                @endif
                            @else
                                <form method="POST" action="{{ route('employees.restore', $employee) }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded border border-green-200 bg-green-50 px-3 py-2 text-sm font-semibold text-green-800 hover:bg-green-100 xl:w-auto">Restore to directory</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="p-5 text-sm text-gray-500">{{ $status === 'active' ? 'No active employee accounts.' : 'No removed employee accounts.' }}</p>
                    @endforelse
                </div>
                @if ($employees->hasPages())
                    <div class="border-t border-gray-100 px-5 py-3">{{ $employees->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
