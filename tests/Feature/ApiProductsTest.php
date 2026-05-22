<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiProductsTest extends TestCase
{
    public function test_get_products_returns_json()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                ['id', 'name', 'price']
            ]);
    }
}
