<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProductCacheTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_products_index_is_cached()
    {
        $key = 'products:' . md5(serialize([]));

        $this->getJson('/api/products');

        $result = Cache::tags(['products'])->has($key);
        $this->assertTrue($result);
    }

    public function test_cache_is_invalidated_on_store()
    {
        $price = rand(10, 20);
        $category = Category::create(["name" => "test category"]);
        $categoryId = $category->id;
        $data = ["name" => "test product", "price" => $price, "category_id" => $categoryId]; // данные о продукте
        $key = 'products:' . md5(serialize([]));
        $this->getJson('/api/products');
        $result = Cache::tags(['products'])->has($key);
        $this->assertTrue($result);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->postJson('/api/products', $data);
        $result = Cache::tags(['products'])->has($key);

        $this->assertFalse($result);
    }

    public function test_cache_is_invalidated_on_update()
    {
        $price = rand(10, 20);
        $category = Category::create(["name" => "test category"]);
        $categoryId = $category->id;
        $product = Product::create(["name" => "test product", "price" => $price, "category_id" => $categoryId]);
        $data = ["name" => "UPD test product", "price" => $price, "category_id" => $categoryId];
        $productId = $product->id;
        $key = 'products:' . md5(serialize([]));
        $this->getJson('/api/products');
        $result = Cache::tags(['products'])->has($key);
        $this->assertTrue($result);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->putJson("/api/products/{$productId}", $data);

        $result = Cache::tags(['products'])->has($key);
        $this->assertFalse($result);
    }

    public function test_cache_is_invalidated_on_destroy()
    {
        $price = rand(10, 20);
        $category = Category::create(["name" => "test category"]);
        $categoryId = $category->id;
        $product = Product::create(["name" => "test product", "price" => $price, "category_id" => $categoryId]);
        $data = ["name" => "UPD test product", "price" => $price, "category_id" => $categoryId];
        $productId = $product->id;
        $key = 'products:' . md5(serialize([]));
        $this->getJson('/api/products');
        $result = Cache::tags(['products'])->has($key);
        $this->assertTrue($result);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->deleteJson("/api/products/{$productId}");

        $result = Cache::tags(['products'])->has($key);
        $this->assertFalse($result);
    }
}
