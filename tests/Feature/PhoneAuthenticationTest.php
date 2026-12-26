<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;

beforeEach(function () {
    $this->seed(RolesSeeder::class);
});

test('customers can register and log in with a mobile number without an email', function () {
    $this->post(route('register.store'), [
        'name' => 'Test Customer',
        'phone' => '9876543211',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('home'));

    $this->assertDatabaseHas('users', [
        'name' => 'Test Customer',
        'email' => null,
        'phone' => '9876543211',
    ]);

    $user = User::where('phone', '9876543211')->firstOrFail();
    expect($user->hasRole('user'))->toBeTrue();

    $this->post(route('logout'));
    $this->post(route('login.post'), [
        'phone' => '9876543211',
        'password' => 'password',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

test('admins can still log in with their email address', function () {
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'phone' => '9999999999',
        'password' => 'password',
    ]);
    $admin->assignRole('admin');

    $this->post(route('login.post'), [
        'phone' => 'admin@gmail.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.root'));

    $this->assertAuthenticatedAs($admin);
});
