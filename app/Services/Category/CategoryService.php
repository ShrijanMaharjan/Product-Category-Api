<?php

namespace App\Services\Category;

use App\Models\Category;

class CategoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function index(){
        return Category::latest()->paginate(10);

    }
    public function store(array $data){
        return Category::create($data);
    }
    public function show(Category $category){
        return $category;

    }
    public function update(Category $category,array $data){
        $category->update($data);
        return $category;

    }
    public function destroy(Category $category){
        return $category->delete();

    }
}
