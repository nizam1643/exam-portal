<?php

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

test('reset password view can be rendered', function () {
    $response = $this->get('/reset-password/token');

    $response->assertStatus(200);
});

test('password can be reset with valid token', function () {
    Event::fake();

    $user = User::factory()->create();

    $token = Password::broker()->createToken($user);

    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect('/login');
    $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    Event::assertDispatched(PasswordReset::class, function ($e) use ($user) {
        return $e->user->id === $user->id;
    });
});

test('password can not be reset with invalid token', function () {
    $user = User::factory()->create();

    $token = 'invalid-token';

    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertFalse(Hash::check('new-password', $user->fresh()->password));
});
