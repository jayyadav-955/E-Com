<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItems;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cartItems = $cart->items()->with(['product', 'product.images'])->get();
        
        return view('cart.index', compact('cart', 'cartItems'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = $this->getOrCreateCart();

        // Check if product already exists in cart
        $existingItem = CartItems::where('cart_id', $cart->id)
                                ->where('product_id', $request->product_id)
                                ->first();

        if ($existingItem) {
            // Update quantity if item already exists
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
        } else {
            // Create new cart item
            CartItems::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => $cart->getTotalItems()
        ]);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = $this->getOrCreateCart();
        $cartItem = CartItems::where('cart_id', $cart->id)
                            ->where('id', $itemId)
                            ->firstOrFail();

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully!',
            'subtotal' => number_format($cartItem->getSubtotal(), 2),
            'total' => number_format($cart->getTotalAmount(), 2),
            'cart_count' => $cart->getTotalItems()
        ]);
    }

    public function remove($itemId)
    {
        $cart = $this->getOrCreateCart();
        $cartItem = CartItems::where('cart_id', $cart->id)
                            ->where('id', $itemId)
                            ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'total' => number_format($cart->getTotalAmount(), 2),
            'cart_count' => $cart->getTotalItems()
        ]);
    }

    public function clear()
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully!'
        ]);
    }

    public function getCartCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $cart = $this->getOrCreateCart();
        return response()->json(['count' => $cart->getTotalItems()]);
    }

    private function getOrCreateCart()
    {
        if (!Auth::check()) {
            // Handle guest users - you might want to use session-based cart
            // For now, we'll require authentication
            abort(401, 'Please login to add items to cart');
        }

        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }
}