<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Get all users
    public function users()
    {
        $users = User::where('role', 'user')->latest()->get();
        return response()->json(['users' => $users]);
    }

    // Get all orders for a specific user
    public function userOrders($id)
    {
        $user = User::findOrFail($id);
        $orders = $user->orders()->with('items')->latest()->get();
        return response()->json(['orders' => $orders]);
    }

    // Get all orders across platform
    public function allOrders()
    {
        $orders = Order::with(['user', 'items'])->latest()->get();
        return response()->json(['orders' => $orders]);
    }

    // Update order status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json(['order' => $order]);
    }
}