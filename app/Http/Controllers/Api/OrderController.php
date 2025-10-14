<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Events\OrderUpdated;
use Carbon\Carbon;

class OrderController extends Controller
{
    // GET /api/orders?status=&station=&updated_after=
    public function index(Request $request)
    {
        $request->validate([
            'status'        => ['nullable', Rule::in(['new','in_progress','ready','done','cancel'])],
            'station'       => ['nullable', Rule::in(['kitchen','bar'])],
            'updated_after' => ['nullable','date'],
            'page'          => ['nullable','integer','min:1'],
            'per_page'      => ['nullable','integer','min:1','max:100'],
            // филтри по дата
            'date'          => ['nullable','date_format:Y-m-d'],
            'from'          => ['nullable','date_format:Y-m-d'],
            'to'            => ['nullable','date_format:Y-m-d'],
            'tz'            => ['nullable','string'], // напр. Europe/Sofia
            // (по желание) валидации за ползваните по-долу:
            'table_no'      => ['nullable','string','max:50'],
            'created_by'    => ['nullable','integer'],
        ]);

        $station = $request->query('station');
        $perPage = (int) $request->query('per_page', 20);
        $q = Order::query()->latest('id');

        // 🔎 Филтър: по маса / статус / updated_after / created_by
        if ($request->filled('table_no'))    $q->where('table_no', $request->table_no);
        if ($request->filled('status'))      $q->where('status', $request->status);
        if ($request->filled('updated_after')) $q->where('updated_at', '>', $request->updated_after);
        if ($request->filled('created_by'))  $q->where('created_by', $request->created_by);

        // 🆕 Филтър по ден/диапазон (по подразбиране: "днес")
        $tz = $request->query('tz', config('app.timezone', 'Europe/Sofia'));

        if ($request->filled('from') && $request->filled('to')) {
            // диапазон [from..to] по локално време
            $startLocal = Carbon::parse($request->query('from'), $tz)->startOfDay();
            $endLocal   = Carbon::parse($request->query('to'),   $tz)->endOfDay();
            $q->whereBetween('created_at', [
                $startLocal->copy()->timezone('UTC'),
                $endLocal->copy()->timezone('UTC'),
            ]);
        } else {
            // единична дата (или днес)
            $dayLocal = $request->filled('date')
                ? Carbon::parse($request->query('date'), $tz)
                : Carbon::today($tz);

            $startUtc = $dayLocal->copy()->startOfDay()->timezone('UTC');
            $endUtc   = $dayLocal->copy()->endOfDay()->timezone('UTC');

            $q->whereBetween('created_at', [$startUtc, $endUtc]);
        }

        // Зареждане на релации + station филтър върху items
        if ($station) {
            $q->whereHas('items', fn($qq) => $qq->where('station', $station))
            ->with([
                'items'  => fn($qq) => $qq->where('station', $station)->orderBy('id'),
                'staff:id,name'
            ]);
        } else {
            $q->with([
                'items' => fn($qq) => $qq->orderBy('id'),
                'staff:id,name'
            ]);
        }

        // Пагинация
        $orders = $q->paginate($perPage)->through(fn (Order $order) => $order);

        return response()->json([
            'data' => $orders->items(),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
                'last_page'    => $orders->lastPage(),
            ],
        ]);
    }

    // POST /api/orders
    // body: { table_no?, customer_name?, notes?, items:[{dish_id, qty, note?}, ...] }
    public function store(Request $request)
    {
        $data = $request->validate([
            'table_no'      => ['nullable','string','max:50'],
            'customer_name' => ['nullable','string','max:120'],
            'notes'         => ['nullable','string','max:2000'],
            'items'         => ['required','array','min:1'],
            'items.*.dish_id' => ['required','integer','exists:dishes,id'],
            'items.*.qty'      => ['required','integer','min:1','max:99'],
            'items.*.note'     => ['nullable','string','max:1000'],
            // приемаме и "notes" за съвместимост
            'items.*.notes'    => ['nullable','string','max:1000'],
        ]);

        $order = Order::create([
            'table_no'      => $data['table_no']      ?? null,
            'customer_name' => $data['customer_name'] ?? null,
            'notes'         => $data['notes']         ?? null,
            'status'        => 'new',
            'total_cents'   => 0,
            'created_by'    => auth()->id(),
        ]);

        $total = 0;
        $items = [];

        foreach ($data['items'] as $row) {
            $dish = Dish::findOrFail($row['dish_id']);

            $priceCents = (int) round($dish->price * 100);
            $qty        = (int) $row['qty'];
            $subtotal   = $priceCents * $qty;

            $items[] = new OrderItem([
                'dish_id'     => $dish->id,
                'name'        => $dish->name,          // snapshot
                'price_cents' => $priceCents,          // snapshot
                'qty'         => $qty,
                'station'     => $dish->station,       // 'kitchen' | 'bar'
                'status'      => 'new',
                'note'        => $row['note'] ?? ($row['notes'] ?? null),
            ]);

            $total += $subtotal;
        }

        $order->items()->saveMany($items);
        $order->total_cents = $total;
        $order->save();
        // broadcast
        event(new OrderUpdated($order->fresh('items')));

        return response()->json(['data' => $order->load('items','staff:id,name')], 201);
    }


    // POST /api/orders/{order}/items
    public function storeItem(Request $request, Order $order)
    {
        // по избор: не позволяваме добавяне към приключена/отказана поръчка
        if (in_array($order->status, ['done', 'cancel'], true)) {
            return response()->json(['message' => 'Поръчката е заключена.'], 422);
        }

        $data = $request->validate([
            'dish_id' => ['required', 'integer', 'exists:dishes,id'],
            'qty'     => ['required', 'integer', 'min:1', 'max:99'],
            'note'    => ['nullable', 'string', 'max:1000'],
        ]);

        $dish       = Dish::findOrFail($data['dish_id']);
        $priceCents = (int) round($dish->price * 100);
        $qty        = (int) $data['qty'];
        $subtotal   = $priceCents * $qty;

        /** @var OrderItem $item */
        $item = $order->items()->create([
            'dish_id'     => $dish->id,
            'name'        => $dish->name,     // snapshot на името в момента
            'price_cents' => $priceCents,     // snapshot на цената
            'qty'         => $qty,
            'station'     => $dish->station,  // 'kitchen' | 'bar'
            'status'      => 'new',
            'note'        => $data['note'] ?? null,
        ]);

        // Обнови сумата на поръчката
        $order->total_cents = (int) $order->total_cents + $subtotal;
        $order->save();
        // broadcast
        event(new OrderUpdated($order->fresh('items')));
        // Върни новия ред (можеш да върнеш и $order->fresh('items'), но за оптимизъм е достатъчно item)
        return response()->json([
            'data' => [
                'id'         => $item->id,
                'order_id'   => $order->id,
                'dish_id'    => $item->dish_id,
                'name'       => $item->name,
                'price_cents'=> $item->price_cents,
                'qty'        => $item->qty,
                'note'       => $item->note,
                'status'     => $item->status,
                'station'    => $item->station,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ],
        ], 201);
    }

    public function updateItem(Request $request, OrderItem $item)
    {
        $data = $request->validate([
            'qty'  => ['nullable','integer','min:1','max:99'],
            'note' => ['nullable','string','max:1000'],
        ]);

        $before = $item->qty * $item->price_cents;
        $item->qty  = $data['qty']  ?? $item->qty;
        $item->note = array_key_exists('note', $data) ? $data['note'] : $item->note;
        $item->save();

        $order = $item->order;
        if ($order) {
            $after = $item->qty * $item->price_cents;
            $order->total_cents = max(0, (int)$order->total_cents - $before + $after);
            $order->save();
            // broadcast
            event(new OrderUpdated($order->fresh('items')));
        }

        return response()->json(['data' => $item]);
    }

    public function destroyItem(OrderItem $item)
    {
        $order = $item->order;
        if ($order) {
            $order->total_cents = max(0, (int)$order->total_cents - $item->qty * $item->price_cents);
            $order->save();
            // broadcast
            event(new OrderUpdated($order->fresh('items')));
        }
        $item->delete();
        return response()->noContent();
    }

    // PATCH /api/orders/{order}/status  { "status": "ready" }
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new','in_progress','ready','done','cancel'])],
        ]);

        $order->status = $data['status'];
        $order->save();
        // broadcast
        event(new OrderUpdated($order->fresh('items')));
        return response()->json(['data' => $order->load('items','staff:id,name')]);
    }

    // PATCH /api/orders/items/{item}/status  { "status": "ready" }
    public function updateItemStatus(Request $request, OrderItem $item)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new','in_progress','ready','done','cancel'])],
        ]);

        $item->status = $data['status'];
        $item->save();

        $order = $item->order()->with('items')->first();
        if ($order) {
            // ако всички редове са done/cancel → order става done
            $allDoneOrCancel = $order->items->every(fn($i) => in_array($i->status, ['done','cancel'], true));
            if ($allDoneOrCancel && $order->status !== 'done') {
                $order->status = 'done';
                $order->save();
            }

            // ВИНАГИ пращаме broadcast след промяната на item-а
            event(new \App\Events\OrderUpdated($order->fresh('items')));
        }

        return response()->json(['data' => $item->load('order.staff:id,name')]);
    }

    // DELETE /api/orders/{order} (само admin по route middleware)
    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return response()->noContent();
    }
}
