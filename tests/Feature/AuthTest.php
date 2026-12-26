<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('guests are redirected from the dashboard to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('a user can register', function () {
    $this->post('/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticated();
    expect(User::where('email', 'jane@example.com')->exists())->toBeTrue();
});

test('registration requires a unique email and a confirmed password', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->from('/register')
        ->post('/register', [
            'name' => 'Someone',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'password_confirmation' => 'mismatch',
        ])
        ->assertRedirect('/register')
        ->assertSessionHasErrors(['email', 'password']);
});

test('a user can log in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'login@example.com']);

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

test('login fails with an invalid password', function () {
    User::factory()->create(['email' => 'login@example.com']);

    $this->from('/login')
        ->post('/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a user can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
});

test('a password reset link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'reset@example.com']);

    $this->post('/forgot-password', ['email' => 'reset@example.com'])
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('a password can be reset with a valid token', function () {
    $user = User::factory()->create(['email' => 'reset@example.com']);
    $token = Password::createToken($user);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => 'reset@example.com',
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertRedirect('/login');

    $this->assertTrue(
        Hash::check('new-password-123', $user->fresh()->password)
    );
});

test('newly registered users get the user role', function () {
    $this->post('/register', [
        'name' => 'Plain User',
        'email' => 'plain@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    expect(User::where('email', 'plain@example.com')->first()->role->value)->toBe('user');
});
