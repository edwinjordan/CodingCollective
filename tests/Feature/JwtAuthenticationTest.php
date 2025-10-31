<?php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('returns error when token is not provided', function () {
    $response = $this->getJson('/api/auth/me');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Token tidak ditemukan. Silakan login terlebih dahulu.',
            'error' => 'token_not_found'
        ]);
});

test('returns error when token is invalid', function () {
    // Create a malformed JWT token (3 parts separated by dots but invalid)
    $invalidToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c';
    
    $response = $this->getJson('/api/auth/me', [
        'Authorization' => 'Bearer ' . $invalidToken
    ]);

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
        ])
        ->assertJsonPath('error', function ($error) {
            return in_array($error, ['token_invalid', 'token_not_found', 'unauthorized']);
        });
});

test('returns error when accessing protected route without token', function () {
    $response = $this->getJson('/api/transactions');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Token tidak ditemukan. Silakan login terlebih dahulu.'
        ]);
});

test('returns error when accessing profile without token', function () {
    $response = $this->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'error' => 'token_not_found'
        ]);
});
