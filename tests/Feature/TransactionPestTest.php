<?php

use App\Models\Transaction;
use App\Models\User;
use Tests\Traits\AuthenticatesUsers;
use Tests\Traits\CreatesTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;

uses(RefreshDatabase::class, AuthenticatesUsers::class, CreatesTransactions::class);

beforeEach(function () {
    // Set JWT configuration for testing
    Config::set('jwt.secret', 'testing_jwt_secret_key_for_phpunit_tests');
    Config::set('jwt.ttl', 60);
    Config::set('jwt.refresh_ttl', 20160);
});

test('authenticated user can get all transactions', function () {
    $data = $this->createUserWithToken();
    
    Transaction::factory()->count(5)->create();
    
    $response = $this->getJson('/api/transactions', $data['headers']);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id', 'amount', 'user_id', 'status', 'created_at', 'updated_at'
                ]
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total'
            ]
        ])
        ->assertJson([
            'success' => true,
            'message' => 'Transaksi berhasil diambil'
        ]);

    // Should return paginated transactions
    $responseData = $response->json();
    expect($responseData['data'])->toHaveCount(5);
    expect($responseData['meta']['total'])->toBe(5);


});

test('authenticated user can create transaction', function () {
    $data = $this->createUserWithToken();

    $menuData = [
         'user_id' => User::factory()->create()->id,
         'amount' => 5000,
         'status' => 'pending'
    ];

    $response = $this->postJson('/api/transactions', $menuData, $data['headers']);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id', 'amount', 'status', 'created_at', 'updated_at'
            ]
        ])
        ->assertJson([
            'success' => true,
            'message' => 'Transaksi berhasil dibuat',
            'data' => [
                'amount' => 5000,
                'status' => 'pending'
            ]
        ]);

    $this->assertDatabaseHas('transactions', [
        'amount' => 5000,
        'status' => 'pending',
    ]);
});

test('user cannot create transaction with invalid data', function () {
    $data = $this->createUserWithToken();

    $invalidData = [
        'amount' => -100, // invalid
        'status' => 'invalid_status' // invalid
    ];

    $response = $this->postJson('/api/transactions', $invalidData, $data['headers']);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['amount', 'status']);
});

test('authenticated user can delete transaction', function () {
    $data = $this->createUserWithToken();
    $transaction = $this->createTransaction();

    $response = $this->deleteJson("/api/transactions/{$transaction->id}", [], $data['headers']);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus'
        ]);

    $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
});
