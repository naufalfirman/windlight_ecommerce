<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\CartService;
use App\Models\Product;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $sessionId = session()->getId();
        $cart = $this->cartService->getCart($user, $sessionId);
        $cartItems = $cart->items()->with('product.images')->get();
        $subtotal = $this->cartService->getCartTotals($user, $sessionId);

        return view('storefront.cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'buyer_note' => 'nullable|string|max:500',
            'action' => 'nullable|string|in:add_to_cart,buy_now',
        ]);

        $product = Product::findOrFail($request->product_id);

        try {
            $this->cartService->addItem(
                $request->user(), 
                session()->getId(), 
                $product, 
                $request->quantity,
                $request->size,
                $request->color,
                $request->buyer_note
            );

            if ($request->action === 'buy_now') {
                return redirect()->route('checkout.index');
            }

            return redirect()->back()->with('success', 'Item added to cart successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        try {
            $this->cartService->updateQuantity($request->user(), session()->getId(), $itemId, $request->quantity);
            return redirect()->route('cart.index')->with('success', 'Cart updated.');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    public function remove(Request $request, int $itemId)
    {
        $this->cartService->removeItem($request->user(), session()->getId(), $itemId);
        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
