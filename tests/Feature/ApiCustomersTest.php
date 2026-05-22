<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiCustomersTest extends TestCase
{
    protected $storagePath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->storagePath = storage_path('app/customers.json');
        if (file_exists($this->storagePath)) {
            @unlink($this->storagePath);
        }
        // seed one customer
        $data = [[ 'id' => 1, 'name' => 'Budi', 'city' => 'Jakarta' ]];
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

    public function test_get_customers_returns_list()
    {
        $response = $this->getJson('/api/customers');
        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.name', 'Budi');
    }

    public function test_create_update_delete_customer()
    {
        // create
        $create = $this->postJson('/api/customers', ['name' => 'Siti', 'city' => 'Bandung']);
        $create->assertStatus(201)->assertJsonPath('success', true)->assertJsonPath('data.name', 'Siti');

        $id = $create->json('data.id');

        // update
        $update = $this->putJson("/api/customers/{$id}", ['name' => 'Siti Baru']);
        $update->assertStatus(200)->assertJsonPath('data.name', 'Siti Baru');

        // delete
        $delete = $this->deleteJson("/api/customers/{$id}");
        $delete->assertStatus(200)->assertJsonPath('success', true);
    }
}
