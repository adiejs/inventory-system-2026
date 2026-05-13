<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function getAllProducts(int $perPage = 15): LengthAwarePaginator
    {
        // Menggunakan Eager Loading (with) untuk menghindari N+1 Query Problem
        return Product::with(['category', 'brand', 'unit'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function createProduct(array $data): Product
    {
        // Secara default stok awal adalah 0. Stok masuk via modul Inventory.
        $data['current_stock'] = 0; 
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product): bool
    {
        // Menggunakan soft deletes
        return $product->delete();
    }
}