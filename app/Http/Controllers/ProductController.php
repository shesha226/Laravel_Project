<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ FIX

class ProductController extends Controller
{


    // Display all products
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('products.index', compact('products'));
    }

    // Show create product form (Dashboard)
    public function create()
    {
        $categories = Category::all();
        return view('dashboard', compact('categories'));
    }

    // Store product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Product::create([
            'seller_id' => Auth::id(), // ✅ works now
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    // Show single product
    public function show($id)
    {
        $product = Product::with('category', 'seller')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->seller_id != auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->seller_id != auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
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

    // Buy Now (direct purchase)
    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $product->price // <-- use DB column name
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price
        ]);

        return redirect()->route('products.index')->with('success', 'Product purchased successfully!');
    }
}
