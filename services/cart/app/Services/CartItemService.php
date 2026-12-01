<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;

class CartItemService
{
    public function getCartItemsForUser(int $userId): Collection
    {
        return CartItem::where('user_id', $userId)->latest()->get();
    }

    public function store(int $userId, array $data): CartItem
    {
        $data['user_id'] = $userId;
        $data['quantity'] = 1;

        $checkCartItem = CartItem::where('user_id', $userId)->where('product_id', $data['product_id'])->first();

        if ($checkCartItem) {
            $checkCartItem->increment('quantity', 1);

            return $checkCartItem;
        }

        $cartItem = CartItem::create($data);

        return $cartItem;
    }

    public function update(CartItem $cartItem, int $q): CartItem
    {
        $cartItem->update([
            'quantity' => $q
        ]);

        return $cartItem;
    }

    public function clear(int $userId): void
    {
        CartItem::where('user_id', $userId)->delete();
    }
}
