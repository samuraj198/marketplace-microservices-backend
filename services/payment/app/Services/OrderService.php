<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Token;
use Stripe\StripeClient;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class OrderService
{
    public function checkout(int $userId)
    {
        $userToken = JWTAuth::getToken();

        $cartItems = $this->getProductsFromCart($userToken);

        Log::info('OrderService: checkout started', [
            'user_id' => $userId,
            'cart_items_count' => count($cartItems),
        ]);

        $totalPrice = 0;
        foreach ($cartItems as $cartItem) {
            $totalPrice += $cartItem['price'] * $cartItem['quantity'];
        }

        $order = DB::transaction(function () use ($userId, $totalPrice, $cartItems) {
            $order = Order::create([
                'user_id' => $userId,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $cartItem) {
                $order->products()->create([
                    'product_id' => $cartItem['product_id'],
                    'product_name' => $cartItem['product_name'],
                    'quantity' => $cartItem['quantity'],
                    'price' => $cartItem['price'],
                    'total' => $cartItem['price'] * $cartItem['quantity'],
                    'img' => $cartItem['img'] ?? null,
                ]);
            }

            Log::info("OrderService: order started", [
                'order_id' => $order->id,
                'user_id' => $userId,
                'total_price' => $totalPrice
            ]);

            try {
                $stripe = new StripeClient(env('STRIPE_SECRET'));

                $lineItems = array_map(function ($item) {
                    return [
                        'price_data' => [
                            'currency' => 'rub',
                            'product_data' => [
                                'name' => $item['product_name'],
                            ],
                            'unit_amount' => (int) ($item['price'] * 100),
                        ],
                        'quantity' => $item['quantity'],
                    ];
                }, $cartItems);

                $session = $stripe->checkout->sessions->create([
                    'line_items' => $lineItems,
                    'mode' => 'payment',
                    'success_url' => config('app.frontend_url') . '/payment/success?order_id=' . $order->id,
                    'cancel_url' => config('app.frontend_url') . '/payment/cancel',
                    'metadata' => [
                        'order_id' => $order->id,
                    ]
                ]);

                $order->update([
                    'payment_id' => $session->id,
                    'payment_url' => $session->url,
                ]);

                Log::info("OrderService: stripe session created", [
                    'order_id' => $order->id,
                    'session_id' => $session->id
                ]);

                return $order;
            } catch (\Throwable $e) {
                Log::error("OrderService: stripe session created failed", [
                    'order_id' => $order->id,
                    'message' => $e->getMessage(),
                    'exception' => get_class($e)
                ]);

                throw new BadRequestHttpException('Ошибка при создании платежа');
            }
        });

        return $order;
    }

    private function getProductsFromCart(Token $userToken)
    {
        $response = Http::withToken($userToken)
            ->acceptJson()
            ->get('http://cart_nginx/api/cart/products');

        if ($response->failed()) {
            throw new BadRequestHttpException('Ошибка при получении данных корзины: ' . $response->body());
        }

        $cartItems = $response->json('data');

        if  (empty($cartItems)) {
            throw new BadRequestHttpException('Корзина пуста');
        }

        return $cartItems;
    }
}
