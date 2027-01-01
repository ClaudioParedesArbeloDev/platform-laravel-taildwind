<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard/perfil')->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/dashboard/update', ['name' => 'grace', 'username' => 'grace'])
        ->assertSessionHasNoErrors();

    $user->refresh();
    expect($user->name)->toBe('Grace')
        ->and($user->username)->toBe('grace')
        ->and(Hash::check('password', $user->password))->toBeTrue();
});

test('password can be updated from the profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/dashboard/update', [
            'name' => $user->name,
            'username' => 'grace',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHasNoErrors();

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});
