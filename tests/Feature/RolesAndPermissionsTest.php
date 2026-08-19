<?php

use App\Livewire\Roles;
use App\Livewire\Users;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
});

it('redirects guests away from the users page', function () {
    $this->get(route('users.index'))->assertRedirect(route('login'));
});

it('allows an admin to view the users page', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Users::class)
        ->assertSuccessful();
});

it('allows an admin to create a user', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('openCreate')
        ->set('name', 'New User')
        ->set('email', 'new@example.com')
        ->set('password', 'password123')
        ->set('role', 'User')
        ->call('save')
        ->assertHasNoErrors();

    expect(User::where('email', 'new@example.com')->exists())->toBeTrue()
        ->and(User::where('email', 'new@example.com')->first()->hasRole('User'))->toBeTrue();
});

it('allows an admin to edit a user', function () {
    $admin = User::where('email', 'admin@example.com')->first();
    $user = User::where('email', 'test@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('openEdit', $user->id)
        ->set('name', 'Updated Name')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->name)->toBe('Updated Name');
});

it('allows an admin to delete a user', function () {
    $admin = User::where('email', 'admin@example.com')->first();
    $user = User::where('email', 'test@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('delete', $user->id);

    expect(User::find($user->id))->toBeNull();
});

it('does not allow a user to delete their own account', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('delete', $admin->id);

    expect(User::find($admin->id))->not->toBeNull();
});

it('allows an admin to view the roles page', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Roles::class)
        ->assertSuccessful();
});

it('allows an admin to create a role', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    Livewire::actingAs($admin)
        ->test(Roles::class)
        ->call('openCreate')
        ->set('name', 'Editor')
        ->set('permissions', ['users.view'])
        ->call('save')
        ->assertHasNoErrors();

    $role = Role::where('name', 'Editor')->first();
    expect($role)->not->toBeNull()
        ->and($role->hasPermissionTo('users.view'))->toBeTrue();
});

it('allows an admin to edit a role', function () {
    $admin = User::where('email', 'admin@example.com')->first();
    $role = Role::where('name', 'User')->first();

    Livewire::actingAs($admin)
        ->test(Roles::class)
        ->call('openEdit', $role->id)
        ->set('name', 'Subscriber')
        ->call('save')
        ->assertHasNoErrors();

    expect(Role::where('name', 'Subscriber')->exists())->toBeTrue();
});

it('does not allow deleting the Admin role', function () {
    $admin = User::where('email', 'admin@example.com')->first();
    $role = Role::where('name', 'Admin')->first();

    Livewire::actingAs($admin)
        ->test(Roles::class)
        ->call('delete', $role->id);

    expect(Role::where('name', 'Admin')->exists())->toBeTrue();
});
