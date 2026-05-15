<?php

namespace App\Services;

use App\Services\Contracts\ProductCacheServiceInterface;
use Illuminate\Support\Facades\Cache;

class ProductCacheService implements ProductCacheServiceInterface
{
    public function remember(string $key, callable $callback): mixed
    {
        $ttl = now()->addMinutes(5);
        return Cache::tags(['products'])->remember($key, $ttl, $callback);
    }

    public function invalidate(): void
    {
        Cache::tags(['products'])->flush();
    }
}
