<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_crud()
    {
        // initially empty
        $this->assertCount(0, User::all());

        // create
        $create = $this->postJson('/api/users', [
            'name' => 'Adi',
            'email' => 'adi@example.test',
            'password' => 'password',
        ]);
        $create->assertStatus(201)->assertJsonPath('email', 'adi@example.test');

        $id = $create->json('id');

        // index
        $index = $this->getJson('/api/users');
        $index->assertStatus(200)->assertJsonCount(1);

        // show
        $show = $this->getJson("/api/users/{$id}");
        $show->assertStatus(200)->assertJsonPath('email', 'adi@example.test');

        // update
        $update = $this->putJson("/api/users/{$id}", ['name' => 'Adi Baru']);
        $update->assertStatus(200)->assertJsonPath('name', 'Adi Baru');

        // delete
        $delete = $this->deleteJson("/api/users/{$id}");
        $delete->assertStatus(204);
    }
}
