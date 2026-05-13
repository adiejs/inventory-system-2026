<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class CheckoutService
{
    public function __construct(
        protected StockMutationService $stockMutationService
    ) {}

    public function processCheckout(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $itemsToInsert = [];
            $stockMutations = [];

            // 1. Validasi keranjang dan kumpulkan snapshot data
            foreach ($data['items'] as $item) {
                // Lock produk untuk mencegah race condition (misal sisa 1 tapi dibeli 2 kasir bersamaan)
                $product = Product::lockForUpdate()->find($item['product_id']);

                if (!$product || !$product->is_active) {
                    throw new Exception("Produk dengan ID {$item['product_id']} tidak ditemukan atau tidak aktif.");
                }

                if ($product->current_stock < $item['qty']) {
                    throw new Exception("Stok tidak mencukupi untuk produk: {$product->name}. Sisa stok: {$product->current_stock}");
                }

                $itemSubtotal = $product->selling_price * $item['qty'];
                $subtotal += $itemSubtotal;

                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'cost_price' => $product->cost_price,
                    'selling_price' => $product->selling_price,
                    'qty' => $item['qty'],
                    'subtotal' => $itemSubtotal,
                ];

                // Siapkan data mutasi stok
                $stockMutations[] = [
                    'product_id' => $product->id,
                    'type' => 'out',
                    'qty' => $item['qty'],
                    'description' => "Penjualan via POS",
                ];
            }

            // 2. Kalkulasi Total Akhir
            $discount = $data['discount_amount'] ?? 0;
            $tax = $data['tax_amount'] ?? 0;
            $grandTotal = ($subtotal - $discount) + $tax;

            if ($data['paid_amount'] < $grandTotal) {
                throw new Exception("Uang pembayaran tidak mencukupi. Total yang harus dibayar: {$grandTotal}");
            }

            $changeAmount = $data['paid_amount'] - $grandTotal;

            // 3. Buat Header Transaksi (Struk)
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'invoice_no' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'grand_total' => $grandTotal,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'paid_amount' => $data['paid_amount'],
                'change_amount' => $changeAmount,
                'status' => 'completed',
            ]);

            // 4. Simpan Detail Transaksi dan Potong Stok
            foreach ($itemsToInsert as $index => $itemData) {
                // Simpan item ke nota
                $itemData['sale_id'] = $sale->id;
                SaleItem::create($itemData);

                // Catat mutasi stok dan potong stok fisik di tabel produk
                $mutationData = $stockMutations[$index];
                $mutationData['reference_type'] = Sale::class;
                $mutationData['reference_id'] = $sale->id;
                
                $this->stockMutationService->mutate($mutationData);
            }

            return $sale;
        });
    }
}