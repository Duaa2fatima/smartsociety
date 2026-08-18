<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('admin can log in with valid bcrypt credentials and is redirected to admin dashboard', function () {
    $response = $this->post('/login', [
        'email' => 'admin@smartsociety.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticated();
});

test('resident can log in with valid bcrypt credentials and is redirected to resident dashboard', function () {
    $response = $this->post('/login', [
        'email' => 'john@smartsociety.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('resident.dashboard'));
    $this->assertAuthenticated();
});

test('security guard can log in with valid bcrypt credentials and is redirected to security terminal', function () {
    $response = $this->post('/login', [
        'email' => 'guard@smartsociety.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('security.terminal'));
    $this->assertAuthenticated();
});

test('staff member can log in with valid bcrypt credentials and is redirected to helpdesk', function () {
    $response = $this->post('/login', [
        'email' => 'technician@smartsociety.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('admin.helpdesk'));
    $this->assertAuthenticated();
});

test('login fails gracefully with invalid password without throwing bcrypt exception', function () {
    $response = $this->from('/login')->post('/login', [
        'email' => 'admin@smartsociety.com',
        'password' => 'wrongpassword',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('inactive user is blocked from logging in', function () {
    $user = User::where('email', 'john@smartsociety.com')->first();
    $user->update(['is_active' => false]);

    $response = $this->from('/login')->post('/login', [
        'email' => 'john@smartsociety.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('unauthenticated visitor cannot access protected portals', function () {
    $this->get('/admin/dashboard')->assertRedirect(route('login'));
    $this->get('/resident/dashboard')->assertRedirect(route('login'));
    $this->get('/security/terminal')->assertRedirect(route('login'));
    $this->get('/profile')->assertRedirect(route('login'));
});

test('resident is blocked from accessing admin dashboard and redirected to resident dashboard', function () {
    $resident = User::where('role', 'resident')->first();

    $response = $this->actingAs($resident)->get('/admin/dashboard');

    $response->assertRedirect(route('resident.dashboard'));
    $response->assertSessionHas('error');
});

test('resident is blocked from accessing security terminal and redirected to resident dashboard', function () {
    $resident = User::where('role', 'resident')->first();

    $response = $this->actingAs($resident)->get('/security/terminal');

    $response->assertRedirect(route('resident.dashboard'));
    $response->assertSessionHas('error');
});

test('security guard is blocked from accessing admin dashboard and redirected to security terminal', function () {
    $guard = User::where('role', 'security')->first();

    $response = $this->actingAs($guard)->get('/admin/dashboard');

    $response->assertRedirect(route('security.terminal'));
    $response->assertSessionHas('error');
});

test('backdoor quick demo login route is removed and returns 404', function () {
    $this->get('/demo-login/admin')->assertStatus(404);
    $this->get('/demo-login/resident')->assertStatus(404);
});

test('authenticated user can log out successfully', function () {
    $admin = User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->post('/logout');

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('authenticated user can switch profile to another role', function () {
    $admin = User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->get(route('profile.switch', 'resident'));

    $response->assertRedirect(route('resident.dashboard'));
    expect(auth()->user()->role)->toBe('resident');
});

test('unauthenticated visitor cannot access switch profile route', function () {
    $response = $this->get(route('profile.switch', 'admin'));

    $response->assertRedirect(route('login'));
});
