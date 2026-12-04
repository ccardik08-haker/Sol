<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'date_from', 'date_to']);

        $query = Order::query()->with('user');

        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(function ($builder) use ($search) {
                $builder->where('customer_name', 'like', $search)
                    ->orWhere('id', 'like', $search);
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('order_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('order_date', '<=', $filters['date_to']);
        }

        $orders = $query->orderByDesc('order_date')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $sizes = Size::orderBy('value')->get();

        return view('admin.orders.create', compact('products', 'sizes'));
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);
        $data['items'] = $this->mergeDuplicateItems($data['items']);

        $order = DB::transaction(function () use ($data) {
            $this->assertStock($data['items']);
            $orderItems = $this->buildItemsAndDeductStock($data['items']);

            return Order::create([
                'user_id' => null,
                'customer_name' => $data['customer_name'],
                'order_date' => $data['order_date'],
                'status' => $data['status'],
                'total' => array_sum(array_column($orderItems, 'total')),
                'items' => $orderItems,
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Заказ №'.$order->id.' создан.');
    }

    public function show(Order $order)
    {
        $order->load('user');

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $products = Product::orderBy('name')->get();
        $sizes = Size::orderBy('value')->get();

        return view('admin.orders.edit', compact('order', 'products', 'sizes'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $this->validateForm($request);
        $data['items'] = $this->mergeDuplicateItems($data['items']);

        DB::transaction(function () use ($data, $order) {
            $this->restoreStock($order->items ?? []);
            $this->assertStock($data['items']);
            $orderItems = $this->buildItemsAndDeductStock($data['items']);

            $order->update([
                'customer_name' => $data['customer_name'],
                'order_date' => $data['order_date'],
                'status' => $data['status'],
                'total' => array_sum(array_column($orderItems, 'total')),
                'items' => $orderItems,
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Заказ №'.$order->id.' обновлён.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            $this->restoreStock($order->items ?? []);
            $order->delete();
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Заказ удалён.');
    }

    private function mergeDuplicateItems(array $items): array
    {
        $merged = [];

        foreach ($items as $item) {
            $key = $item['product_id'].':'.$item['size_id'];

            if (isset($merged[$key])) {
                $merged[$key]['quantity'] += (int) $item['quantity'];

                continue;
            }

            $merged[$key] = [
                'product_id' => (int) $item['product_id'],
                'size_id' => (int) $item['size_id'],
                'quantity' => (int) $item['quantity'],
            ];
        }

        return array_values($merged);
    }

    private function validateForm(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'order_date' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.size_id' => ['required', 'integer', 'exists:sizes,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
    }

    private function assertStock(array $items): void
    {
        $required = [];
        $firstIndex = [];

        foreach ($items as $index => $item) {
            $key = $item['product_id'].':'.$item['size_id'];
            $required[$key] = ($required[$key] ?? 0) + (int) $item['quantity'];
            $firstIndex[$key] ??= $index;
        }

        foreach ($required as $key => $quantity) {
            [$productId, $sizeId] = array_map('intval', explode(':', $key));

            $product = Product::whereKey($productId)->lockForUpdate()->first();

            if (! $product || $product->stockForSize($sizeId) < $quantity) {
                throw ValidationException::withMessages([
                    'items.'.$firstIndex[$key].'.quantity' => 'Недостаточно товара на складе для выбранной позиции.',
                ]);
            }
        }
    }

    private function buildItemsAndDeductStock(array $items): array
    {
        $result = [];

        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $sizeId = (int) $item['size_id'];
            $quantity = (int) $item['quantity'];
            $size = Size::findOrFail($sizeId);
            $lineTotal = (float) $product->price * $quantity;

            $result[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'manufacturer' => $product->manufacturer,
                'size_id' => $sizeId,
                'size_label' => $size->label,
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
                'total' => $lineTotal,
                'stock_deducted' => true,
            ];

            $product->setStockForSize($sizeId, $product->stockForSize($sizeId) - $quantity);
            $product->save();
        }

        return $result;
    }

    private function restoreStock(array $items): void
    {
        foreach ($items as $item) {
            if (empty($item['stock_deducted'])) {
                continue;
            }

            $product = Product::find($item['product_id'] ?? null);

            if (! $product) {
                continue;
            }

            $sizeId = (int) ($item['size_id'] ?? 0);
            $product->setStockForSize(
                $sizeId,
                $product->stockForSize($sizeId) + (int) ($item['quantity'] ?? 0)
            );
            $product->save();
        }
    }
}
