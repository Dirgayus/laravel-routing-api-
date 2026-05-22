<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiAdditionalTasksTest extends TestCase
{
    protected $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storagePath = storage_path('app/customers.json');

        if (file_exists($this->storagePath)) {
            @unlink($this->storagePath);
        }

        $data = [
            ['id' => 1, 'name' => 'Budi', 'city' => 'Jakarta'],
            ['id' => 2, 'name' => 'Siti', 'city' => 'Bandung'],
            ['id' => 3, 'name' => 'Andi', 'city' => 'Jakarta'],
        ];

        @mkdir(dirname($this->storagePath), 0755, true);
        file_put_contents($this->storagePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    protected function tearDown(): void
    {
        if (file_exists($this->storagePath)) {
            @unlink($this->storagePath);
        }

        parent::tearDown();
    }

    public function test_get_product_with_highest_price()
    {
        $response = $this->getJson('/api/products/max-price');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Laptop');
    }

    public function test_get_product_with_lowest_stock()
    {
        $response = $this->getJson('/api/products/min-stock');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Mouse');
    }

    public function test_search_customers_by_city()
    {
        $response = $this->getJson('/api/customers/search?city=jakarta');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');
    }

    public function test_get_transactions_by_customer_name()
    {
        $response = $this->getJson('/api/transactions/customer/Budi');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');
    }
}