<?php

namespace App\Services;

use App\Repositories\TransactionRepository;
use App\Models\Transaction;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TransactionService
{

    protected TransactionRepository $transactionRepository;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }

    public function getAll(): LengthAwarePaginator
    {
       
        return $this->transactionRepository->paginate(10);
    }

    /**
     * Search transactions by status
     */
    public function searchByStatus(string $status): Collection
    {
        return $this->transactionRepository->searchByStatus($status);
    }

     /**
     * Create new transaction
     */
    public function create(array $data): Transaction
    {
        return $this->transactionRepository->create($data);
    }

    /**
     * Update menu
     */
    public function update(Transaction $transaction, array $data): Transaction
    {
        $this->transactionRepository->update($transaction, $data);
        return $transaction;
    }

    /**
     * Delete menu
     */
    public function delete(Transaction $transaction): bool
    {
        return $this->transactionRepository->delete($transaction);
    }

}