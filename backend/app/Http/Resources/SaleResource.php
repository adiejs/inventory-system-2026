<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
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
            'invoice_no' => $this->invoice_no,
            'kasir' => $this->user->name ?? 'Unknown',
            'totals' => [
                'subtotal' => (float) $this->subtotal,
                'discount' => (float) $this->discount_amount,
                'tax' => (float) $this->tax_amount,
                'grand_total' => (float) $this->grand_total,
            ],
            'payment' => [
                'method' => $this->payment_method,
                'paid' => (float) $this->paid_amount,
                'change' => (float) $this->change_amount,
            ],
            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'product_name' => $item->product_name,
                        'qty' => $item->qty,
                        'price' => (float) $item->selling_price,
                        'subtotal' => (float) $item->subtotal,
                    ];
                });
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
