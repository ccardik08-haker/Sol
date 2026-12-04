<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('orders.show', compact('order'));
    }
}
