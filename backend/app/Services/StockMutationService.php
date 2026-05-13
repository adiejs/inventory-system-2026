<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Support\Facades\DB;
use Exception;

class StockMutationService
{
    /**
     * Mencatat mutasi stok dan memperbarui current_stock pada tabel products.
     */
    public function mutate(array $data): StockMutation
    {
        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            
            // Validasi stok tidak boleh minus jika barang keluar
            if ($data['type'] === 'out' && $product->current_stock < $data['qty']) {
                throw new Exception("Stok tidak mencukupi. Stok saat ini: {$product->current_stock}");
            }

            // 1. Catat ke buku besar (Stock Ledger)
            $mutation = StockMutation::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(), // Mengambil ID user yang sedang login via API
                'type' => $data['type'],
                'qty' => $data['qty'],
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => $data['reference_id'] ?? null,
                'description' => $data['description'],
            ]);

            // 2. Update cache stok di tabel products
            if ($data['type'] === 'in') {
                $product->increment('current_stock', $data['qty']);
            } else {
                $product->decrement('current_stock', $data['qty']);
            }

            return $mutation;
        });
    }
}