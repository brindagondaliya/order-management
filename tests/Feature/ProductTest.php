<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use App\Models\User;
use App\Models\Product;

class ProductTest extends TestCase
{

    use RefreshDatabase;
    
    private function getToken()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;
        return ['Authorization' => 'Bearer ' . $token];
    }

    public function test_can_create_product()
    {
        $response = $this->postJson('/api/products', [
            'name' => 'iPhone 15',
            'description' => 'Apple iPhone 15',
            'price' => 79999,
            'stock' => 50,
        ], $this->getToken());

        $response->assertStatus(201)
            ->assertJson(['message' => 'Product created successfully']);
    }

    public function test_can_list_products()
    {
        $response = $this->getJson('/api/products', $this->getToken());
        $response->assertStatus(200);
    }

    public function test_can_update_product()
    {
        $product = Product::factory()->create();

        $response = $this->putJson('/api/products/' . $product->id, [
            'name' => 'Updated Product',
            'price' => 99999,
        ], $this->getToken());

        $response->assertStatus(200)
            ->assertJson(['message' => 'Product updated successfully']);
    }

    public function test_can_delete_product()
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson('/api/products/' . $product->id, 
        [], $this->getToken());

        $response->assertStatus(200)
            ->assertJson(['message' => 'Product deleted successfully']);
    }
}
