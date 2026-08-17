<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('unauthenticated visitor is redirected to login page', function () {
    $response = $this->get('/');
    $response->assertRedirect(route('login'));
});

test('login page loads with 200 status', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

test('admin can access executive dashboard', function () {
    $admin = User::where('role', 'admin')->first();
    $response = $this->actingAs($admin)->get('/admin/dashboard');
    $response->assertStatus(200);
});

test('resident can access personal dashboard and passes', function () {
    $resident = User::where('role', 'resident')->first();
    $response = $this->actingAs($resident)->get('/resident/dashboard');
    $response->assertStatus(200);
});

test('security guard can access gate terminal and verification', function () {
    $guard = User::where('role', 'security')->first();
    $response = $this->actingAs($guard)->get('/security/terminal');
    $response->assertStatus(200);
});
