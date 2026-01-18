<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        return view('cart.index', compact('cart'));
    }

    // Add product to cart
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $request->quantity ?? 1,
            'price' => $product->price
        ]);

        return redirect()->back()->with('success', 'Product added to cart!');
    }
    public function remove($itemId)
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            $cartItem = $cart->items()->find($itemId);

            if ($cartItem) {
                $cartItem->delete();
                return redirect()->back()->with('success', 'Item removed from cart!');
            }
        }

        return redirect()->back()->with('error', 'Item not found in cart.');
    }
}
