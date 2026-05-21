<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    use FormatsApiResponses;

    public function index(Request $request)
    {
        $orders = Order::query()
            ->with(['items.product', 'buyer', 'seller'])
            ->where(function ($query) use ($request) {
                $query->where('buyer_id', $request->user()->id)
                    ->orWhere('seller_id', $request->user()->id);
            })
            ->latest()
            ->get()
            ->map(fn ($order) => $this->orderPayload($order))
            ->values();

        return $this->ok(['orders' => $orders, 'data' => $orders]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::with('seller')->findOrFail($validated['product_id']);
        abort_if($product->user_id === $request->user()->id, 422, 'Huwezi kununua bidhaa yako mwenyewe.');

        $order = DB::transaction(function () use ($request, $validated, $product) {
            $total = $product->price * $validated['quantity'];
            $order = Order::create([
                'buyer_id' => $request->user()->id,
                'seller_id' => $product->user_id,
                'order_number' => 'MK'.now()->format('ymdHis').random_int(100, 999),
                'status' => 'pending',
                'total_amount' => $total,
                'delivery_location' => $validated['delivery_location'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $product->price,
                'line_total' => $total,
            ]);

            return $order->load(['items.product', 'buyer', 'seller']);
        });

        return $this->ok([
            'message' => 'Oda imetumwa kwa muuzaji.',
            'order' => $this->orderPayload($order),
            'data' => $this->orderPayload($order),
        ], 201);
    }

    public function show(Request $request, Order $order)
    {
        abort_if(! in_array($request->user()->id, [$order->buyer_id, $order->seller_id]) && $request->user()->role !== 'admin', 403, 'Huruhusiwi kuona oda hii.');
        $order->load(['items.product', 'buyer', 'seller']);

        return $this->ok(['order' => $this->orderPayload($order), 'data' => $this->orderPayload($order)]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_if(! in_array($request->user()->id, [$order->seller_id, $order->buyer_id]) && $request->user()->role !== 'admin', 403, 'Huruhusiwi kubadili oda hii.');

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'accepted', 'rejected', 'completed', 'cancelled'])],
        ]);

        $order->update(['status' => $validated['status']]);
        $order->load(['items.product', 'buyer', 'seller']);

        return $this->ok([
            'message' => 'Hali ya oda imesasishwa.',
            'order' => $this->orderPayload($order),
            'data' => $this->orderPayload($order),
        ]);
    }

    private function orderPayload(Order $order): array
    {
        return [
            'id' => (string) $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'total_amount' => (float) $order->total_amount,
            'buyer' => $order->buyer ? $this->userPayload($order->buyer) : null,
            'seller' => $order->seller ? $this->userPayload($order->seller) : null,
            'delivery_location' => $order->delivery_location,
            'notes' => $order->notes,
            'items' => $order->items->map(fn ($item) => [
                'id' => (string) $item->id,
                'product_id' => (string) $item->product_id,
                'product_title' => $item->product?->title,
                'quantity' => (int) $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->line_total,
            ])->values(),
            'created_at' => optional($order->created_at)->toIso8601String(),
        ];
    }
}
