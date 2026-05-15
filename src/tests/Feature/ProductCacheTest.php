<?php

namespace Tests\Feature;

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
}
