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

dataset('unverified claims', [
    'not verified' => [['email_verified' => false]],
    'not verified, as text' => [['email_verified' => 'false']],
    'claim missing' => [[]],
]);

test('an unverified email can not sign in to an existing account', function (array $claims) {
    $user = User::factory()->create(['email' => 'ada@example.com', 'name' => 'ada']);
    fakeAuth0($claims);

    $this->followingRedirects()
        ->get('/auth0-callback?code=abc')
        ->assertSee('Tu email no está verificado');

    $this->assertGuest();
    expect($user->fresh()->name)->toBe('Ada');
})->with('unverified claims');

test('an unverified email does not create an account', function (array $claims) {
    fakeAuth0($claims);

    $this->get('/auth0-callback?code=abc')->assertRedirect('/login');

    $this->assertGuest();
    expect(User::count())->toBe(0);
})->with('unverified claims');

test('a verified email signs in to its account', function () {
    $user = User::factory()->create(['email' => 'ada@example.com']);
    fakeAuth0(['email_verified' => true]);

    $this->get('/auth0-callback?code=abc')->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});
