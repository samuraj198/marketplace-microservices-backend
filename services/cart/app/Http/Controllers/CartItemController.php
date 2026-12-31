<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemQuantityRequest;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Services\CartItemService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class CartItemController extends Controller
{
    public function __construct(private CartItemService $cartItemService)
    {}

    private function userId(): int
    {
        return (int) JWTAuth::getPayload()->get('sub');
    }

    private function checkAccess(int $cartItemUserId): void
    {
        if ($this->userId() !== $cartItemUserId) {
            abort(403, 'Forbidden');
        }
    }

    public function index(): AnonymousResourceCollection
    {
        $cartItems = $this->cartItemService->getCartItemsForUser($this->userId());

        return CartItemResource::collection($cartItems);
    }

    public function store(StoreCartItemRequest $request): CartItemResource
    {
        $cartItem = $this->cartItemService->store($this->userId(), $request->validated());

        return CartItemResource::make($cartItem);
    }

    public function update(CartItem $cartItem, UpdateCartItemQuantityRequest $request): CartItemResource | Response
    {
        $this->checkAccess($cartItem->user_id);

        $data = $request->validated();
        if ($data['quantity'] <= 0) {
            $cartItem->delete();
            return response()->noContent();
        }

        $cartItem = $this->cartItemService->update($cartItem, $request->validated('quantity'));

        return CartItemResource::make($cartItem);
    }

    public function destroy(CartItem $cartItem): Response
    {
        $this->checkAccess($cartItem->user_id);

        $this->cartItemService->destroy($cartItem);

        return response()->noContent();
    }

    public function clear(): Response
    {
        $this->cartItemService->clear($this->userId());

        return response()->noContent();
    }
}
