<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    // 1️⃣ Create Order (from Cart)
    public function checkout(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        // Total price
        $total = $cart->items->sum(fn($item) => $item->quantity * $item->product->price);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'price' => $item->product->price,
                'quantity' => $item->quantity
            ]);

            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
        }

        $cart->items()->delete();

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order created successfully!');
    }

    // 2️⃣ View Order
    public function show($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // 3️⃣ List Orders
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->get();
        return view('orders.index', compact('orders'));
    }

    // 4️⃣ Update Order Status 
    public function update(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    // Delete Order
    public function destroy($id)
    {
        $order = Order::where('user_id', Auth::id())->find($id);
        if ($order) {
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }
        foreach ($order->items as $item) {
            // Restore stock
            $item->product->increment('stock', $item->quantity);
        }
        $order->items()->delete();
        $order->delete();
        return redirect()->back()->with('success', 'Order deleted successfully!');
    }
}
