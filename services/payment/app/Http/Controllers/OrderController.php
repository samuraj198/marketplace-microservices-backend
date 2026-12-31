<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Jobs\IncrementBuyCountJob;
use App\Jobs\OrderPaidJob;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Stripe\Webhook;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService)
    {}

    private function userId(): int
    {
        return (int) JWTAuth::getPayload()->get('sub');
    }

    private function checkAccess(int $orderUserId): void
    {
        if ($this->userId() !== $orderUserId) {
            abort(403, 'Forbidden');
        }
    }

    public function getOrder(Order $order)
    {
        $this->checkAccess($order->user_id);

        return OrderResource::make($order->load('products'));
    }

    public function checkout()
    {
        $newOrder = $this->orderService->checkout($this->userId());

        return OrderResource::make($newOrder->load('products'));
    }

    public function webhook(Request $request)
    {
        $webHookSecret = env('STRIPE_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webHookSecret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderId = $session->metadata->order_id;

            $order = Order::find($orderId);

            if ($order && $order->status !== 'paid') {
                $order->update(['status' => 'paid']);

                // Очистка корзины после успешной оплаты
                dispatch(new OrderPaidJob($order->user_id))
                    ->onConnection('rabbitmq')
                    ->onQueue('cart_queue');

                $products = $order->products->map(fn($item) => [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ])->toArray();

                // Обновление количества покупок товара в каталоге
                dispatch(new IncrementBuyCountJob($products))
                    ->onConnection('rabbitmq')
                    ->onQueue('catalog_queue');
            }
        }

        return response()->json(['status' => 'success']);
    }
}
