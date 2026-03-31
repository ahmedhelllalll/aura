<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Http\Requests\ProcessCheckoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $id = $request->input('product_id');
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        $requestedQuantity = $request->input('quantity', 1);
        $requestedQuantity = max(1, (int)$requestedQuantity);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $requestedQuantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $requestedQuantity,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.cart-items')->render(),
                'count' => count($cart),
                'total' => number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 2)
            ]);
        }

        return redirect()->back();
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }
        
        if ($request->ajax()) {
            $cart = session()->get('cart', []);
            return response()->json([
                'success' => true,
                'removed_id' => $request->id,
                'html' => view('partials.cart-items')->render(),
                'count' => count($cart),
                'total' => number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 2)
            ]);
        }

        return redirect()->back();
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'qty_action' => 'required|in:increase,decrease'
        ]);

        $cart = session()->get('cart', []);
        $id = $request->id;
        
        if (!isset($cart[$id])) {
            return response()->json(['success' => false, 'message' => 'Product not found in cart'], 404);
        }

        if ($request->qty_action === 'increase') {
            $cart[$id]['quantity']++;
        } elseif ($request->qty_action === 'decrease' && $cart[$id]['quantity'] > 1) {
            $cart[$id]['quantity']--;
        }
        
        session()->put('cart', $cart);
        
        $price = floatval(str_replace(',', '', $cart[$id]['price']));
        $quantity = $cart[$id]['quantity'];
        
        $itemTotal = number_format($price * $quantity, 2);
        
        $cartTotalRaw = collect($cart)->sum(function($item) {
            return floatval(str_replace(',', '', $item['price'])) * $item['quantity'];
        });

        return response()->json([
            'success' => true,
            'product_id' => $id,
            'quantity' => $quantity,
            'item_total' => $itemTotal,
            'cart_total' => number_format($cartTotalRaw, 2),
            'count' => count($cart)
        ]);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('home');

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('checkout', compact('cart', 'total'));
    }

    public function process(ProcessCheckoutRequest $request)
    {
        $request->validated();

        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $order = Order::create([
            'order_number' => 'AURA-' . strtoupper(Str::random(6)),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'city' => $request->city,
            'phone' => $request->phone,
            'total_price' => $total,
            'items' => json_encode($cart),
        ]);

        session()->forget('cart');
        return view('thanks', ['order_number' => $order->order_number]);
    }
}