<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Request $request)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $request->order_id)
            ->where('order_status', '!=', 'cancelled')
            ->firstOrFail();

        $product = $order->items->first()->product;
        $product->load('images');

        return view('user.reviews.create', compact('order', 'product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $product = Product::find($request->product_id);
        $product->update([
            'rating_avg' => $product->reviews()->avg('rating'),
            'rating_count' => $product->reviews()->count(),
        ]);

        return redirect('/orders')->with('success', 'Review berhasil dikirim!');
    }
}
