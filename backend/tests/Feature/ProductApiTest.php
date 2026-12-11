<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_bisa_melihat_produk(): void
    {
        $this->getJson('/api/products')->assertUnauthorized();
    }

    public function test_user_bisa_menambah_produk(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/products', [
            'name' => 'Kopi Arabika',
            'sku' => 'KOP-001',
            'stock' => 10,
            'price' => 25000,
        ])->assertCreated()
          ->assertJsonPath('data.name', 'Kopi Arabika');

        $this->assertDatabaseHas('products', ['sku' => 'KOP-001']);
    }

    public function test_sku_wajib_unik(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Product::create(['name' => 'A', 'sku' => 'X-1', 'stock' => 1, 'price' => 1000]);

        $this->postJson('/api/products', [
            'name' => 'B', 'sku' => 'X-1', 'stock' => 1, 'price' => 1000,
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('sku');
    }

    public function test_user_bisa_mengubah_produk(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::create(['name' => 'A', 'sku' => 'X-2', 'stock' => 1, 'price' => 1000]);

        $this->putJson("/api/products/{$product->id}", [
            'name' => 'A Baru', 'sku' => 'X-2', 'stock' => 5, 'price' => 2000,
        ])->assertOk()
          ->assertJsonPath('data.stock', 5);
    }

    public function test_user_bisa_menghapus_produk(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::create(['name' => 'A', 'sku' => 'X-3', 'stock' => 1, 'price' => 1000]);

        $this->deleteJson("/api/products/{$product->id}")->assertNoContent();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}