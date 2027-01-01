<?php

use App\Models\User;
use Illuminate\Support\Facades\Http;

function fakeAuth0(array $claims): void
{
    Http::preventStrayRequests();
    Http::fake([
        '*/oauth/token' => Http::response(['access_token' => 'test-token']),
        '*/userinfo' => Http::response($claims + [
            'email' => 'ada@example.com',
            'name' => 'Someone Else',
            'nickname' => 'someone',
        ]),
    ]);
}

// A callback as it arrives after this browser started the login.
function auth0Callback(): mixed
{
    return test()->withSession(['auth0_state' => 'expected-state']);
}

dataset('unverified claims', [
    'not verified' => [['email_verified' => false]],
    'not verified, as text' => [['email_verified' => 'false']],
    'claim missing' => [[]],
]);

test('an unverified email can not sign in to an existing account', function (array $claims) {
    $user = User::factory()->create(['email' => 'ada@example.com', 'name' => 'ada']);
    fakeAuth0($claims);

    auth0Callback()
        ->followingRedirects()
        ->get('/auth0-callback?code=abc&state=expected-state')
        ->assertSee('Tu email no está verificado');

    $this->assertGuest();
    expect($user->fresh()->name)->toBe('Ada');
})->with('unverified claims');

test('an unverified email does not create an account', function (array $claims) {
    fakeAuth0($claims);

    auth0Callback()->get('/auth0-callback?code=abc&state=expected-state')->assertRedirect('/login');

    $this->assertGuest();
    expect(User::count())->toBe(0);
})->with('unverified claims');

test('a verified email signs in to its account', function () {
    $user = User::factory()->create(['email' => 'ada@example.com']);
    fakeAuth0(['email_verified' => true]);

    auth0Callback()->get('/auth0-callback?code=abc&state=expected-state')->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('login sends a state and keeps it in the session', function () {
    $response = $this->get('/auth0-login');

    $state = session('auth0_state');
    expect($state)->toBeString()->not->toBeEmpty();
    $response->assertRedirectContains('https://tenant.example.test/authorize?')
        ->assertRedirectContains('state='.$state);
});

test('a callback with the wrong state is rejected', function (string $query) {
    fakeAuth0(['email_verified' => true]);

    auth0Callback()->get('/auth0-callback?code=abc'.$query)->assertRedirect('/login');

    $this->assertGuest();
    Http::assertNothingSent();
})->with([
    'missing' => '',
    'different' => '&state=other-state',
    'not a string' => '&state[]=expected-state',
]);

test('a callback is rejected when this browser never started a login', function () {
    fakeAuth0(['email_verified' => true]);

    $this->get('/auth0-callback?code=abc&state=expected-state')->assertRedirect('/login');

    $this->assertGuest();
    Http::assertNothingSent();
});
