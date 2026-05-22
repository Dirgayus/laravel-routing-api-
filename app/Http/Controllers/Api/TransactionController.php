<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class TransactionController extends Controller
{
    protected function transactions(): array
    {
        return [
            [
                'id' => 1,
                'customer' => 'Budi',
                'total' => 1500000,
                'items' => [
                    ['name' => 'Laptop Stand', 'qty' => 1],
                ],
            ],
            [
                'id' => 2,
                'customer' => 'Siti',
                'total' => 275000,
                'items' => [
                    ['name' => 'Mouse', 'qty' => 1],
                    ['name' => 'Keyboard', 'qty' => 1],
                ],
            ],
            [
                'id' => 3,
                'customer' => 'Budi',
                'total' => 3500000,
                'items' => [
                    ['name' => 'Monitor', 'qty' => 1],
                ],
            ],
        ];
    }

    public function byCustomer(string $name)
    {
        $transactions = array_values(array_filter($this->transactions(), function ($transaction) use ($name) {
            return strcasecmp((string) ($transaction['customer'] ?? ''), $name) === 0;
        }));

        return response()->json([
            'success' => true,
            'message' => 'Transactions filtered by customer name',
            'data' => $transactions,
        ]);
    }
}