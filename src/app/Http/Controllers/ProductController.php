<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\Contracts\ProductCacheServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function __construct(
        protected ProductCacheServiceInterface $productCacheService
    ) {}
    public function index(IndexProductRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $products = Product::query();
        $key = 'products:' . md5(serialize($validated));

        $products = $this->productCacheService->remember($key , function() use ($products, $validated, $key) {
            return $products->when(isset($validated['category_id']), function ($products) use ($validated) {
                return $products->where('category_id', $validated['category_id']);
                })
                ->when(isset($validated['price_min']), function ($products) use ($validated) {
                    return $products->where('price', '>=', $validated['price_min']);
                })
                ->when(isset($validated['price_max']), function ($products) use ($validated) {
                    return $products->where('price', '<=', $validated['price_max']);
                })
                ->when(isset($validated['name']), function ($products) use ($validated) {
                    return $products->where('name', 'like', '%' . $validated['name'] . '%');
                })
                ->when(isset($validated['sort_by']) && isset($validated['sort_direction']),
                    function ($products) use ($validated) {
                        return $products->orderBy($validated['sort_by'], $validated['sort_direction']);
                })
            ->paginate(15)->toArray();
        });

        return response()->json($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $this->productCacheService->invalidate();
        $newProduct = Product::create($validated);
        return response()->json($newProduct, 201);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $validated = $request->validated();
        $product = Product::findOrFail($id);
        $this->productCacheService->invalidate();
        $product->updateOrFail($validated);
        $product->refresh();
        return response()->json($product, 200);
    }

    public function destroy(int $id): Response
    {
        $product = Product::findOrFail($id);
        $this->productCacheService->invalidate();
        $product->deleteOrFail();
        return response()->noContent();
    }
}
