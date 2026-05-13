<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); 
            
            // Snapshot Data (Wajib agar laporan historis tidak berubah)
            $table->string('product_name');
            $table->decimal('cost_price', 15, 2)->comment('HPP saat transaksi');
            $table->decimal('selling_price', 15, 2)->comment('Harga jual saat transaksi');
            
            $table->integer('qty');
            $table->decimal('subtotal', 15, 2)->comment('selling_price * qty');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
