<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems=Cart::where('user_id', Auth::id())
        ->with('product')
        ->get();

        If($cartItems->isEmpty())
        {
            return redirect()->route('customer.products')->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum(function($item){
            return $item->product -> price * $item ->quantity;
        });

        return view('customer.checkout', compact('cartItems', 'total'));
    }

    public function processCheckout(Request $request)
    {
        dd($request->all());
        
        $request->validate([
            'shipping_name' => 'required|string|max:260',
            'shipping_address' => 'required|string',
            'shipping_phone' => 'required|string|max:20',
            'payment_method'=> 'required|in:bank_transfer,credit_card,COD,e_wallet',
        ]);

        $cartItems=Cart::where('user_id', Auth::id())
        ->with('product')
        ->get();

        If($cartItems->isEmpty())
        {
            return redirect()->route('customer.products')->with('error', 'Your cart is empty');
        }

        // Verify cart items are still valid and in stock before creating the order
        foreach ($cartItems as $item) {
            if (! $item->product) {
                return back()->with('error', 'One or more products in your cart are no longer available. Please update your cart and try again.');
            }

            if ($item->quantity > $item->product->stock) {
                return back()->with('error', "Only {$item->product->stock} item(s) of '{$item->product->title}' are available in stock. Please update your cart.");
            }
        }

        $total = $cartItems->sum(function($item){
            return $item->product->price * $item->quantity;
        });

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . time() . '-' . Auth::id(),
                'total_number' => $total,
                'status' => 'pending',
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_phone' => $request->shipping_phone,
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $product = $item->product;
                $product->stock -= $item->quantity;
                $product->save();
            }

            Cart::where('user_id', Auth::id())->delete();
            DB::commit();

            return redirect()->route('customer.dashboard')->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout failed', ['user_id' => Auth::id(), 'exception' => $e]);
            return back()->with('error', 'Order Failed: ' . $e->getMessage());
        }
    }

    public function confirmation($orderId)
    {
        $order = Order::where('id', $orderId)
        ->where('user_id', Auth::id())
        ->with('orderItems.product')
        ->firstOrFail();

        return view('customer.order-confirmation', compact('order'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
        ->orderBy('created_at','desc')
        ->paginate(11);

        return view('customer.orders', compact('orders'));
    }

    public function orderDetail($orderId)
    {
        $order = Order::where('id', $orderId)
        ->where('user_id', Auth::id())
        ->with('orderItems.product')
        ->firstOrFail();

        return view('customer.order-detail', compact('order'));
    }
}
