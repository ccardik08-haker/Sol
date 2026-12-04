<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        [$items, $total] = $this->buildCart();

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size_id' => ['required', 'integer', 'exists:sizes,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $available = $product->stockForSize((int) $data['size_id']);

        if ($available < 1) {
            return back()->with('error', 'Этот размер закончился.');
        }

        $cart = session()->get('cart', []);
        $key = $data['product_id'].':'.$data['size_id'];
        $newQuantity = ($cart[$key] ?? 0) + $data['quantity'];

        if ($newQuantity > $available) {
            return back()->with('error', 'Доступно только '.$available.' шт. этого размера.');
        }

        $cart[$key] = $newQuantity;
        session()->put('cart', $cart);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session()->get('cart', []);
        $changed = false;

        foreach ($request->input('quantities', []) as $key => $quantity) {
            if (! isset($cart[$key])) {
                continue;
            }

            $quantity = (int) $quantity;

            if ($quantity <= 0) {
                unset($cart[$key]);
                $changed = true;

                continue;
            }

            [$productId, $sizeId] = array_map('intval', explode(':', $key));

            $product = Product::find($productId);
            $maximum = $product ? $product->stockForSize($sizeId) : 0;

            if ($quantity > $maximum) {
                $quantity = $maximum;
                $changed = true;
            }

            if ($quantity <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key] = $quantity;
            }
        }

        session()->put('cart', $cart);

        $message = $changed
            ? 'Количество скорректировано с учётом остатков на складе.'
            : 'Количество обновлено.';

        return back()->with('success', $message);
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
        ]);

        $cart = session()->get('cart', []);
        unset($cart[$data['key']]);
        session()->put('cart', $cart);

        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Корзина пуста.');
        }

        try {
            $order = DB::transaction(function () use ($cart, $request) {
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'customer_name' => $request->user()->full_name,
                    'order_date' => now()->toDateString(),
                    'status' => 'new',
                    'total' => 0,
                    'items' => [],
                ]);

                $total = 0;
                $orderItems = [];

                foreach ($cart as $key => $quantity) {
                    [$productId, $sizeId] = array_map('intval', explode(':', $key));

                    $product = Product::whereKey($productId)->lockForUpdate()->first();

                    if (! $product) {
                        throw new \RuntimeException('Товар больше не доступен.');
                    }

                    $available = $product->stockForSize($sizeId);

                    if ($available < $quantity) {
                        throw new \RuntimeException('Недостаточно товара «'.$product->name.'» выбранного размера.');
                    }

                    $size = Size::find($sizeId);
                    $lineTotal = (float) $product->price * $quantity;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'manufacturer' => $product->manufacturer,
                        'size_id' => $sizeId,
                        'size_label' => $size?->label ?? (string) $sizeId,
                        'quantity' => (int) $quantity,
                        'unit_price' => (float) $product->price,
                        'total' => $lineTotal,
                        'stock_deducted' => true,
                    ];

                    $product->setStockForSize($sizeId, $available - $quantity);
                    $product->save();

                    $total += $lineTotal;
                }

                $order->update([
                    'total' => $total,
                    'items' => $orderItems,
                ]);

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Заказ успешно оформлен.');
    }

    private function buildCart(): array
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $key => $quantity) {
            [$productId, $sizeId] = array_map('intval', explode(':', $key));

            $product = Product::find($productId);
            $size = Size::find($sizeId);

            if (! $product || ! $size) {
                continue;
            }

            $available = $product->stockForSize($sizeId);
            $quantity = min((int) $quantity, $available);

            if ($quantity <= 0) {
                continue;
            }

            $lineTotal = (float) $product->price * $quantity;

            $items[] = [
                'key' => $key,
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'available' => $available,
                'line_total' => $lineTotal,
            ];

            $total += $lineTotal;
        }

        return [$items, $total];
    }
}
