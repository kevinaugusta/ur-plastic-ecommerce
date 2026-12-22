<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items');
        if ($request->status) {
            $query->where('order_status', $request->status);
        }
        $orders = $query->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'items.product.images')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'order_status' => $request->order_status,
        ]);

        if ($request->order_status === 'confirmed' && $order->payment_status === 'pending') {
            $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
        }

        Notification::create([
            'user_id' => $order->user_id,
            'title' => 'Status Pesanan Diperbarui',
            'message' => "Pesanan {$order->order_number} status: {$order->status_label}",
            'type' => $request->order_status === 'shipped' ? 'shipping' : 'orders',
            'related_id' => $order->id,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
