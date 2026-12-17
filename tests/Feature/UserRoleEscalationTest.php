<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserRoleEscalationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_manager_cannot_assign_a_role_that_grants_user_management(): void
    {
        $permission = Permission::create([
            'name' => 'manage_users',
            'label' => 'Manage users',
            'group' => 'Administration',
        ]);
        $managerRole = $this->createRole('user_manager');
        $managerRole->permissions()->attach($permission);
        $privilegedRole = $this->createRole('user_manager_delegate');
        $privilegedRole->permissions()->attach($permission);
        $manager = User::factory()->create();
        $manager->roles()->attach($managerRole);

        Gate::define('manage_users', fn (User $user): bool => $user->hasPermission('manage_users'));

        $this->actingAs($manager)
            ->post(route('admin.users.store'), [
                'name' => 'New account',
                'email' => 'new@example.test',
                'password' => 'safe-password',
                'roles' => [$privilegedRole->id],
            ])
            ->assertSessionHasErrors('roles.0');

        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }

    public function test_non_superadmin_cannot_change_own_roles_or_edit_superadmin(): void
    {
        $actor = User::factory()->create();
        $regularRole = $this->createRole('staff');
        $replacementRole = $this->createRole('another_staff');
        $actor->roles()->attach($regularRole);
        Gate::define('manage_users', fn (User $user): bool => $user->is($actor));

        $this->actingAs($actor)
            ->put(route('admin.users.update', $actor), [
                'name' => $actor->name,
                'email' => $actor->email,
                'roles' => [$replacementRole->id],
            ])
            ->assertForbidden();

        $superadminRole = $this->createRole('superadmin');
        $superadmin = User::factory()->create();
        $superadmin->roles()->attach($superadminRole);

        $this->actingAs($actor)
            ->put(route('admin.users.update', $superadmin), [
                'name' => 'Changed name',
                'email' => $superadmin->email,
                'roles' => [$regularRole->id],
            ])
            ->assertForbidden();
    }

    private function createRole(string $name): Role
    {
        return Role::create([
            'name' => $name,
            'label' => ucfirst(str_replace('_', ' ', $name)),
        ]);
    }
}
