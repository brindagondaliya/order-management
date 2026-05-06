<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Jobs\ProcessOrder;

class OrderController extends Controller
{
     public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);

            // Check stock
            if ($product->stock < $item['quantity']) {
                return response()->json([
                    'message' => "Insufficient stock for product: {$product->name}",
                ], 422);
            }

            // Reduce stock
            $product->decrement('stock', $item['quantity']);

            // Calculate total
            $totalPrice += $product->price * $item['quantity'];

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ];
        }

        // Create order
        $order = Order::create([
            'user_id' => $request->user()->id,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Save order items
        $order->items()->createMany($orderItems);

        ProcessOrder::dispatch($order);

        return response()->json([
            'message' => 'Order placed successfully',
            'order' => $order->load('items.product'),
        ], 201);
    }

    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product')
            ->get();

        return response()->json($orders);
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json($order->load('items.product'));
    }
}
