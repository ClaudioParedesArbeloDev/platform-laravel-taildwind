<?php

use App\Models\Role;
use App\Models\User;

test('guests can not open the admin panel', function () {
    $this->get('/pages/dashboard/admin')->assertRedirect(route('login'));
});

test('users without the admin role can not open the admin panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/pages/dashboard/admin')->assertForbidden();
});

test('admins can open the admin panel', function () {
    $user = User::factory()->create();

    $role = new Role;
    $role->name = 'admin';
    $role->save();
    $user->roles()->attach($role);

    $this->actingAs($user)->get('/pages/dashboard/admin')->assertOk();
});
