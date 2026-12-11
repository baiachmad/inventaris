<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_bisa_register_dan_mendapat_token(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Achmad',
            'email' => 'achmad@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertCreated()
          ->assertJsonStructure(['user', 'token']);
    }

    public function test_user_bisa_login_dengan_password_benar(): void
    {
        User::factory()->create([
            'email' => 'achmad@example.com',
            'password' => 'rahasia123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'achmad@example.com',
            'password' => 'rahasia123',
        ])->assertOk()
          ->assertJsonStructure(['user', 'token']);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create([
            'email' => 'achmad@example.com',
            'password' => 'rahasia123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'achmad@example.com',
            'password' => 'salah123',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('email');
    }

    public function test_password_tidak_ikut_terkirim_di_response(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Achmad',
            'email' => 'achmad@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertJsonMissingPath('user.password');
    }
}