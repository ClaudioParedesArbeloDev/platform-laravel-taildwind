<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function registrationData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ada',
        'lastname' => 'Lovelace',
        'address' => 'Calle Falsa 123',
        'phone' => '123456789',
        'email' => 'ada@example.com',
        'dni' => '12345678',
        'date_birth' => '1990-01-01',
        'username' => 'ada',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ], $overrides);
}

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
