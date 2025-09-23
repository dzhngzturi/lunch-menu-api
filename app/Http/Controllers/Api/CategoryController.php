<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = Category::withCount('dishes')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($request->filled('search')) {
            $term = trim($request->get('search'));
            $q->where('name', 'like', "%{$term}%");
        }

        return response()->json(['data' => $q->get()]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        // новите категории отиват най-отдолу
        $data['sort_order'] = (int) Category::max('sort_order') + 1;

        $category = Category::create($data);

        return response()->json(['data' => $category->fresh()], 201);
    }

    public function show(Category $category)
    {
        return response()->json(['data' => $category->load('dishes')]);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return response()->json(['data' => $category->fresh()]);
    }

    public function destroy(Category $category)
    {
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();

        return response()->json([], 204);
    }

    public function reorder(Request $request)
    {
        $ids = $request->input('ids', []);
        
         if (!is_array($ids)) {
        return response()->json(['message' => 'Invalid payload.'], 422);
        }

        foreach ($ids as $index => $id) {
            Category::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['ok' => true]);
    }
}
