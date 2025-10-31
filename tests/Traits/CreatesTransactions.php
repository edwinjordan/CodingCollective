<?php

namespace Tests\Traits;

use App\Models\Transaction;

trait CreatesTransactions
{
    protected function createTransaction(array $attributes = []): Transaction
    {
        return Transaction::factory()->create($attributes);
    }
}