<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Category::withCount('dishes')->orderBy('id', 'desc')->get(),
        ]);
    }

    // Създаване на категория
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json(['data' => $category], 201);
    }

    // Преглед на една категория
    public function show(Category $category)
    {
        return response()->json(['data' => $category->load('dishes')]);
    }

    // Обновяване на категория
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return response()->json(['data' => $category]);
    }

    // Изтриване на категория
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json([], 204);
    }
}
