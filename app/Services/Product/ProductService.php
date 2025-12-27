<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function index(){
        return Product::with('category')->latest()->paginate(10);

    }
    public function store(array $data){
       return Product::create([
            ...$data,
             'user_id'=> Auth::id()

        ]);

    }
    public function show(Product $product){
        return $product;

    }
    public function update(Product $product, array $data){
        $product->update($data);
        return $product;

    }
    public function destroy(Product $product){
        return $product->delete();

    }
}
