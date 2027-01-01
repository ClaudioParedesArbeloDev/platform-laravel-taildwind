<?php

use App\Models\User;

dataset('external targets', [
    'another site' => 'https://evil.example/login',
    'protocol relative' => '//evil.example',
    'backslashes' => '/\\evil.example',
    'tab inside' => "/\t/evil.example",
    'userinfo trick' => 'http://localhost@evil.example',
    'script url' => 'javascript:alert(1)',
]);

function logIn(string $redirect)
{
    $user = User::factory()->create();

    return test()->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'redirect' => $redirect,
    ]);
}

test('login never redirects to another site', function (string $target) {
    logIn($target)->assertRedirect(route('dashboard'));
})->with('external targets');

test('login follows a redirect to a page of this site', function () {
    logIn(url('/cursos'))->assertRedirect(url('/cursos'));
});

test('login follows a relative path', function () {
    logIn('/cursos')->assertRedirect(url('/cursos'));
});

test('registration never redirects to another site', function (string $target) {
    $this->post('/users', registrationData(['redirect' => $target]))
        ->assertRedirect(route('success'));
})->with('external targets');

test('registration follows a redirect to a page of this site', function () {
    $this->post('/users', registrationData(['redirect' => url('/cursos')]))
        ->assertRedirect(url('/cursos'));
});
