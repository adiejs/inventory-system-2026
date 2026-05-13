<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'name' => $this->name,
            'category' => new CategoryResource($this->whenLoaded('category')), // Load relasi jika ada
            'brand' => $this->brand ? $this->brand->name : null,
            'unit' => $this->unit ? $this->unit->symbol : null,
            'pricing' => [
                'cost' => (float) $this->cost_price,
                'selling' => (float) $this->selling_price,
            ],
            'stock' => [
                'current' => $this->current_stock,
                'minimum' => $this->min_stock,
            ],
            'is_active' => $this->is_active,
        ];
    }
}
