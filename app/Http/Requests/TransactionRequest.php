<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422)
        );
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'status' => [
                'required',
                Rule::in(['pending', 'completed', 'failed']),
            ],
        ];
    }

     /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'User ID wajib diisi',
            'user_id.exists' => 'User tidak ditemukan',
            'amount.required' => 'Jumlah transaksi wajib diisi',
            'amount.numeric' => 'Jumlah transaksi harus berupa angka',
            'amount.min' => 'Jumlah transaksi minimal 0',
            'status.required' => 'Status transaksi wajib diisi',
            'status.in' => 'Status transaksi tidak valid',
        ];
    }
}
