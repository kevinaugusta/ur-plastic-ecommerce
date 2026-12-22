<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Models\Notification;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function shipping()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'variant')->get();
        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang belanja kosong.');
        }
        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);

        return view('user.checkout.shipping', compact('cartItems', 'subtotal', 'checkout'));
    }

    public function storeShipping(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'shipping_method' => 'required|string',
        ]);

        $shippingCosts = [
            'jnt' => 15000,
            'jne' => 10000,
            'sicepat' => 25000,
        ];

        $checkout = session('checkout', []);
        $checkout['shipping'] = $request->only([
            'recipient_name', 'email', 'phone', 'address', 'city',
            'province', 'postal_code', 'company', 'shipping_method',
        ]);
        $checkout['shipping_cost'] = $shippingCosts[$request->shipping_method] ?? 15000;

        session(['checkout' => $checkout]);

        return redirect('/checkout/notes');
    }

    public function notes()
    {
        if (!session('checkout.shipping')) {
            return redirect('/checkout/shipping');
        }
        $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);
        $shippingCost = $checkout['shipping_cost'] ?? 0;

        return view('user.checkout.notes', compact('cartItems', 'subtotal', 'shippingCost', 'checkout'));
    }

    public function storeNotes(Request $request)
    {
        $checkout = session('checkout', []);
        $checkout['special_note'] = $request->special_note;
        $checkout['promo_code'] = $request->promo_code;
        $checkout['discount_amount'] = $request->discount_amount ?? 0;
        session(['checkout' => $checkout]);

        return redirect('/checkout/payment');
    }

    public function checkPromo(Request $request)
    {
        $promo = Promo::where('code', strtoupper($request->code))->first();

        if (!$promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak ditemukan']);
        }

        $cartItems = Cart::where('user_id', auth()->id())->with('product', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');

        if (!$promo->isValid($subtotal)) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak berlaku']);
        }

        $discount = $promo->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'message' => "Kode promo: {$promo->code} — {$promo->description}",
            'discount' => $discount,
            'discount_type' => $promo->discount_type,
            'discount_value' => $promo->discount_value,
        ]);
    }

    public function payment()
    {
        if (!session('checkout.shipping')) {
            return redirect('/checkout/shipping');
        }
        $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);
        $shippingCost = $checkout['shipping_cost'] ?? 0;
        $discountAmount = $checkout['discount_amount'] ?? 0;
        $total = $subtotal + $shippingCost - $discountAmount;

        return view('user.checkout.payment', compact('cartItems', 'subtotal', 'shippingCost', 'discountAmount', 'total', 'checkout'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:bca_va,bri_va,cimb_va,mandiri_va,qris',
        ]);

        $checkout = session('checkout', []);
        $cartItems = Cart::where('user_id', auth()->id())->with('product', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');
        $shippingCost = $checkout['shipping_cost'] ?? 0;
        $discountAmount = $checkout['discount_amount'] ?? 0;
        $total = $subtotal + $shippingCost - $discountAmount;

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => Order::generateOrderNumber(),
            'recipient_name' => $checkout['shipping']['recipient_name'],
            'email' => $checkout['shipping']['email'],
            'phone' => $checkout['shipping']['phone'],
            'address' => $checkout['shipping']['address'],
            'city' => $checkout['shipping']['city'],
            'province' => $checkout['shipping']['province'],
            'postal_code' => $checkout['shipping']['postal_code'],
            'company' => $checkout['shipping']['company'] ?? null,
            'shipping_method' => $checkout['shipping']['shipping_method'],
            'shipping_cost' => $shippingCost,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'promo_code' => $checkout['promo_code'] ?? null,
            'special_note' => $checkout['special_note'] ?? null,
            'payment_method' => $request->payment_method,
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT),
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'product_name' => $item->product->name,
                'variant_name' => $item->variant ? $item->variant->color_name : null,
                'price' => $item->product->final_price + ($item->variant ? $item->variant->additional_price : 0),
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
            ]);

            $item->product->increment('sold_count', $item->quantity);
            $item->product->decrement('stock', $item->quantity);
        }

        if (isset($checkout['promo_code']) && $checkout['promo_code']) {
            Promo::where('code', $checkout['promo_code'])->increment('used_count');
        }

        Cart::where('user_id', auth()->id())->delete();
        session()->forget('checkout');

        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Pesanan Baru Dibuat',
            'message' => "Pesanan {$order->order_number} berhasil dibuat. Silahkan lakukan pembayaran.",
            'type' => 'orders',
            'related_id' => $order->id,
        ]);

        if ($request->payment_method === 'qris') {
            return redirect("/payment/qris/{$order->id}");
        }
        return redirect("/payment/va/{$order->id}");
    }

    public function qrisPayment($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
        return view('user.checkout.qris', compact('order'));
    }

    public function vaPayment($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
        return view('user.checkout.va', compact('order'));
    }

    public function simulatePayment($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
            'paid_at' => now(),
        ]);

        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Pembayaran Berhasil',
            'message' => "Pembayaran untuk pesanan {$order->order_number} berhasil dikonfirmasi.",
            'type' => 'orders',
            'related_id' => $order->id,
        ]);

        return redirect("/payment/success/{$order->id}");
    }

    public function cancelPayment($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
        $order->update([
            'payment_status' => 'failed',
            'order_status' => 'cancelled',
        ]);

        return redirect('/orders')->with('info', 'Pembayaran dibatalkan.');
    }

    public function success($orderId)
    {
        $order = Order::where('user_id', auth()->id())->with('items')->findOrFail($orderId);
        return view('user.checkout.success', compact('order'));
    }
}
