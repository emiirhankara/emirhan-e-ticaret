<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Clean session before each test
    session()->flush();
});

test('requesting code for non-existent email returns error', function () {
    $response = $this->postJson(route('password.send-code'), [
        'email' => 'doesnotexist@example.com',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => false,
                 'message' => 'Bu e-posta adresiyle kayıtlı bir kullanıcı bulunamadı.',
             ]);
});

test('requesting code for registered user generates code and stores in session', function () {
    $user = User::factory()->create([
        'email' => 'registered@example.com',
    ]);

    $response = $this->postJson(route('password.send-code'), [
        'email' => 'registered@example.com',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => true,
             ]);

    $this->assertEquals('registered@example.com', session('reset_email'));
    $this->assertNotEmpty(session('reset_code'));
    $this->assertFalse(session('reset_code_verified'));
});

test('verifying invalid code returns error', function () {
    session([
        'reset_email' => 'registered@example.com',
        'reset_code' => 12345,
        'reset_code_expires_at' => now()->addMinutes(15),
    ]);

    $response = $this->postJson(route('password.verify-code'), [
        'code' => '99999', // wrong code
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => false,
                 'message' => 'Girdiğiniz kod hatalı. Lütfen kontrol edip tekrar deneyin.',
             ]);

    $this->assertNotTrue(session('reset_code_verified'));
});

test('verifying correct code sets verified in session', function () {
    session([
        'reset_email' => 'registered@example.com',
        'reset_code' => 12345,
        'reset_code_expires_at' => now()->addMinutes(15),
    ]);

    $response = $this->postJson(route('password.verify-code'), [
        'code' => '12345',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => true,
             ]);

    $this->assertTrue(session('reset_code_verified'));
});

test('resetting password updates database and clears session', function () {
    $user = User::factory()->create([
        'email' => 'registered@example.com',
        'password' => Hash::make('old_password'),
    ]);

    session([
        'reset_email' => 'registered@example.com',
        'reset_code' => 12345,
        'reset_code_expires_at' => now()->addMinutes(15),
        'reset_code_verified' => true,
    ]);

    $response = $this->postJson(route('password.update-password'), [
        'password' => 'new_password_123',
        'password_confirmation' => 'new_password_123',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => true,
             ]);

    // Check database
    $user->refresh();
    $this->assertTrue(Hash::check('new_password_123', $user->password));

    // Session must be cleared
    $this->assertNull(session('reset_email'));
    $this->assertNull(session('reset_code'));
    $this->assertNull(session('reset_code_verified'));
});
