<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    public function test_guest_cannot_create_product(){
        $response = $this->postJson('/api/products',[
            'name' => 'Laptop',
            'price' => 323232,
        ]);
        $response->assertStatus(401);
    }
    public function test_owner_can_delete_product(){
        $owner = User::factory()->create();
        $product =Product::factory()->create([
            'user_id' => $owner->id
        ]
        );
        $response = $this->actingAs($owner,'sanctum')->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(200);
    }
}
