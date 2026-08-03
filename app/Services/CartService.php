<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function getCart(?User $user, string $sessionId): Cart
    {
        if ($user) {
            $cart = Cart::where('user_id', $user->id)->first();
            if ($cart) {
                if (!$cart->session_id) {
                    $cart->update(['session_id' => $sessionId]);
                }
                return $cart;
            }
            return Cart::create(['user_id' => $user->id, 'session_id' => $sessionId]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId], ['user_id' => null]);
    }

    public function addItem(?User $user, string $sessionId, Product $product, int $quantity, ?string $size = null, ?string $color = null, ?string $buyerNote = null): void
    {
        DB::transaction(function () use ($user, $sessionId, $product, $quantity, $size, $color, $buyerNote) {
            $cart = $this->getCart($user, $sessionId);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->where('size', $size)
                ->where('color', $color)
                ->first();

            $newQuantity = $cartItem ? $cartItem->quantity + $quantity : $quantity;

            $price = $product->price;
            $stock = $product->stock;

            if ($size || $color) {
                $variantQuery = $product->variants();
                if ($size) $variantQuery->where('size', $size);
                if ($color) $variantQuery->where('color', $color);
                
                $variant = $variantQuery->first();
                if ($variant) {
                    $price += $variant->price_adjustment;
                    $stock = $variant->stock;
                }
            }

            if ($newQuantity > $stock) {
                throw new \Exception("Cannot add more than available stock ({$stock} items) for this variant.");
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                    'price' => $price,
                    'subtotal' => $price * $newQuantity,
                    'buyer_note' => $buyerNote ?? $cartItem->buyer_note,
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'size' => $size,
                    'color' => $color,
                    'buyer_note' => $buyerNote,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $price * $quantity,
                ]);
            }
        });
    }

    public function updateQuantity(?User $user, string $sessionId, int $cartItemId, int $quantity): void
    {
        $cart = $this->getCart($user, $sessionId);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        $product = $cartItem->product;

        if ($quantity > $product->stock) {
            throw new \Exception("Cannot update quantity beyond available stock ({$product->stock} items).");
        }

        if ($quantity <= 0) {
            $cartItem->delete();
        } else {
            $cartItem->update([
                'quantity' => $quantity,
                'subtotal' => $cartItem->price * $quantity,
            ]);
        }
    }

    public function removeItem(?User $user, string $sessionId, int $cartItemId): void
    {
        $cart = $this->getCart($user, $sessionId);

        CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->delete();
    }

    public function getCartTotals(?User $user, string $sessionId): int
    {
        $cart = $this->getCart($user, $sessionId);
        return (int) $cart->items()->sum('subtotal');
    }

    public function getCartItemCount(?User $user, string $sessionId): int
    {
        $cart = $this->getCart($user, $sessionId);
        return (int) $cart->items()->sum('quantity');
    }
}
