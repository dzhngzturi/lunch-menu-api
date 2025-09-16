<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DishController extends Controller
{
    // GET /api/dishes?menu_type=lunch|regular
    public function index(Request $request): JsonResponse
    {
        $isPriv = $request->user() && in_array($request->user()->role, ['admin','staff'], true);

        $columns = ['id','category_id','name','description','price','image','menu_type'];
        if ($isPriv) $columns[] = 'station';

        $request->validate([
            'menu_type' => ['nullable', Rule::in(['lunch','regular'])],
            'station'   => ['nullable', Rule::in(['kitchen','bar'])],
            'search'    => ['nullable','string','max:120'],
            'q'         => ['nullable','string','max:120'],
        ]);

        $qb = Dish::with('category:id,name')
            ->select($columns)
            ->orderBy('id');

        // филтър по тип меню
        $menuType = $request->query('menu_type');
        if ($menuType === 'lunch') {
            $qb->whereIn('menu_type', ['lunch','both']);
        } elseif ($menuType === 'regular') {
            $qb->whereIn('menu_type', ['regular','both']);
        }

        // филтър по станция
        if ($request->filled('station')) {
            $qb->where('station', $request->station);
        }

        // case-insensitive търсене
        $term = trim($request->query('search', $request->query('q', '')));
        if ($term !== '') {
            $t = mb_strtolower($term, 'UTF-8');
            $qb->where(function ($q) use ($t) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$t}%"])
                  ->orWhereRaw('LOWER(description) LIKE ?', ["%{$t}%"]);
            });
        }

        return response()->json(['data' => $qb->get()]);
    }

    // GET /api/dishes/{dish}
    public function show(Request $request, Dish $dish): JsonResponse
    {
        $isPriv = $request->user() && in_array($request->user()->role, ['admin','staff'], true);
        $dish->load('category:id,name');

        if (!$isPriv) {
            unset($dish->station);
        }

        return response()->json(['data' => $dish]);
    }

    // POST /api/dishes
    public function store(StoreDishRequest $request): JsonResponse
    {
        $data = $request->validated();

        // дефолт за menu_type (ако някъде е optional)
        $data['menu_type'] = $data['menu_type'] ?? 'regular';

        // 1) избрана налична снимка има приоритет
        if ($request->filled('image_existing')) {
            $data['image'] = $request->input('image_existing');
        }
        // 2) иначе ако е качен файл
        elseif ($request->hasFile('image')) {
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

        // fallback без ->value (ако не е Enum)
        $data['menu_type'] = $data['menu_type'] ?? ($dish->menu_type ?? 'regular');

        // 1) избрана налична снимка
        if ($request->filled('image_existing')) {
            $newPath = $request->input('image_existing');

            // ако сменяме към различна налична, трием старата (ако е файл в storage)
            if ($dish->image && $dish->image !== $newPath && Storage::disk('public')->exists($dish->image)) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $newPath;
        }
        // 2) ако е качен нов файл – качваме и трием старата
        elseif ($request->hasFile('image')) {
            if (!Storage::disk('public')->exists('meals')) {
                Storage::disk('public')->makeDirectory('meals');
            }
            if ($dish->image && Storage::disk('public')->exists($dish->image)) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $request->file('image')->store('meals', 'public');
        }
        // 3) иначе – не пипаме текущата снимка

        $dish->update($data);

        return response()->json(['data' => $dish->load('category:id,name')]);
    }

    // DELETE /api/dishes/{dish}
    public function destroy(Dish $dish): JsonResponse
    {
        // внимавай: ако снимките се ползват от много ястия, тук може да НЕ искаш да триеш физическия файл
        if ($dish->image && Storage::disk('public')->exists($dish->image)) {
            Storage::disk('public')->delete($dish->image);
        }

        $dish->delete();

        return response()->json([], 204);
    }
}
