<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())
            ->with(['product.images', 'variant'])
            ->get();

        $subtotal = $cartItems->sum('subtotal');

        return view('user.cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $existing = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $request->quantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity,
            ]);
        }

        $cartCount = Cart::where('user_id', auth()->id())->count();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => $cartCount,
        ]);
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);
        $cart->update(['quantity' => $request->quantity]);

        $cartItems = Cart::where('user_id', auth()->id())->with('product', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');

        return response()->json([
            'success' => true,
            'item_subtotal' => $cart->subtotal,
            'total' => $subtotal,
        ]);
    }

    public function destroy($id)
    {
        Cart::where('user_id', auth()->id())->where('id', $id)->delete();

        $cartItems = Cart::where('user_id', auth()->id())->with('product', 'variant')->get();
        $subtotal = $cartItems->sum('subtotal');

        return response()->json([
            'success' => true,
            'total' => $subtotal,
            'cart_count' => $cartItems->count(),
        ]);
    }

    public function count()
    {
        $count = Cart::where('user_id', auth()->id())->count();
        return response()->json(['count' => $count]);
    }
}
