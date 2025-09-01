<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    // GET /api/dishes?menu_type=lunch|regular
    public function index(Request $request): JsonResponse
    {
        $isPriv = $request->user() && in_array($request->user()->role, ['admin','staff'], true);

        $columns = ['id','category_id','name','description','price','image','menu_type'];
        if ($isPriv) $columns[] = 'station'; // ⬅️ само за логнати admin/staff

        $q = Dish::with('category:id,name')
            ->select($columns)
            ->orderByDesc('id');

        $menuType = $request->query('menu_type');
        if ($menuType === 'lunch')       $q->whereIn('menu_type', ['lunch', 'both']);
        elseif ($menuType === 'regular') $q->whereIn('menu_type', ['regular', 'both']);

        return response()->json(['data' => $q->get()]);
    }

    // GET /api/dishes/{dish}
    public function show(Request $request, Dish $dish): JsonResponse
    {
        $isPriv = $request->user() && in_array($request->user()->role, ['admin','staff'], true);
        $dish->load('category:id,name');

        if (!$isPriv) {
            // скрий station за публични
            unset($dish->station);
        }

        return response()->json(['data' => $dish]);
    }

    // POST /api/dishes   (multipart за снимка) — само admin (по middleware)
    public function store(StoreDishRequest $request): JsonResponse
    {
        $data = $request->validated();

        // safety default (ако решиш да направиш menu_type optional)
        $data['menu_type'] = $data['menu_type'] ?? 'regular';
        // station идва от $data (валидирано) и влиза в fillable

        if ($request->hasFile('image')) {
            if (!Storage::disk('public')->exists('meals')) {
                Storage::disk('public')->makeDirectory('meals');
            }
            $data['image'] = $request->file('image')->store('meals', 'public');
        }

        $dish = Dish::create($data);

        return response()->json(['data' => $dish->load('category:id,name')], 201);
    }

    // PUT/PATCH /api/dishes/{dish}
    public function update(UpdateDishRequest $request, Dish $dish): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if (!Storage::disk('public')->exists('meals')) {
                Storage::disk('public')->makeDirectory('meals');
            }
            if ($dish->image && Storage::disk('public')->exists($dish->image)) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $request->file('image')->store('meals', 'public');
        }

        // ако липсва, запази текущото (като string), иначе това от заявката
        $data['menu_type'] = $data['menu_type'] ?? ($dish->menu_type?->value ?? 'regular');
        // station е optional (sometimes) – ако липсва, не го пипаме

        $dish->update($data);

        return response()->json(['data' => $dish->load('category:id,name')]);
    }

    // DELETE /api/dishes/{dish}
    public function destroy(Dish $dish): JsonResponse
    {
        if ($dish->image && Storage::disk('public')->exists($dish->image)) {
            Storage::disk('public')->delete($dish->image);
        }

        $dish->delete();

        return response()->json([], 204);
    }
}
