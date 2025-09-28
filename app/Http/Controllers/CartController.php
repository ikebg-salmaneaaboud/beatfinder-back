<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function getCart()
    {
        $cart = auth()->user()->cart;
        return response()->json($cart);
    }

    public function addToCart(Request $request)
    {
        $cart = auth()->user()->cart;
        $items = $cart ? json_decode($cart->items, true) : [];
        $items[] = $request->item;

        if ($cart) {
            $cart->update(['items' => json_encode($items)]);
        } else {
            Cart::create(['user_id' => auth()->id(), 'items' => json_encode($items)]);
        }

        return response()->json(['message' => 'Item added to cart']);
    }

    public function removeFromCart(Request $request)
    {
        $cart = auth()->user()->cart;
        if ($cart) {
            $items = json_decode($cart->items, true);
            $items = array_filter($items, fn($item) => $item['id'] !== $request->item['id']);
            $cart->update(['items' => json_encode($items)]);
        }

        return response()->json(['message' => 'Item removed from cart']);
    }
}
