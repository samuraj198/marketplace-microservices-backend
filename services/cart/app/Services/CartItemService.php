<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class CartItemService
{
    public function getCartItemsForUser(int $userId): Collection
    {
        return CartItem::where('user_id', $userId)->latest()->get();
    }

    public function store(int $userId, array $data): CartItem
    {
        Log::info("CartItemService: adding product to cart", [
            'user_id' => $userId,
            'product_id' => $data['product_id'],
        ]);

        try {
            $data['user_id'] = $userId;
            $data['quantity'] = 1;

            $checkCartItem = CartItem::where('user_id', $userId)->where('product_id', $data['product_id'])->first();

            if ($checkCartItem) {
                $checkCartItem->increment('quantity', 1);

                Log::info("CartItemService: quantity incremented", [
                    'user_id' => $userId,
                    'product_id' => $data['product_id'],
                    'cart_item_id' => $checkCartItem->id,
                    'quantity' => $checkCartItem->quantity,
                ]);

                return $checkCartItem;
            }

            $cartItem = CartItem::create($data);

            Log::info("CartItemService: product added to cart", [
                'user_id' => $userId,
                'product_id' => $data['product_id'],
                'cart_item_id' => $cartItem->id,
            ]);

            return $cartItem;
        } catch (\Throwable $e) {
            Log::error("CartItemService: error adding product to cart", [
                'user_id' => $userId,
                'product_id' => $data['product_id'],
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

    }

    public function update(CartItem $cartItem, int $q): CartItem
    {
        Log::info("CartItemService: updating product quantity", [
            'user_id' => $cartItem->user_id,
            'cart_item_id' => $cartItem->id
        ]);
        try {
            $cartItem->update([
                'quantity' => $q
            ]);

            if ($cartItem->wasChanged('quantity')) {
                Log::info("CartItemService: quantity updated", [
                    'cart_item_id' => $cartItem->id,
                    'quantity' => $q
                ]);
            }

            return $cartItem;
        } catch (\Throwable $e) {
            Log::error("CartItemService: error updating product quantity", [
                'user_id' => $cartItem->user_id,
                'cart_item_id' => $cartItem->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

    }

    public function destroy(CartItem $cartItem): void
    {
        $cartItemId = $cartItem->id;
        $userId = $cartItem->user_id;

        Log::info("CartItemService: deleting product from cart", [
            'user_id' => $userId,
            'cart_item_id' => $cartItemId,
        ]);

        try {
            $deleted = CartItem::whereKey($cartItemId)->delete();

            Log::info("CartItemService: product deleted from cart", [
                'user_id' => $userId,
                'cart_item_id' => $cartItemId,
                'deleted_rows' => $deleted
            ]);
        } catch (\Throwable $e) {
            Log::error("CartItemService: error deleting product from cart", [
                'user_id' => $userId,
                'cart_item_id' => $cartItemId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }

    public function clear(int $userId): void
    {
        Log::info("CartItemService: clearing user cart", [
            'user_id' => $userId,
        ]);
        try {
            $deleted = CartItem::where('user_id', $userId)->delete();

            Log::info("CartItemService: cart cleared", [
                'user_id' => $userId,
                'deleted_rows' => $deleted
            ]);
        } catch (\Throwable $e) {
            Log::error("CartItemService: failed cart clearing user cart", [
                'user_id' => $userId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

    }
}
