<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a user assigned to one of the system roles seeded by the roles migration
     * (owner, cashier, inventory, technical, customer).
     */
    protected function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::query()->where('slug', $slug)->firstOrFail();

        return User::factory()->create(array_merge(['role_id' => $role->id], $attributes));
    }
}
