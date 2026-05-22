<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected function products(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 20,
                'price' => 12000000,
            ],
            [
                'id' => 2,
                'name' => 'Keyboard',
                'stock' => 15,
                'price' => 350000,
            ],
            [
                'id' => 3,
                'name' => 'Mouse',
                'stock' => 5,
                'price' => 150000,
            ],
        ];
    }

    public function index()
    {
        return response()->json($this->products());
    }

    public function maxPrice()
    {
        $product = collect($this->products())->sortByDesc('price')->first();

        return response()->json([
            'success' => true,
            'message' => 'Product with highest price',
            'data' => $product,
        ]);
    }

    public function minStock()
    {
        $product = collect($this->products())->sortBy('stock')->first();

        return response()->json([
            'success' => true,
            'message' => 'Product with lowest stock',
            'data' => $product,
        ]);
    }
}
