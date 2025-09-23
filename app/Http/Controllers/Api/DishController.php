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
    // GET /api/dishes?menu_type=lunch|regular&station=kitchen|bar&search=...
    public function index(Request $request): JsonResponse
    {
        $isPriv = $request->user() && in_array($request->user()->role, ['admin', 'staff'], true);

        // добавяме sort_order и updated_at
        $columns = [
            'id','category_id','name','description','price','image','menu_type',
            'sort_order','updated_at'
        ];
        if ($isPriv) $columns[] = 'station';

        $request->validate([
            'menu_type' => ['nullable', Rule::in(['lunch', 'regular'])],
            'station'   => ['nullable', Rule::in(['kitchen', 'bar'])],
            'search'    => ['nullable', 'string', 'max:120'],
            'q'         => ['nullable', 'string', 'max:120'],
        ]);

        $qb = Dish::with('category:id,name')
            ->select($columns)          // само един select
            ->orderBy('sort_order')     // първо по sort_order
            ->orderBy('id');            // после по id за стабилен ред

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
        $isPriv = $request->user() && in_array($request->user()->role, ['admin', 'staff'], true);
        $dish->load('category:id,name');

        if (!$isPriv) {
            unset($dish->station);
        }

        return response()->json(['data' => $dish]);
    }

    // POST /api/dishes
    public function store(StoreDishRequest $request): JsonResponse
    {
        // 1) Взимаме валидираните полета
        $data = $request->validated();

        // 2) Дефолт за menu_type
        $data['menu_type'] = $data['menu_type'] ?? 'regular';

        // 3) Снимка: налична има приоритет
        if ($request->filled('image_existing')) {
            $data['image'] = $request->input('image_existing');
        } elseif ($request->hasFile('image')) {
            if (!Storage::disk('public')->exists('meals')) {
                Storage::disk('public')->makeDirectory('meals');
            }
            $data['image'] = $request->file('image')->store('meals', 'public');
        }

        // 4) sort_order = max + 1
        $data['sort_order'] = (int) Dish::max('sort_order') + 1;

        $dish = Dish::create($data);

        return response()->json(['data' => $dish->load('category:id,name')], 201);
    }


    // PUT/PATCH /api/dishes/{dish}
    public function update(UpdateDishRequest $request, Dish $dish): JsonResponse
    {
        $data = $request->validated();

        // дефолт за menu_type (без Enum)
        $data['menu_type'] = $data['menu_type'] ?? ($dish->menu_type ?? 'regular');

        // 1) избрана налична снимка
        if ($request->filled('image_existing')) {
            $newPath = $request->input('image_existing');

            if ($dish->image && $dish->image !== $newPath && Storage::disk('public')->exists($dish->image)) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $newPath;
        }
        // 2) качен нов файл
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
    public function destroy(Request $request, Dish $dish)
    {
        // Запази пътя, защото след delete() няма да е наличен в модела
        $image = $dish->image;

        // Изтрий самия запис (или $dish->forceDelete() ако ползваш SoftDeletes и искаш твърдо триене)
        $dish->delete();

        // Ако трябва винаги да пазиш файла (по опция), излез
        if ($request->boolean('keep_image', false)) {
            return response()->json(['ok' => true, 'image_kept' => true]);
        }

        // Трии файла САМО ако вече никой друг запис не сочи към него
        if ($image) {
            // Ако ползваш SoftDeletes и не искаш изтритите "меко" записи да се броят:
            // $stillUsed = Dish::withTrashed()->where('image', $image)->exists();
            $stillUsed = Dish::where('image', $image)->exists();

            if (!$stillUsed && Storage::disk('public')->exists($image)) {
                Storage::disk('public')->delete($image);
            }
        }

        return response()->json(['ok' => true]);
    }

    // POST /api/dishes/reorder
    public function reorder(Request $req): JsonResponse
    {
        $ids = $req->input('ids', []);

        // по желание – примитивна валидaция
        if (!is_array($ids)) {
            return response()->json(['message' => 'Invalid payload.'], 422);
        }

        foreach ($ids as $index => $id) {
            Dish::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['ok' => true]);
    }
}
