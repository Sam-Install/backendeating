<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Place a new order
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string',
            'phone'          => 'required|string',
            'address'        => 'required|string',
            'email'          => 'nullable|email',
            'note'           => 'nullable|string',
            'payment_method' => 'required|in:cash,mpesa,stripe',
            'mpesa_phone'    => 'nullable|string',
            'total'          => 'required|numeric|min:0',
            'items'          => 'required|array|min:1',
            'items.*.title'  => 'required|string',
            'items.*.price'  => 'required|numeric',
            'items.*.count'  => 'required|integer|min:1',
            'items.*.category' => 'nullable|string',
            'items.*.image'    => 'nullable|string',
        ]);

        $order = Order::create([
            'user_id'        => $request->user()->id,
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'note'           => $request->note,
            'payment_method' => $request->payment_method,
            'mpesa_phone'    => $request->mpesa_phone,
            'total'          => $request->total,
            'status'         => 'pending',
        ]);

        foreach ($request->items as $item) {
            $order->items()->create([
                'title'    => $item['title'],
                'category' => $item['category'] ?? null,
                'price'    => $item['price'],
                'count'    => $item['count'],
                'image'    => $item['image'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Order placed successfully',
            'order'   => $order->load('items'),
        ], 201);
    }

    // Get logged-in user's orders
    public function userOrders(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->get();

        return response()->json(['orders' => $orders]);
    }

    // Get single order
    public function show(Request $request, $id)
    {
        $order = $request->user()->orders()->with('items')->findOrFail($id);

        return response()->json(['order' => $order]);
    }


    public function markReceived(Request $request, $id)
{
    $order = $request->user()->orders()->findOrFail($id);

    if ($order->status === 'cancelled') {
        return response()->json(['message' => 'Cannot mark a cancelled order as received.'], 422);
    }

    $order->update(['status' => 'delivered']);

    return response()->json(['message' => 'Order marked as received', 'order' => $order]);
}
}