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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Foreign Keys
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            
            // Product Details
            $table->string('sku')->unique()->comment('Stock Keeping Unit');
            $table->string('barcode')->unique()->nullable();
            $table->string('name');
            
            // Pricing (Menggunakan Decimal 15,2 untuk akurasi uang)
            $table->decimal('cost_price', 15, 2)->comment('Harga Modal/HPP');
            $table->decimal('selling_price', 15, 2)->comment('Harga Jual');
            
            // Stock (Cache)
            $table->integer('current_stock')->default(0);
            $table->integer('min_stock')->default(5)->comment('Batas alert stok menipis');
            
            // Status & Timestamps
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
