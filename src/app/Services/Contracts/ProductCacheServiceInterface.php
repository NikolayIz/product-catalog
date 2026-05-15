<?php

namespace App\Services\Contracts;

interface ProductCacheServiceInterface
{
    public function remember(string $key, callable $callback): mixed;

    public function invalidate(): void;
}
