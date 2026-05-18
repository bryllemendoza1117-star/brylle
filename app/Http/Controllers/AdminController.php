<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // test
        $this->middleware('admin');
    }

    // Product Approval
    public function pendingProducts()
    {
        $products = Product::where('status', 'pending')->with('user', 'images')->paginate(10);
        return view('admin.products.pending', compact('products'));
    }

    public function approveProduct(Product $product)
    {
        $product->update(['status' => 'approved']);
        return redirect()->route('admin.products.pending')->with('status', 'Product approved');
    }

    public function rejectProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.products.pending')->with('status', 'Product rejected');
    }

    // Order Management
    public function orders()
    {
        $orders = Order::where('status', 'pending')->with('user', 'address', 'items.product')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function approveOrder(Order $order)
    {
        $order->update(['status' => 'approved']);
        return redirect()->route('admin.orders.index')->with('status', 'Order approved');
    }

    public function rejectOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $order->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.orders.index')->with('status', 'Order rejected');
    }

    public function shipOrder(Order $order)
    {
        $order->update([
            'status' => 'shipped',
            'shipped_at' => now(),
        ]);

        return redirect()->route('admin.orders.index')->with('status', 'Order marked as shipped');
    }

    public function deliverOrder(Order $order)
    {
        $order->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        return redirect()->route('admin.orders.index')->with('status', 'Order marked as delivered');
    }
}
