<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private function getToken()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;
        return ['Authorization' => 'Bearer ' . $token];
    }

    public function test_can_create_order()
    {
        $product = Product::factory()->create([
            'stock' => 10,
            'price' => 1000,
        ]);

        $response = $this->postJson('/api/orders', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ], $this->getToken());

        $response->assertStatus(201)
            ->assertJson(['message' => 'Order placed successfully']);
    }

    public function test_cannot_order_with_insufficient_stock()
    {
        $product = Product::factory()->create([
            'stock' => 2,
            'price' => 1000,
        ]);

        $response = $this->postJson('/api/orders', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                ]
            ]
        ], $this->getToken());

        $response->assertStatus(422);
    }

    public function test_can_get_user_orders()
    {
        $response = $this->getJson('/api/orders', $this->getToken());
        $response->assertStatus(200);
    }
}
