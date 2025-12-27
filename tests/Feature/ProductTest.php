<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function testProduct(){
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
        $product = Product::first();

        $this->get("products/{$product->id}")
        ->assertStatus(200)
        ->assertJson([
            "product" => [
                "name" => $product->name,
                "category" => [
                    "id" => $product->category->id,
                    "name" => $product->category->name
                ],
                "price" => $product->price,
                "is_expensive" => $product->price > 1000,
                "created_at" => $product->created_at->toJSON(),
                "updated_at" => $product->updated_at->toJSON()
            ]
        ]);
    }
    public function testProductTest(){
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
        $response = $this->get('/products')
        ->assertStatus(200)
        ->assertHeader('Author', 'Earl Dev');

        $names = $response->json("data.*.name");
        for($i = 0; $i < 10; $i++){
            $this->assertContains("Product $i of Food", $names);
        }
        for($i = 0; $i < 10; $i++){
            $this->assertContains("Product $i of Gadget", $names);
        }
    }
    public function testProductPaging(){
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
        $response = $this->get('/products-paging')
        ->assertStatus(200);

        $this->assertNotNull($response->json("links"));
        $this->assertNotNull($response->json("meta"));
        $this->assertNotNull($response->json("data"));
    }
    public function testAdditionalMetadata(){
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
        $product = Product::first();
        $response = $this->get("product-debug/{$product->id}")
        ->assertStatus(200)
        ->assertJson([
            "author" => "Earl Dev",
            "data" => [
                "id" => $product->id,
                "name" => $product->name,
                "price" => $product->price
            ]
        ]);

        $this->assertNotNull($response->json("server_time"));
    }
}
