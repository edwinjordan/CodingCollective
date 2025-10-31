<?php

namespace Tests\Feature\Transaction;

use Tests\TestCase;
use Tests\Traits\AuthenticatesUsers;
use Tests\Traits\CreatesTransactions;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionManagementTest extends TestCase
{
    use RefreshDatabase, AuthenticatesUsers, CreatesTransactions;

    /** @test */
    public function authenticated_user_can_get_all_transactions()
    {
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
                ]
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Transaksi berhasil diambil'
            ]);

        // Should only return active transactions
        $responseData = $response->json();
        $this->assertCount(3, $responseData['data']);

    }


    /** @test */
    public function authenticated_user_can_create_transaction()
    {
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
                    'id', 'amount', 'user_id', 'status', 'created_at', 'updated_at'
                ]
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'data' => [
                    'amount' => 10000,
                    'user_id' => $data['user']->id,
                    'status' => 'pending'
                ]
            ]);

        $this->assertDatabaseHas('transactions', [
            'amount' => 5000,
            'user_id' => $data['user']->id,
            'status' => 'pending'
        ]);
    }

   
    /** @test */
    public function user_cannot_create_transaction_with_invalid_data()
    {
        $data = $this->createUserWithToken();

        $invalidData = [
            'amount' => -100, // invalid
            'status' => 'invalid_status' // invalid
        ];

        $response = $this->postJson('/api/transactions', $invalidData, $data['headers']);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount', 'status']);
    }

    
    /** @test */
    public function authenticated_user_can_view_transaction_detail()
    {
        $data = $this->createUserWithToken();
        $transaction = $this->createTransaction();

        $response = $this->getJson("/api/transactions/{$transaction->id}", $data['headers']);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id', 'amount', 'user_id', 'status', 'created_at', 'updated_at'
                ]
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Transaksi berhasil diambil',
                'data' => [
                    'id' => $transaction->id,
                    'amount' => $transaction->amount,
                    'user_id' => $transaction->user_id,
                    'status' => $transaction->status
                ]
            ]);
    }

    /** @test */
    public function authenticated_user_can_update_transaction()
    {
        $data = $this->createUserWithToken();
        $transaction = $this->createTransaction([
            'amount' => 10000,
            'user_id' => $data['user']->id,
            'status' => 'pending'
        ]);

        $updateData = [
            'amount' => 15000,
            'status' => 'completed'
        ];

        $response = $this->putJson("/api/transactions/{$transaction->id}", $updateData, $data['headers']);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Transaksi berhasil diperbarui',
                'data' => [
                    'id' => $transaction->id,
                    'amount' => 15000,
                    'user_id' => $data['user']->id,
                    'status' => 'completed'
                ]
            ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'amount' => 15000,
            'user_id' => $data['user']->id,
            'status' => 'completed'
        ]);
    }


    /** @test */
    public function user_cannot_update_transaction_with_invalid_data()
    {
        $data = $this->createUserWithToken();
        $transaction = $this->createTransaction();

        $invalidData = [
            'amount' => -100, // invalid
            'status' => 'invalid_status' // invalid
        ];

        $response = $this->putJson("/api/transactions/{$transaction->id}", $invalidData, $data['headers']);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount', 'status']);
    }


}