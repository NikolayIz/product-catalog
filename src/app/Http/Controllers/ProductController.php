<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(IndexProductRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $products = Product::query();

        $products = $products
            ->when(isset($validated['category_id']), function ($products) use ($validated) {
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
            ->paginate(15);
        return response()->json($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newProduct = Product::create($validated);
        return response()->json($newProduct, 201);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $validated = $request->validated();
        $product = Product::findOrFail($id);
        $product->updateOrFail($validated);
        $product->refresh();
        return response()->json($product, 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->deleteOrFail();
        return response()->json(null, 204);
    }
}
