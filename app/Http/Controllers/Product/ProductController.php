<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $product_service
    ) {}

    public function index()
    {
        $products = $this->product_service->index();
        return ProductResource::collection($products);
    }

    public function store(ProductRequest $request)
    {
        $product = $this->product_service->store($request->validated());
        return new ProductResource($product->load('category'));
    }

    public function show(Product $product)
    {
        return new ProductResource(
            $this->product_service->show($product->load('category'))
        );
    }

    public function update(Product $product, ProductRequest $request)
    {
        Gate::authorize('update',$product);
        $product = $this->product_service->update(
            $product,
            $request->validated()
        );

        return new ProductResource($product->load('category'));
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete',$product);
        $this->product_service->destroy($product);

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }
}
