<?php

namespace App\Http\Resources;

use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'status' => $this->status,
            'total_price' => $this->total_price,
            'payment_url' => $this->payment_url,
            'products' => $this->whenLoaded('products', function () {
                return $this->products->map(function (OrderProduct $product) {
                    return [
                        'product_id' => $product->product_id,
                        'product_name' => $product->product_name,
                        'img' => $product->img,
                        'price' => $product->price,
                        'quantity' => $product->quantity,
                        'total' => $product->total
                    ];
                });
            })
        ];
    }
}
