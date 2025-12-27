<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    //
    public function __construct(
        protected CategoryService $category_service){}

    public function index(){
        $categories = $this->category_service->index();
        return CategoryResource::collection($categories);
    }
    public function store(CategoryRequest $request){
        $category = $this->category_service->store($request->validated());
        return new CategoryResource($category);
    }

    public function show(Category $category){
        return new CategoryResource(  $this->category_service->show($category));

    }

    public function update(Category $category,CategoryRequest $request){
        $category = $this->category_service->update($category,$request->validated());
        return new CategoryResource($category);

    }
    public function destroy(Category $category){
        $this->category_service->destroy($category);
        return response()->json([
            'message'=>'Category deleted successfully',
        ]);
    }

}
