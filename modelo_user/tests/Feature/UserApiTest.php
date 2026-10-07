<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can create a user through the API', function () {
    $response = $this->postJson('/api/users/create', [
        'name' => 'Usuario Uno',
        'username' => 'usuario1',
        'email' => 'uno@test.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('user.name', 'Usuario Uno')
        ->assertJsonPath('user.username', 'usuario1');

    $this->assertDatabaseHas('users', [
        'email' => 'uno@test.com',
        'username' => 'usuario1',
    ]);
});
