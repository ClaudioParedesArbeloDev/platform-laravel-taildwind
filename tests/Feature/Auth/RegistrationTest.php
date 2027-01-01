<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('registration screen can be rendered', function () {
    $this->get('/users/create')->assertOk();
});

test('new users can register', function () {
    $response = $this->post('/users', registrationData());

    $response->assertSessionHasNoErrors()->assertRedirect(route('success'));

    $user = User::where('email', 'ada@example.com')->firstOrFail();
    expect(Hash::check('secret-password', $user->password))->toBeTrue();
});

test('registration requires the password confirmation to match', function () {
    $response = $this->post('/users', registrationData([
        'password_confirmation' => 'something-else',
    ]));

    $response->assertSessionHasErrors('password');
    expect(User::count())->toBe(0);
});
